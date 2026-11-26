<?php

namespace Tests\Feature;

use App\Models\Article;
use App\Models\CaisseSession;
use App\Models\Client;
use App\Models\Commande;
use App\Models\Facture;
use App\Models\Fournisseur;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ListSearchPaginationTest extends TestCase
{
    use RefreshDatabase;

    public function test_all_paginated_lists_filter_results_and_accept_page_size(): void
    {
        $user = User::factory()->create([
            'email' => 'admin@caisse.com',
            'role' => 'administrateur',
            'is_active' => true,
            'password' => bcrypt('a-new-secure-password'),
        ]);

        Article::create([
            'nom' => 'Article recherche universelle',
            'categorie' => 'Test',
            'prix' => 10,
            'prix_achat' => 5,
            'taux_tva' => 20,
            'quantite_stock' => 5,
            'stock_minimum' => 1,
            'code_barre' => 'LIST-001',
            'is_actif' => true,
        ]);
        Client::create([
            'nom' => 'Client recherche universelle',
            'email' => 'client-list@example.com',
        ]);
        $supplier = Fournisseur::create([
            'nom' => 'Fournisseur recherche universelle',
            'is_actif' => true,
        ]);
        Facture::create([
            'numero_facture' => 'FAC-LIST-001',
            'client_nom' => 'Client facture universelle',
            'montant_total' => 10,
            'statut' => 'en_attente',
        ]);
        Commande::create([
            'numero_commande' => 'CMD-LIST-001',
            'fournisseur_id' => $supplier->id,
            'user_id' => $user->id,
            'statut' => 'en_attente',
        ]);
        CaisseSession::create([
            'user_id' => $user->id,
            'statut' => 'ouverte',
            'notes' => 'Session recherche universelle',
        ]);

        $this->actingAs($user);

        $this->get(route('articles.index', ['q' => 'recherche universelle', 'per_page' => 25]))
            ->assertOk()
            ->assertSee('Article recherche universelle')
            ->assertSee('value="25" selected', false);

        $this->get(route('clients.index', ['q' => 'recherche universelle', 'per_page' => 25]))
            ->assertOk()
            ->assertSee('Client recherche universelle')
            ->assertSee('value="25" selected', false);

        $this->get(route('fournisseurs.index', ['q' => 'recherche universelle', 'per_page' => 25]))
            ->assertOk()
            ->assertSee('Fournisseur recherche universelle')
            ->assertSee('value="25" selected', false);

        $this->get(route('factures.index', ['q' => 'FAC-LIST-001', 'per_page' => 25]))
            ->assertOk()
            ->assertSee('FAC-LIST-001')
            ->assertSee('value="25" selected', false);

        $this->get(route('commandes.index', ['q' => 'Fournisseur recherche universelle', 'per_page' => 25]))
            ->assertOk()
            ->assertSee('CMD-LIST-001')
            ->assertSee('value="25" selected', false);

        $this->get(route('caisse-sessions.index', ['q' => 'Administrateur', 'per_page' => 25]))
            ->assertOk()
            ->assertSee('Administrateur')
            ->assertSee('value="25" selected', false);
    }

    public function test_client_search_and_pagination_preserve_query_parameters(): void
    {
        for ($index = 1; $index <= 11; $index++) {
            Client::create([
                'nom' => "Pagination client {$index}",
            ]);
        }

        $user = User::factory()->create([
            'email' => 'admin@caisse.com',
            'role' => 'administrateur',
            'is_active' => true,
            'password' => bcrypt('a-new-secure-password'),
        ]);

        $this->actingAs($user)
            ->get(route('clients.index', ['q' => 'Pagination client', 'per_page' => 10]))
            ->assertOk()
            ->assertSee('q=Pagination%20client', false)
            ->assertSee('per_page=10', false);
    }
}
