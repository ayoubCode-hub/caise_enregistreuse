<?php

namespace Tests\Feature;

use App\Models\Organization;
use App\Models\OrganizationDatabase;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use App\Services\TenantDatabaseManager;
use Tests\TestCase;

class OrganizationManagementPagesTest extends TestCase
{
    use RefreshDatabase;

    public function test_super_admin_can_view_the_organization_list_and_create_form(): void
    {
        $superAdmin = $this->createSuperAdmin();
        $organization = $this->createOrganization();

        $this->actingAs($superAdmin)
            ->get(route('admin.organizations.index'))
            ->assertOk()
            ->assertSee($organization->name)
            ->assertSee(route('admin.organizations.show', $organization))
            ->assertSee(route('admin.organizations.edit', $organization))
            ->assertSee(route('admin.organizations.destroy', $organization))
            ->assertSee(route('admin.organizations.create'));

        $this->actingAs($superAdmin)
            ->get(route('admin.organizations.create'))
            ->assertOk()
            ->assertSee(route('admin.organizations.store'))
            ->assertSee(route('admin.organizations.index'))
            ->assertSee('admin_password')
            ->assertDontSee('organizations.store');
    }

    public function test_subscription_dashboard_links_filter_the_organization_list(): void
    {
        $superAdmin = $this->createSuperAdmin();
        $trial = $this->createOrganization([
            'name' => 'Essai en cours',
            'slug' => 'essai-en-cours',
            'email' => 'trial@atlas.example',
            'plan' => 'trial',
            'trial_ends_at' => now()->addDays(5),
        ]);
        $expiring = $this->createOrganization([
            'name' => 'Abonnement bientôt expiré',
            'slug' => 'abonnement-bientot-expire',
            'email' => 'expiring@atlas.example',
            'subscription_ends_at' => now()->addDays(3),
        ]);
        $paid = $this->createOrganization([
            'name' => 'Abonnement actif',
            'slug' => 'abonnement-actif',
            'email' => 'paid@atlas.example',
        ]);

        $this->actingAs($superAdmin)
            ->get(route('admin.organizations.index', ['filter' => 'trial']))
            ->assertOk()
            ->assertSee('Essais gratuits en cours')
            ->assertSee($trial->name)
            ->assertDontSee($expiring->name)
            ->assertDontSee($paid->name);

        $this->actingAs($superAdmin)
            ->get(route('admin.organizations.index', ['filter' => 'expiring']))
            ->assertOk()
            ->assertSee('Abonnements expirant bientôt')
            ->assertSee($expiring->name)
            ->assertDontSee($trial->name)
            ->assertDontSee($paid->name);

        $this->actingAs($superAdmin)
            ->get(route('admin.organizations.index', ['filter' => 'revenue']))
            ->assertOk()
            ->assertSee('Abonnements actifs — revenus mensuels')
            ->assertSee($expiring->name)
            ->assertSee($paid->name)
            ->assertDontSee($trial->name);
    }

    public function test_super_admin_can_view_and_edit_an_organization(): void
    {
        $superAdmin = $this->createSuperAdmin();
        $organization = $this->createOrganization();

        $this->actingAs($superAdmin)
            ->get(route('admin.organizations.show', $organization))
            ->assertOk()
            ->assertSee($organization->name)
            ->assertSee($organization->email)
            ->assertSee(route('admin.organizations.edit', $organization))
            ->assertSee(route('admin.organizations.destroy', $organization))
            ->assertSee('Supprimer l’organisation et ses données');

        $this->actingAs($superAdmin)
            ->get(route('admin.organizations.edit', $organization))
            ->assertOk()
            ->assertSee(route('admin.organizations.update', $organization))
            ->assertSee('value="' . $organization->name . '"', false)
            ->assertSee('name="status"', false)
            ->assertSee('name="primary_color"', false);
    }

    public function test_changing_an_organization_plan_updates_its_capacity_limits(): void
    {
        $superAdmin = $this->createSuperAdmin();
        $organization = $this->createOrganization();

        $this->actingAs($superAdmin)
            ->put(route('admin.organizations.update', $organization), [
                'name' => $organization->name,
                'email' => $organization->email,
                'plan' => 'pro',
                'status' => 'active',
            ])
            ->assertRedirect(route('admin.organizations.show', $organization));

        $this->assertDatabaseHas('organizations', [
            'id' => $organization->id,
            'plan' => 'pro',
            'max_users' => 5,
            'max_terminals' => 3,
        ]);
    }

    public function test_super_admin_can_delete_an_organization_with_an_active_subscription_and_its_tenant_database(): void
    {
        $superAdmin = $this->createSuperAdmin();
        $organization = $this->createOrganization([
            'subscription_ends_at' => now()->addMonth(),
        ]);
        $database = OrganizationDatabase::create([
            'organization_id' => $organization->id,
            'database_name' => 'caisse_tenant_epicerie_atlas',
            'database_username' => 'tenant',
            'database_password' => 'secret',
            'database_connection' => 'mysql',
            'is_active' => true,
        ]);
        $user = User::factory()->create([
            'organization_id' => $organization->id,
            'role' => 'administrateur',
        ]);

        $tenantDatabases = $this->mock(TenantDatabaseManager::class);
        $tenantDatabases->shouldReceive('deleteTenantDatabase')
            ->once()
            ->withArgs(fn (OrganizationDatabase $deletedDatabase) => $deletedDatabase->is($database));

        $this->actingAs($superAdmin)
            ->delete(route('admin.organizations.destroy', $organization))
            ->assertRedirect()
            ->assertSessionHas('success');

        $this->assertDatabaseMissing('organizations', ['id' => $organization->id]);
        $this->assertDatabaseMissing('organization_databases', ['id' => $database->id]);
        $this->assertDatabaseMissing('users', ['id' => $user->id]);
    }

    private function createSuperAdmin(): User
    {
        return User::factory()->create([
            'name' => 'Super Admin',
            'email' => 'superadmin@example.com',
            'role' => 'super_admin',
            'organization_id' => null,
            'is_active' => true,
            'must_change_password' => false,
        ]);
    }

    private function createOrganization(array $attributes = []): Organization
    {
        return Organization::create(array_merge([
            'name' => 'Épicerie Atlas',
            'slug' => 'epicerie-atlas',
            'email' => 'contact@atlas.example',
            'plan' => 'starter',
            'status' => 'active',
            'max_users' => 2,
            'max_terminals' => 1,
        ], $attributes));
    }
}
