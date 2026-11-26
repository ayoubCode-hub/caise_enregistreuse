<?php

namespace Tests\Feature;

use App\Models\Article;
use App\Models\CaisseSession;
use App\Models\Client;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ClientSearchTest extends TestCase
{
    use RefreshDatabase;

    public function test_client_search_matches_email_and_excludes_inactive_clients(): void
    {
        $user = User::factory()->create([
            'email' => 'admin@caisse.com',
            'role' => 'administrateur',
            'is_active' => true,
            'password' => bcrypt('a-new-secure-password'),
        ]);
        Client::create([
            'nom' => 'Client Recherche',
            'email' => 'recherche@example.com',
            'telephone' => '0600000000',
            'is_active' => true,
        ]);
        Client::create([
            'nom' => 'Client Désactivé',
            'email' => 'inactive@example.com',
            'is_active' => false,
        ]);

        $this->actingAs($user)
            ->getJson(route('clients.search', ['q' => 'recherche@example']))
            ->assertOk()
            ->assertJsonCount(1)
            ->assertJsonPath('0.nom', 'Client Recherche')
            ->assertJsonPath('0.email', 'recherche@example.com');

        $this->getJson(route('clients.search', ['q' => 'in']))
            ->assertOk()
            ->assertJsonCount(0);
    }

    public function test_selected_existing_client_can_be_used_without_contact_details(): void
    {
        $user = User::factory()->create([
            'email' => 'admin@caisse.com',
            'role' => 'administrateur',
            'is_active' => true,
            'password' => bcrypt('a-new-secure-password'),
        ]);
        $client = Client::create([
            'nom' => 'Client Sans Coordonnées',
            'is_active' => true,
        ]);
        $article = Article::create([
            'nom' => 'Article test',
            'description' => 'Article pour facture de test',
            'categorie' => 'Test',
            'prix' => 10,
            'prix_achat' => 5,
            'taux_tva' => 20,
            'quantite_stock' => 5,
            'stock_minimum' => 1,
            'code_barre' => 'CLIENT-001',
            'is_actif' => true,
        ]);
        CaisseSession::create([
            'user_id' => $user->id,
            'fond_initial' => 0,
            'statut' => 'ouverte',
            'ouverture_at' => now(),
        ]);

        $this->actingAs($user)
            ->postJson(route('caisse.process'), [
                'client_id' => $client->id,
                'articles' => [[
                    'id' => $article->id,
                    'quantite' => 1,
                ]],
                'est_mise_en_attente' => true,
            ])
            ->assertOk()
            ->assertJsonPath('success', true);

        $this->assertDatabaseHas('factures', [
            'client_id' => $client->id,
            'client_nom' => 'Client Sans Coordonnées',
            'client_email' => null,
            'client_telephone' => null,
            'est_mise_en_attente' => true,
        ]);
    }
}
