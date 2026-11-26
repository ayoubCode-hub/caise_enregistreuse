<?php

namespace Tests\Feature;

use App\Models\Article;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class StockNotificationTest extends TestCase
{
    use RefreshDatabase;

    public function test_layout_shows_low_stock_count_and_articles(): void
    {
        $organization = \App\Models\Organization::create([
            'name' => 'Organisation stock test',
            'slug' => 'org-stock-test',
            'email' => 'stock-test@example.com',
            'plan' => 'enterprise',
            'status' => 'active',
            'max_users' => 10,
            'max_terminals' => 5,
        ]);

        $user = User::factory()->create([
            'email' => 'admin-stock@caisse.com',
            'role' => 'administrateur',
            'organization_id' => $organization->id,
            'is_active' => true,
            'password' => bcrypt('a-new-secure-password'),
        ]);

        Article::create([
            'nom' => 'Stock critique',
            'description' => 'Article sous son seuil minimum',
            'prix' => 10,
            'quantite_stock' => 2,
            'stock_minimum' => 3,
            'code_barre' => 'LOW-001',
            'categorie' => 'Test',
            'prix_achat' => 5,
            'taux_tva' => 20,
            'is_actif' => true,
        ]);
        Article::create([
            'nom' => 'Stock suffisant',
            'description' => 'Article au-dessus du seuil',
            'prix' => 10,
            'quantite_stock' => 20,
            'stock_minimum' => 3,
            'code_barre' => 'OK-001',
            'categorie' => 'Test',
            'prix_achat' => 5,
            'taux_tva' => 20,
            'is_actif' => true,
        ]);

        $this->actingAs($user)
            ->get(route('dashboard'))
            ->assertOk()
            ->assertSee('Notifications de stock faible')
            ->assertSee('Stocks faibles')
            ->assertSee('Stock critique')
            ->assertDontSee('Stock suffisant')
            ->assertSee('Voir les stocks faibles')
            ->assertSee('1 article(s)');
    }
}
