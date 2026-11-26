<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ExampleTest extends TestCase
{
    use RefreshDatabase;

    /**
     * A basic test example.
     */
    public function test_the_application_returns_a_successful_response(): void
    {
        $user = User::factory()->create([
            'email' => 'admin@caisse.com',
            'name' => 'Administrateur',
            'role' => 'administrateur',
            'is_active' => true,
            'password' => bcrypt('a-new-secure-password'),
        ]);

        $this->actingAs($user)
            ->get('/dashboard')
            ->assertRedirect(route('admin.dashboard'));
    }

    public function test_default_admin_is_not_created_implicitly_when_the_database_has_no_user(): void
    {
        $this->get('/login')
            ->assertDontSee('Compte autorisé :')
            ->assertDontSee('value="admin@caisse.com"')
            ->assertDontSee('value="admin123"')
            ->assertDontSee('Compte administrateur requis pour accéder à la caisse.');

        $this->from('/login')->post('/login', [
            'email' => 'admin@caisse.com',
            'password' => 'admin123',
        ])->assertSessionHasErrors('email');

        $this->assertDatabaseCount('users', 0);
    }

    public function test_provisioned_default_admin_must_change_password_before_using_the_application(): void
    {
        User::factory()->create([
            'name' => 'Administrateur',
            'email' => 'admin@caisse.com',
            'role' => 'administrateur',
            'is_active' => true,
            'must_change_password' => true,
            'password' => bcrypt('admin123'),
        ]);

        $this->get('/login')
            ->assertDontSee('Compte autorisé :')
            ->assertDontSee('value="admin@caisse.com"')
            ->assertDontSee('value="admin123"')
            ->assertDontSee('Compte administrateur requis pour accéder à la caisse.');

        $response = $this->from('/login')->post('/login', [
            'email' => 'admin@caisse.com',
            'password' => 'admin123',
        ]);
        $response->assertRedirect(route('password.change'));
        $this->assertDatabaseHas('users', [
            'email' => 'admin@caisse.com',
            'role' => 'administrateur',
            'has_logged_in' => true,
        ]);
        $this->assertDatabaseCount('caisse_sessions', 0);

        $this->get('/dashboard')->assertRedirect(route('password.change'));
        $this->get(route('password.change'))->assertOk();

        $this->put(route('password.change.update'), [
            'current_password' => 'admin123',
            'password' => 'a-new-secure-password',
            'password_confirmation' => 'a-new-secure-password',
        ])->assertRedirect(route('admin.dashboard'));

        $this->get('/dashboard')->assertRedirect(route('admin.dashboard'));
        $this->post('/logout');
        $this->get('/login')->assertDontSee('Compte autorisé :');

        $this->from('/login')->post('/login', [
            'email' => 'admin@caisse.com',
            'password' => 'a-new-secure-password',
        ])->assertRedirect(route('admin.dashboard'));
    }

    public function test_default_credentials_are_not_shown_after_admin_password_is_changed(): void
    {
        User::factory()->create([
            'email' => 'admin@caisse.com',
            'role' => 'administrateur',
            'is_active' => true,
            'password' => bcrypt('a-different-password'),
        ]);

        $this->get('/login')->assertDontSee('Compte autorisé :');
    }

    public function test_admin_can_log_in_with_a_changed_password(): void
    {
        User::factory()->create([
            'email' => 'admin@caisse.com',
            'role' => 'administrateur',
            'is_active' => true,
            'password' => bcrypt('a-new-secure-password'),
        ]);

        $this->from('/login')->post('/login', [
            'email' => 'admin@caisse.com',
            'password' => 'a-new-secure-password',
        ])->assertRedirect(route('admin.dashboard'));
    }

    public function test_login_is_rate_limited_after_repeated_failures(): void
    {
        for ($attempt = 0; $attempt < 5; $attempt++) {
            $this->from('/login')->post('/login', [
                'email' => 'unknown@example.com',
                'password' => 'incorrect-password',
            ])->assertRedirect('/login');
        }

        $this->from('/login')->post('/login', [
            'email' => 'unknown@example.com',
            'password' => 'incorrect-password',
        ])->assertTooManyRequests();
    }
}
