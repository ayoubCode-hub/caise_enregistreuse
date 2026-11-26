<?php

namespace Tests\Feature;

use App\Models\Client;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ClientLoyaltyTest extends TestCase
{
    use RefreshDatabase;

    public function test_ajax_point_adjustments_return_the_updated_balance(): void
    {
        $client = Client::create([
            'nom' => 'Client fidèle',
            'points_fidelite' => 10,
            'is_active' => true,
        ]);
        $user = User::factory()->create([
            'role' => 'administrateur',
            'is_active' => true,
            'must_change_password' => false,
        ]);

        $this->actingAs($user)
            ->postJson(route('clients.ajouter-points', $client), ['points' => 4])
            ->assertOk()
            ->assertJsonPath('points_fidelite', 14);

        $this->postJson(route('clients.deduire-points', $client), ['points' => 3])
            ->assertOk()
            ->assertJsonPath('points_fidelite', 11);

        $this->assertDatabaseHas('clients', [
            'id' => $client->id,
            'points_fidelite' => 11,
        ]);
    }

    public function test_ajax_deduction_rejects_insufficient_points_without_changing_balance(): void
    {
        $client = Client::create([
            'nom' => 'Client fidèle',
            'points_fidelite' => 2,
            'is_active' => true,
        ]);
        $user = User::factory()->create([
            'role' => 'administrateur',
            'is_active' => true,
            'must_change_password' => false,
        ]);

        $this->actingAs($user)
            ->postJson(route('clients.deduire-points', $client), ['points' => 3])
            ->assertUnprocessable()
            ->assertJsonPath('message', 'Points insuffisants.');

        $this->assertDatabaseHas('clients', [
            'id' => $client->id,
            'points_fidelite' => 2,
        ]);
    }

    public function test_client_profile_exposes_a_live_points_counter_and_ajax_forms(): void
    {
        $client = Client::create([
            'nom' => 'Client fidèle',
            'points_fidelite' => 2,
            'is_active' => true,
        ]);
        $user = User::factory()->create([
            'role' => 'administrateur',
            'is_active' => true,
            'must_change_password' => false,
        ]);

        $this->actingAs($user)
            ->get(route('clients.show', $client))
            ->assertOk()
            ->assertSee('data-client-loyalty-points', false)
            ->assertSee('data-loyalty-form', false);
    }
}
