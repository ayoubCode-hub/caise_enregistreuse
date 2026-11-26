<?php

namespace Tests\Feature;

use App\Models\CaisseSession;
use App\Models\MouvementCaisse;
use App\Models\Organization;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class UserManagementTest extends TestCase
{
    use RefreshDatabase;

    public function test_only_administrators_can_access_user_management(): void
    {
        $cashier = User::factory()->create([
            'role' => 'caissier',
            'is_active' => true,
            'must_change_password' => false,
        ]);

        $this->actingAs($cashier)
            ->get(route('utilisateurs.index'))
            ->assertForbidden();
    }

    public function test_administrator_can_view_user_list_and_account_forms(): void
    {
        $admin = $this->createAdministrator();
        $user = User::factory()->create([
            'role' => 'caissier',
            'organization_id' => $admin->organization_id,
            'is_active' => true,
            'must_change_password' => false,
        ]);

        $this->actingAs($admin)
            ->get(route('utilisateurs.index'))
            ->assertOk()
            ->assertSee('Gestion des utilisateurs')
            ->assertSee($user->email);

        $this->get(route('utilisateurs.create'))
            ->assertOk()
            ->assertSee('Mot de passe initial');

        $this->get(route('utilisateurs.edit', $user))
            ->assertOk()
            ->assertSee($user->email)
            ->assertSee('Réinitialiser le mot de passe');
    }

    public function test_administrator_can_create_user_with_forced_password_change(): void
    {
        $admin = $this->createAdministrator();

        $this->mock(\App\Services\TenantDatabaseManager::class, function ($mock) {
            $mock->shouldReceive('createUser')->once()->andReturnUsing(function ($attributes, $database) {
                return User::create($attributes);
            });
        });

        $this->actingAs($admin)->post(route('utilisateurs.store'), [
            'name' => 'Nouveau caissier',
            'email' => 'cashier@example.com',
            'role' => 'caissier',
            'is_active' => '1',
            'password' => 'temporary-password',
            'password_confirmation' => 'temporary-password',
        ])->assertRedirect(route('utilisateurs.index'));

        $this->assertDatabaseHas('users', [
            'email' => 'cashier@example.com',
            'role' => 'caissier',
            'is_active' => true,
            'must_change_password' => true,
        ]);
    }

    public function test_administrator_can_reset_password_and_change_user_role(): void
    {
        $admin = $this->createAdministrator();
        $user = User::factory()->create([
            'role' => 'caissier',
            'organization_id' => $admin->organization_id,
            'is_active' => true,
            'must_change_password' => false,
        ]);

        $this->actingAs($admin)->put(route('utilisateurs.update', $user), [
            'name' => $user->name,
            'email' => $user->email,
            'role' => 'gerant',
            'is_active' => '1',
            'password' => 'a-new-temporary-password',
            'password_confirmation' => 'a-new-temporary-password',
        ])->assertRedirect(route('utilisateurs.index'));

        $this->assertDatabaseHas('users', [
            'id' => $user->id,
            'role' => 'gerant',
            'must_change_password' => true,
        ]);
    }

    public function test_last_active_administrator_cannot_be_demoted_or_deactivated(): void
    {
        $admin = $this->createAdministrator();

        $this->actingAs($admin)->put(route('utilisateurs.update', $admin), [
            'name' => $admin->name,
            'email' => $admin->email,
            'role' => 'caissier',
            'is_active' => '1',
        ])->assertSessionHasErrors('role');

        $this->assertDatabaseHas('users', [
            'id' => $admin->id,
            'role' => 'administrateur',
            'is_active' => true,
        ]);
    }

    public function test_user_with_cash_register_history_cannot_be_deleted(): void
    {
        $admin = $this->createTenantAdministrator();
        $cashier = User::factory()->create([
            'organization_id' => $admin->organization_id,
            'role' => 'caissier',
            'is_active' => true,
        ]);

        $session = CaisseSession::create([
            'user_id' => $cashier->id,
            'fond_initial' => 0,
            'fond_final' => 0,
            'total_ventes' => 0,
            'total_especes' => 0,
            'total_carte' => 0,
            'total_cheque' => 0,
            'statut' => 'ouverte',
            'ouverture_at' => now(),
        ]);

        MouvementCaisse::create([
            'caisse_session_id' => $session->id,
            'user_id' => $cashier->id,
            'type_mouvement' => 'entree',
            'montant' => 10,
            'motif' => 'Test',
        ]);

        $this->actingAs($admin)
            ->from(route('utilisateurs.index'))
            ->delete(route('utilisateurs.destroy', $cashier))
            ->assertRedirect(route('utilisateurs.index'));

        $this->assertDatabaseHas('users', ['id' => $cashier->id]);
    }

    public function test_user_without_business_history_can_be_deleted(): void
    {
        $admin = $this->createTenantAdministrator();
        $cashier = User::factory()->create([
            'organization_id' => $admin->organization_id,
            'role' => 'caissier',
            'is_active' => true,
        ]);

        $this->actingAs($admin)
            ->delete(route('utilisateurs.destroy', $cashier))
            ->assertRedirect(route('utilisateurs.index'))
            ->assertSessionHas('success', 'Utilisateur supprimé avec succès.');

        $this->assertDatabaseMissing('users', ['id' => $cashier->id]);
    }

    public function test_managed_users_can_log_in_and_are_required_to_change_initial_password(): void
    {
        User::factory()->create([
            'email' => 'cashier@example.com',
            'role' => 'caissier',
            'is_active' => true,
            'must_change_password' => true,
            'password' => 'temporary-password',
        ]);

        $this->post(route('login.submit'), [
            'email' => 'cashier@example.com',
            'password' => 'temporary-password',
        ])->assertRedirect(route('password.change'));
    }

    public function test_user_can_complete_required_password_change(): void
    {
        $user = User::factory()->create([
            'role' => 'caissier',
            'is_active' => true,
            'must_change_password' => true,
            'password' => 'temporary-password',
        ]);

        $this->actingAs($user)->put(route('password.change.update'), [
            'current_password' => 'temporary-password',
            'password' => 'a-secure-new-password',
            'password_confirmation' => 'a-secure-new-password',
        ])->assertRedirect(route('dashboard'));

        $this->assertDatabaseHas('users', [
            'id' => $user->id,
            'must_change_password' => false,
        ]);
    }

    public function test_password_change_invalidates_sessions_with_the_previous_password_hash(): void
    {
        $user = User::factory()->create([
            'role' => 'caissier',
            'is_active' => true,
            'must_change_password' => false,
            'password' => 'temporary-password',
        ]);
        $previousPasswordHash = $user->password;

        $this->actingAs($user)->put(route('password.change.update'), [
            'current_password' => 'temporary-password',
            'password' => 'a-secure-new-password',
            'password_confirmation' => 'a-secure-new-password',
        ])->assertRedirect(route('dashboard'));

        $this->withSession(['password_hash_web' => $previousPasswordHash])
            ->actingAs($user->fresh())
            ->get(route('dashboard'))
            ->assertRedirect(route('login'));

        $this->assertGuest();
    }

    public function test_deactivated_user_is_logged_out_and_cannot_use_an_existing_session(): void
    {
        $user = User::factory()->create([
            'role' => 'caissier',
            'is_active' => false,
            'must_change_password' => false,
        ]);

        $this->actingAs($user)
            ->get(route('dashboard'))
            ->assertRedirect(route('login'))
            ->assertSessionHasErrors('email');

        $this->assertGuest();
    }

    private function createAdministrator(): User
    {
        $organization = Organization::create([
            'name' => 'Organisation de test',
            'slug' => 'org-test-'.fake()->unique()->numberBetween(1000, 9999),
            'email' => 'org-test-'.fake()->unique()->numberBetween(1000, 9999).'@example.com',
            'plan' => 'enterprise',
            'status' => 'active',
            'max_users' => 10,
            'max_terminals' => 5,
        ]);

        \App\Models\OrganizationDatabase::create([
            'organization_id' => $organization->id,
            'database_name' => 'tenant_test_'.$organization->id,
            'database_username' => 'root',
            'database_password' => '',
            'is_active' => true,
        ]);

        return User::factory()->create([
            'email' => 'admin-'.fake()->unique()->numberBetween(1000, 9999).'@example.com',
            'role' => 'administrateur',
            'organization_id' => $organization->id,
            'is_active' => true,
            'must_change_password' => false,
        ]);
    }

    private function createTenantAdministrator(): User
    {
        $organization = Organization::create([
            'name' => 'Magasin de test',
            'slug' => 'magasin-de-test',
            'email' => 'magasin@example.com',
            'plan' => 'starter',
            'status' => 'active',
            'max_users' => 2,
            'max_terminals' => 1,
        ]);

        return User::factory()->create([
            'email' => 'tenant-admin@example.com',
            'role' => 'administrateur',
            'organization_id' => $organization->id,
            'is_active' => true,
            'must_change_password' => false,
        ]);
    }
}
