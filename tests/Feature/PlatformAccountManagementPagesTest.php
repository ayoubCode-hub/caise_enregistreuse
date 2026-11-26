<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class PlatformAccountManagementPagesTest extends TestCase
{
    use RefreshDatabase;

    public function test_supervisor_and_system_admin_manage_accounts_without_cash_register_navigation(): void
    {
        $supervisor = $this->createPlatformUser('superviseur', 'supervisor@example.com');
        $systemAdmin = $this->createPlatformUser('admin_systeme', 'system-admin@example.com');

        foreach ([$supervisor, $systemAdmin] as $platformUser) {
            $this->actingAs($platformUser)
                ->get(route('admin.utilisateurs.index'))
                ->assertOk()
                ->assertSee(route('admin.utilisateurs.create'))
                ->assertDontSee(route('caisse.index'));

            $this->get(route('admin.utilisateurs.create'))
                ->assertOk()
                ->assertSee(route('admin.utilisateurs.store'))
                ->assertSee('Superviseur')
                ->assertDontSee(route('utilisateurs.store'));
        }
    }

    public function test_system_accounts_link_opens_the_global_account_manager(): void
    {
        $superAdmin = $this->createPlatformUser('super_admin', 'superadmin@example.com');

        $this->actingAs($superAdmin)
            ->get(route('admin.accounts.index'))
            ->assertOk()
            ->assertSee(route('admin.utilisateurs.index'))
            ->assertDontSee(route('caisse.index'));
    }

    public function test_platform_administrator_can_delete_a_global_account_without_tenant_history_tables(): void
    {
        $superAdmin = $this->createPlatformUser('super_admin', 'superadmin@example.com');
        $supervisor = $this->createPlatformUser('superviseur', 'supervisor@example.com');

        $this->actingAs($superAdmin)
            ->delete(route('admin.utilisateurs.destroy', $supervisor))
            ->assertRedirect(route('admin.utilisateurs.index'));

        $this->assertDatabaseMissing('users', ['id' => $supervisor->id]);
    }

    private function createPlatformUser(string $role, string $email): User
    {
        return User::factory()->create([
            'name' => ucfirst(str_replace('_', ' ', $role)),
            'email' => $email,
            'role' => $role,
            'organization_id' => null,
            'is_active' => true,
            'must_change_password' => false,
        ]);
    }
}
