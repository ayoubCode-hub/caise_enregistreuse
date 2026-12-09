<?php

namespace Tests\Feature;

use App\Models\Organization;
use App\Models\OrganizationDatabase;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class DeploymentReadinessAccessTest extends TestCase
{
    use RefreshDatabase;

    public function test_suspended_organization_cannot_login_or_access_dashboard(): void
    {
        $organization = Organization::create([
            'name' => 'Magasin Suspendu',
            'slug' => 'magasin-suspendu',
            'email' => 'suspendu@example.com',
            'plan' => 'starter',
            'status' => 'suspended',
            'subscription_ends_at' => now()->addMonth(),
        ]);

        $user = User::factory()->create([
            'email' => 'caissier@suspendu.example',
            'role' => 'caissier',
            'organization_id' => $organization->id,
            'is_active' => true,
            'must_change_password' => false,
            'password' => 'SecretPassword123!',
        ]);

        $this->post(route('login.submit'), [
            'email' => $user->email,
            'password' => 'SecretPassword123!',
        ])->assertRedirect()
            ->assertSessionHasErrors('email');

        $this->assertGuest();

        $this->actingAs($user)
            ->get(route('dashboard'))
            ->assertRedirect(route('login'))
            ->assertSessionHasErrors('email');

        $this->assertGuest();
    }

    public function test_expired_subscription_blocks_cashier_and_redirects_admin_to_subscription_page(): void
    {
        $organization = Organization::create([
            'name' => 'Magasin Expiré',
            'slug' => 'magasin-expire',
            'email' => 'expire@example.com',
            'plan' => 'trial',
            'status' => 'active',
            'trial_ends_at' => now()->subDays(10),
        ]);

        OrganizationDatabase::create([
            'organization_id' => $organization->id,
            'database_name' => 'caisse_tenant_expire',
            'database_host' => '127.0.0.1',
            'database_port' => '3306',
            'database_username' => 'root',
            'database_password' => '',
            'database_connection' => 'mysql',
            'is_active' => true,
        ]);

        $cashier = User::factory()->create([
            'email' => 'caissier@expire.example',
            'role' => 'caissier',
            'organization_id' => $organization->id,
            'is_active' => true,
            'must_change_password' => false,
            'password' => 'SecretPassword123!',
        ]);

        $admin = User::factory()->create([
            'email' => 'admin@expire.example',
            'role' => 'administrateur',
            'organization_id' => $organization->id,
            'is_active' => true,
            'must_change_password' => false,
            'password' => 'SecretPassword123!',
        ]);

        $this->post(route('login.submit'), [
            'email' => $cashier->email,
            'password' => 'SecretPassword123!',
        ])->assertSessionHasErrors('email');

        $this->assertGuest();

        $this->post(route('login.submit'), [
            'email' => $admin->email,
            'password' => 'SecretPassword123!',
        ])->assertRedirect(route('subscription.index'));

        $this->actingAs($admin)
            ->get(route('dashboard'))
            ->assertRedirect(route('subscription.index'));

        $this->actingAs($admin)
            ->get(route('subscription.index'))
            ->assertOk();
    }

    public function test_expired_subscription_within_grace_period_keeps_access(): void
    {
        config(['subscription.grace_days' => 7]);

        $organization = Organization::create([
            'name' => 'Magasin Grâce',
            'slug' => 'magasin-grace',
            'email' => 'grace@example.com',
            'plan' => 'trial',
            'status' => 'active',
            'trial_ends_at' => now()->subDay(),
        ]);

        $admin = User::factory()->create([
            'email' => 'admin@grace.example',
            'role' => 'administrateur',
            'organization_id' => $organization->id,
            'is_active' => true,
            'must_change_password' => false,
            'password' => 'SecretPassword123!',
        ]);

        $cashier = User::factory()->create([
            'email' => 'caissier@grace.example',
            'role' => 'caissier',
            'organization_id' => $organization->id,
            'is_active' => true,
            'must_change_password' => false,
            'password' => 'SecretPassword123!',
        ]);

        $this->actingAs($cashier)->get(route('dashboard'))->assertOk();
        $this->actingAs($cashier)->get(route('dashboard'))->assertSessionHas('subscription_grace');
    }

    public function test_super_admin_cannot_manage_tenant_user_through_admin_users_routes(): void
    {
        $superAdmin = User::factory()->create([
            'email' => 'super@platform.example',
            'role' => 'super_admin',
            'organization_id' => null,
            'is_active' => true,
            'must_change_password' => false,
        ]);

        $organization = Organization::create([
            'name' => 'Magasin Client',
            'slug' => 'magasin-client',
            'email' => 'client@example.com',
            'plan' => 'starter',
            'status' => 'active',
        ]);

        $tenantUser = User::factory()->create([
            'email' => 'user@client.example',
            'role' => 'caissier',
            'organization_id' => $organization->id,
            'is_active' => true,
            'must_change_password' => false,
        ]);

        $this->actingAs($superAdmin)
            ->get(route('admin.utilisateurs.edit', $tenantUser))
            ->assertForbidden();

        $this->actingAs($superAdmin)
            ->delete(route('admin.utilisateurs.destroy', $tenantUser))
            ->assertForbidden();
    }

    public function test_tenant_migrate_command_succeeds_when_no_tenant_databases_exist(): void
    {
        $this->artisan('tenant:migrate')
            ->assertSuccessful();
    }
}
