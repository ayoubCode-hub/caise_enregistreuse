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
            'password' => bcrypt('admin123'),
        ]);

        $this->actingAs($user)
            ->get('/dashboard')
            ->assertStatus(200);
    }

    public function test_default_admin_can_login_when_no_user_exists(): void
    {
        $response = $this->from('/login')->post('/login', [
            'email' => 'admin@caisse.com',
            'password' => 'admin123',
        ]);

        $response->assertRedirect('/dashboard');
        $this->assertDatabaseHas('users', [
            'email' => 'admin@caisse.com',
            'role' => 'administrateur',
        ]);
    }
}
