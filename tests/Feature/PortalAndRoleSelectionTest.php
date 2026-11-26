<?php

namespace Tests\Feature;

use App\Models\Organization;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class PortalAndRoleSelectionTest extends TestCase
{
    use RefreshDatabase;

    private Organization $organization;

    protected function setUp(): void
    {
        parent::setUp();

        $this->organization = Organization::create([
            'name' => 'Boutique Test',
            'slug' => 'boutique-test',
            'email' => 'boutique@test.com',
            'phone' => '+212 600 000 000',
            'plan' => 'enterprise',
            'status' => 'active',
            'max_users' => 10,
            'max_terminals' => 2,
            'current_users' => 0,
            'current_terminals' => 0,
            'is_super_admin' => false,
        ]);
    }

    public function test_landing_page_is_accessible_and_shows_service_presentation(): void
    {
        $response = $this->get(route('welcome'));

        $response->assertOk();
        $response->assertSee('CaissePro');
        $response->assertSee('La caisse enregistreuse moderne qui propulse votre activité');
        $response->assertSee(route('auth.portal'));
        $response->assertSee(route('register'));
    }

    public function test_portal_page_shows_supervisor_and_caisse_options(): void
    {
        $response = $this->get(route('auth.portal'));

        $response->assertOk();
        $response->assertSee('Portail', false);
        $response->assertSee('Espace Superviseur', false);
        $response->assertSee('Espace Caisse', false);
        $response->assertSee(route('supervisor.login'));
        $response->assertSee(route('login', ['espace' => 'caisse']));
        $response->assertSee(route('register'));
    }

    public function test_supervisor_can_log_in_via_supervisor_space_and_redirects_to_admin_dashboard(): void
    {
        $supervisor = User::create([
            'name' => 'Super Admin',
            'email' => 'super@caisse.com',
            'password' => Hash::make('secret123'),
            'role' => 'administrateur',
            'organization_id' => null, // super admin
            'is_active' => true,
            'must_change_password' => false,
        ]);

        $response = $this->post(route('login.submit'), [
            'email' => 'super@caisse.com',
            'password' => 'secret123',
            'espace' => 'superviseur',
        ]);

        $response->assertRedirect(route('admin.dashboard'));
        $this->assertAuthenticatedAs($supervisor);
    }

    public function test_cashier_cannot_log_in_via_supervisor_space(): void
    {
        User::create([
            'name' => 'Caissier',
            'email' => 'caissier@caisse.com',
            'password' => Hash::make('caissier123'),
            'role' => 'caissier',
            'organization_id' => $this->organization->id,
            'is_active' => true,
            'must_change_password' => false,
        ]);

        $response = $this->post(route('login.submit'), [
            'email' => 'caissier@caisse.com',
            'password' => 'caissier123',
            'espace' => 'superviseur',
        ]);

        $response->assertSessionHasErrors('email');
        $this->assertGuest();
    }

    public function test_cashier_can_log_in_via_caisse_space_and_redirects_to_dashboard(): void
    {
        $cashier = User::create([
            'name' => 'Caissier',
            'email' => 'caissier@caisse.com',
            'password' => Hash::make('caissier123'),
            'role' => 'caissier',
            'organization_id' => $this->organization->id,
            'is_active' => true,
            'must_change_password' => false,
        ]);

        $response = $this->post(route('login.submit'), [
            'email' => 'caissier@caisse.com',
            'password' => 'caissier123',
            'espace' => 'caisse',
        ]);

        $response->assertRedirect(route('dashboard'));
        $this->assertAuthenticatedAs($cashier);
    }

    public function test_manager_can_log_in_via_caisse_space(): void
    {
        $manager = User::create([
            'name' => 'Gérant',
            'email' => 'gerant@caisse.com',
            'password' => Hash::make('gerant123'),
            'role' => 'gerant',
            'organization_id' => $this->organization->id,
            'is_active' => true,
            'must_change_password' => false,
        ]);

        $response = $this->post(route('login.submit'), [
            'email' => 'gerant@caisse.com',
            'password' => 'gerant123',
            'espace' => 'caisse',
        ]);

        $response->assertRedirect(route('dashboard'));
        $this->assertAuthenticatedAs($manager);
    }

    public function test_super_admin_is_rejected_on_caisse_space(): void
    {
        User::create([
            'name' => 'Super Admin',
            'email' => 'super@caisse.com',
            'password' => Hash::make('secret123'),
            'role' => 'administrateur',
            'organization_id' => null,
            'is_active' => true,
            'must_change_password' => false,
        ]);

        $response = $this->post(route('login.submit'), [
            'email' => 'super@caisse.com',
            'password' => 'secret123',
            'espace' => 'caisse',
        ]);

        $response->assertSessionHasErrors('email');
        $this->assertGuest();
    }
}
