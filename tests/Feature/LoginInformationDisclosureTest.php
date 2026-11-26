<?php

namespace Tests\Feature;

use App\Models\Organization;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class LoginInformationDisclosureTest extends TestCase
{
    use RefreshDatabase;

    public function test_rejection_reason_is_not_disclosed_before_password_verification(): void
    {
        $reason = 'Confidential organization review details.';
        $organization = Organization::create([
            'name' => 'Organisation refusée',
            'slug' => 'organisation-refusee',
            'email' => 'contact@refusee.example',
            'status' => 'rejected',
            'rejection_reason' => $reason,
        ]);

        User::factory()->create([
            'email' => 'admin@refusee.example',
            'role' => 'administrateur',
            'organization_id' => $organization->id,
            'is_active' => true,
            'password' => 'temporary-password',
        ]);

        $this->from(route('login'))
            ->post(route('login.submit'), [
                'email' => 'admin@refusee.example',
                'password' => 'wrong-password',
            ])
            ->assertRedirect(route('login'))
            ->assertSessionHasErrors(['email' => 'Identifiants invalides.']);

        $this->get(route('login'))->assertDontSee($reason);

        $this->from(route('login'))
            ->post(route('login.submit'), [
                'email' => 'admin@refusee.example',
                'password' => 'temporary-password',
            ])
            ->assertRedirect(route('login'))
            ->assertSessionHasErrors(['email' => 'La demande d’activation pour votre organisation a été refusée. Raison : '.$reason]);

        $this->assertGuest();
    }
}
