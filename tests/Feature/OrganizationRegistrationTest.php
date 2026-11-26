<?php

namespace Tests\Feature;

use App\Models\Organization;
use App\Models\OrganizationDatabase;
use App\Models\User;
use App\Services\TenantDatabaseManager;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;
use RuntimeException;

class OrganizationRegistrationTest extends TestCase
{
    use RefreshDatabase;

    public function test_registration_page_is_accessible(): void
    {
        $this->get(route('register'))
            ->assertOk()
            ->assertSee('Inscrivez votre organisation')
            ->assertSee('14 jours')
            ->assertSee('autocomplete="organization"', false)
            ->assertSee('autocomplete="new-password"', false);
    }

    public function test_login_page_offers_a_registration_link(): void
    {
        $this->get(route('login'))
            ->assertOk()
            ->assertSee(route('register'))
            ->assertSee('Nouveau commerce');
    }

    public function test_organization_and_admin_account_are_created_successfully(): void
    {
        $this->fakeTenantProvisioning();

        $response = $this->post(route('register.submit'), $this->registrationData());

        $response->assertRedirect(route('login'));
        $this->assertGuest();

        $organization = Organization::where('email', 'contact@atlas.example')->firstOrFail();
        $admin = User::where('email', 'admin@atlas.example')->firstOrFail();

        $this->assertSame('epicerie-atlas', $organization->slug);
        $this->assertSame('trial', $organization->plan);
        $this->assertSame('pending', $organization->status);
        $this->assertSame(now()->addDays(14)->toDateString(), $organization->trial_ends_at->toDateString());
        $this->assertSame(2, $organization->max_users);
        $this->assertSame(1, $organization->max_terminals);
        $this->assertSame(1, $organization->current_users);
        $this->assertSame(0, $organization->current_terminals);

        $this->assertSame('administrateur', $admin->role);
        $this->assertSame($organization->id, $admin->organization_id);
        $this->assertFalse((bool) $admin->is_active);
        $this->assertTrue(Hash::check('AtlasSecret123', $admin->password));
    }

    public function test_tenant_provisioning_failure_is_shown_and_removes_the_pending_organization(): void
    {
        $this->mock(TenantDatabaseManager::class, function ($mock) {
            $mock->shouldReceive('provision')
                ->once()
                ->andThrow(new RuntimeException('Tenant database unavailable.'));
        });

        $this->from(route('register'))
            ->post(route('register.submit'), $this->registrationData())
            ->assertRedirect(route('register'))
            ->assertSessionHas('error', 'Impossible de créer l’espace et sa base de données. Vérifiez la configuration MySQL et réessayez.');

        $this->get(route('register'))
            ->assertOk()
            ->assertSee('Impossible de créer l’espace et sa base de données. Vérifiez la configuration MySQL et réessayez.');

        $this->assertDatabaseCount('organizations', 0);
        $this->assertDatabaseCount('users', 0);
    }

    public function test_organization_slug_is_unique(): void
    {
        $this->fakeTenantProvisioning();

        Organization::create([
            'name' => 'Épicerie Atlas',
            'slug' => 'epicerie-atlas',
            'email' => 'existing@atlas.example',
        ]);

        $this->post(route('register.submit'), $this->registrationData())
            ->assertRedirect(route('login'));

        $this->assertDatabaseHas('organizations', [
            'email' => 'contact@atlas.example',
            'slug' => 'epicerie-atlas-1',
        ]);
    }

    public function test_registration_validates_required_fields_and_email_uniqueness(): void
    {
        $this->from(route('register'))
            ->post(route('register.submit'), [])
            ->assertRedirect(route('register'))
            ->assertSessionHasErrors([
                'organization_name',
                'organization_email',
                'admin_name',
                'admin_email',
                'password',
            ]);

        Organization::create([
            'name' => 'Organisation existante',
            'slug' => 'organisation-existante',
            'email' => 'contact@atlas.example',
        ]);
        User::create([
            'name' => 'Administrateur existant',
            'email' => 'admin@atlas.example',
            'password' => 'ExistingSecret123',
            'role' => 'administrateur',
        ]);

        $this->from(route('register'))
            ->post(route('register.submit'), $this->registrationData())
            ->assertRedirect(route('register'))
            ->assertSessionHasErrors(['organization_email', 'admin_email']);

        $this->assertDatabaseCount('organizations', 1);
        $this->assertDatabaseCount('users', 1);
    }

    public function test_authenticated_user_cannot_create_another_organization_via_registration(): void
    {
        $admin = User::factory()->create([
            'role' => 'administrateur',
            'organization_id' => null,
        ]);
        $this->actingAs($admin);

        $this->post(route('register.submit'), $this->registrationData())
            ->assertRedirect(route('admin.dashboard'));

        $this->assertDatabaseCount('organizations', 0);
    }

    private function registrationData(): array
    {
        return [
            'organization_name' => 'Épicerie Atlas',
            'organization_email' => 'contact@atlas.example',
            'phone' => '+212 600 000 000',
            'city' => 'Casablanca',
            'address' => '10 rue Atlas',
            'admin_name' => 'Ahmed Benali',
            'admin_email' => 'admin@atlas.example',
            'password' => 'AtlasSecret123',
            'password_confirmation' => 'AtlasSecret123',
        ];
    }

    private function fakeTenantProvisioning(): void
    {
        $database = new OrganizationDatabase([
            'database_name' => 'caisse_tenant_epicerie_atlas',
            'database_connection' => 'mysql',
            'is_active' => true,
        ]);

        $this->mock(TenantDatabaseManager::class, function ($mock) use ($database) {
            $mock->shouldReceive('provision')->once()->andReturn($database);
            $mock->shouldReceive('copyUser')->once();
        });
    }
}
