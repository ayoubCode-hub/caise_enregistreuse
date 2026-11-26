<?php

namespace Tests\Feature;

use App\Models\Organization;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class SuperAdminAccessTest extends TestCase
{
    use RefreshDatabase;

    public function test_super_admin_is_redirected_to_admin_dashboard_and_cannot_access_cash_register(): void
    {
        $superAdmin = User::factory()->create([
            'name' => 'Super Admin',
            'email' => 'superadmin@example.com',
            'role' => 'super_admin',
            'organization_id' => null,
            'is_active' => true,
            'must_change_password' => false,
        ]);

        $this->actingAs($superAdmin)
            ->get(route('dashboard'))
            ->assertRedirect(route('admin.dashboard'));

        $this->actingAs($superAdmin)
            ->get(route('caisse.index'))
            ->assertForbidden();
    }

    public function test_super_admin_sees_only_global_system_users_not_client_users(): void
    {
        $superAdmin = User::factory()->create([
            'name' => 'Super Admin',
            'email' => 'superadmin@example.com',
            'role' => 'super_admin',
            'organization_id' => null,
            'is_active' => true,
            'must_change_password' => false,
        ]);

        User::factory()->create([
            'name' => 'Superviseur Système',
            'email' => 'superviseur@example.com',
            'role' => 'superviseur',
            'organization_id' => null,
            'is_active' => true,
        ]);

        User::factory()->create([
            'name' => 'Admin système',
            'email' => 'system-admin@example.com',
            'role' => 'admin_systeme',
            'organization_id' => null,
            'is_active' => true,
        ]);

        $organization = Organization::create([
            'name' => 'Magasin Client',
            'slug' => 'magasin-client',
            'email' => 'client@example.com',
            'phone' => '0000000000',
            'plan' => 'starter',
            'status' => 'active',
            'is_super_admin' => false,
            'max_users' => 5,
            'max_terminals' => 2,
            'current_users' => 0,
            'current_terminals' => 0,
        ]);

        User::factory()->create([
            'name' => 'Administrateur client',
            'email' => 'client-admin@example.com',
            'role' => 'administrateur',
            'organization_id' => $organization->id,
            'is_active' => true,
        ]);

        $this->actingAs($superAdmin)
            ->get(route('admin.utilisateurs.index'))
            ->assertOk()
            ->assertSee('superviseur@example.com')
            ->assertSee('system-admin@example.com')
            ->assertDontSee('client-admin@example.com');
    }

    public function test_super_admin_dashboard_uses_global_user_management_route(): void
    {
        $superAdmin = User::factory()->create([
            'name' => 'Super Admin',
            'email' => 'superadmin@example.com',
            'role' => 'super_admin',
            'organization_id' => null,
            'is_active' => true,
            'must_change_password' => false,
        ]);

        $this->actingAs($superAdmin)
            ->get(route('admin.dashboard'))
            ->assertOk()
            ->assertSee(route('admin.accounts.index'))
            ->assertDontSee(route('utilisateurs.index'));
    }

    public function test_supervisor_has_a_separate_platform_login_and_cannot_access_sales_routes(): void
    {
        $supervisor = User::factory()->create([
            'name' => 'Superviseur',
            'email' => 'supervisor@example.com',
            'role' => 'superviseur',
            'organization_id' => null,
            'is_active' => true,
            'must_change_password' => false,
        ]);

        $this->get(route('supervisor.login'))
            ->assertOk()
            ->assertDontSee('Caisse &amp; Magasin')
            ->assertDontSee(route('login', ['espace' => 'caisse']));

        $this->post(route('supervisor.login.submit'), [
            'email' => $supervisor->email,
            'password' => 'password',
        ])->assertRedirect(route('admin.dashboard'));

        $this->assertAuthenticatedAs($supervisor);
        $this->get(route('admin.dashboard'))
            ->assertOk()
            ->assertSee('Indicateurs clés')
            ->assertDontSee(route('caisse.index'));

        $this->get(route('caisse.index'))->assertForbidden();
        $this->get(route('articles.index'))->assertForbidden();
        $this->get(route('factures.index'))->assertForbidden();
    }

    public function test_system_admin_uses_platform_login_and_is_rejected_from_cash_login(): void
    {
        $systemAdmin = User::factory()->create([
            'name' => 'Admin système',
            'email' => 'system-admin@example.com',
            'role' => 'admin_systeme',
            'organization_id' => null,
            'is_active' => true,
            'must_change_password' => false,
        ]);

        $this->post(route('login.submit'), [
            'email' => $systemAdmin->email,
            'password' => 'password',
            'espace' => 'caisse',
        ])->assertSessionHasErrors('email');

        $this->post(route('supervisor.login.submit'), [
            'email' => $systemAdmin->email,
            'password' => 'password',
        ])->assertRedirect(route('admin.dashboard'));

        $this->assertAuthenticatedAs($systemAdmin);
        $this->get(route('admin.dashboard'))->assertOk();
        $this->get(route('caisse.index'))->assertForbidden();
    }

    public function test_system_accounts_page_only_lists_platform_supervisors_and_admins(): void
    {
        $superAdmin = User::factory()->create([
            'role' => 'super_admin',
            'organization_id' => null,
            'is_active' => true,
        ]);
        User::factory()->create([
            'name' => 'Superviseur',
            'email' => 'supervisor@example.com',
            'role' => 'superviseur',
            'organization_id' => null,
        ]);
        User::factory()->create([
            'name' => 'Admin système',
            'email' => 'system-admin@example.com',
            'role' => 'admin_systeme',
            'organization_id' => null,
        ]);
        User::factory()->create([
            'name' => 'Admin central',
            'email' => 'central-admin@example.com',
            'role' => 'administrateur',
            'organization_id' => null,
        ]);
        $organization = Organization::create([
            'name' => 'Organisation cliente',
            'slug' => 'organisation-cliente',
            'email' => 'organization@example.com',
            'plan' => 'starter',
            'status' => 'active',
        ]);
        User::factory()->create([
            'name' => 'Utilisateur caisse',
            'email' => 'cashier@example.com',
            'role' => 'caissier',
            'organization_id' => null,
        ]);
        User::factory()->create([
            'name' => 'Administrateur client',
            'email' => 'client-admin@example.com',
            'role' => 'administrateur',
            'organization_id' => $organization->id,
        ]);

        $this->actingAs($superAdmin)
            ->get(route('admin.accounts.index'))
            ->assertOk()
            ->assertSee('supervisor@example.com')
            ->assertSee('system-admin@example.com')
            ->assertSee('central-admin@example.com')
            ->assertDontSee('cashier@example.com')
            ->assertDontSee('client-admin@example.com');
    }

    public function test_supervisor_dashboard_shows_subscription_statistics(): void
    {
        User::factory()->create([
            'role' => 'superviseur',
            'organization_id' => null,
            'is_active' => true,
        ]);

        Organization::create([
            'name' => 'Nouveau commerce',
            'slug' => 'nouveau-commerce',
            'email' => 'new@example.com',
            'plan' => 'trial',
            'trial_ends_at' => now()->addDays(14),
            'status' => 'active',
            'created_at' => now(),
        ]);
        $paidOrganization = Organization::create([
            'name' => 'Abonnement Pro',
            'slug' => 'abonnement-pro',
            'email' => 'pro@example.com',
            'plan' => 'pro',
            'subscription_ends_at' => now()->addDays(3),
            'status' => 'active',
        ]);
        $paidOrganization->forceFill(['created_at' => now()->subDays(10)])->saveQuietly();

        $expiredTrial = Organization::create([
            'name' => 'Essai expiré',
            'slug' => 'essai-expire',
            'email' => 'expired@example.com',
            'plan' => 'trial',
            'trial_ends_at' => now()->subDay(),
            'status' => 'active',
        ]);
        $expiredTrial->forceFill(['created_at' => now()->subDays(20)])->saveQuietly();

        $this->actingAs(User::where('role', 'superviseur')->firstOrFail())
            ->get(route('admin.dashboard'))
            ->assertOk()
            ->assertViewHas('statistics', function (array $statistics) {
                $this->assertSame(3, $statistics['totalOrganizations']);
                $this->assertSame(1, $statistics['newOrganizationsToday']);
                $this->assertSame(1, $statistics['activeTrials']);
                $this->assertSame(1, $statistics['activeSubscriptions']);
                $this->assertSame(1, $statistics['expiredTrials']);
                $this->assertSame(1, $statistics['expiringSubscriptions']);

                return true;
            });
    }
}
