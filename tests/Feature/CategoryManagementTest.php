<?php

namespace Tests\Feature;

use App\Models\Category;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class CategoryManagementTest extends TestCase
{
    use RefreshDatabase;

    public function test_new_article_form_starts_with_an_empty_category_list(): void
    {
        $user = User::factory()->create([
            'email' => 'admin@caisse.com',
            'role' => 'administrateur',
            'is_active' => true,
            'password' => bcrypt('a-new-secure-password'),
        ]);

        $this->actingAs($user)
            ->get(route('articles.create'))
            ->assertOk()
            ->assertSee('Sélectionner une catégorie')
            ->assertSee('Ajouter catégorie')
            ->assertDontSee('Alimentation')
            ->assertDontSee('Boissons')
            ->assertDontSee('Snacks');
    }

    public function test_category_can_be_added_and_then_selected_for_an_article(): void
    {
        $user = User::factory()->create([
            'email' => 'admin@caisse.com',
            'role' => 'administrateur',
            'is_active' => true,
            'password' => bcrypt('a-new-secure-password'),
        ]);

        $response = $this->actingAs($user)
            ->postJson(route('categories.store'), ['nom' => '  Épicerie  '])
            ->assertCreated()
            ->assertJsonPath('nom', 'Épicerie');

        $this->assertDatabaseHas('categories', ['nom' => 'Épicerie']);

        $this->get(route('articles.create'))
            ->assertOk()
            ->assertSee('value="Épicerie"', false);

        $this->post(route('articles.store'), [
            'nom' => 'Riz',
            'categorie' => 'Épicerie',
            'prix' => 2,
            'prix_achat' => 1,
            'taux_tva' => 20,
            'quantite_stock' => 10,
            'stock_minimum' => 2,
            'code_barre' => 'RIZ-001',
            'is_actif' => 1,
        ])->assertRedirect(route('articles.index'));

        $this->assertDatabaseHas('articles', [
            'nom' => 'Riz',
            'categorie' => 'Épicerie',
        ]);
    }

    public function test_duplicate_category_name_is_rejected(): void
    {
        $user = User::factory()->create([
            'email' => 'admin@caisse.com',
            'role' => 'administrateur',
            'is_active' => true,
            'password' => bcrypt('a-new-secure-password'),
        ]);
        Category::create(['nom' => 'Boissons']);

        $this->actingAs($user)
            ->postJson(route('categories.store'), ['nom' => 'Boissons'])
            ->assertUnprocessable()
            ->assertJsonValidationErrors('nom');
    }

    public function test_article_cannot_be_created_without_a_barcode(): void
    {
        $user = User::factory()->create([
            'email' => 'admin@caisse.com',
            'role' => 'administrateur',
            'is_active' => true,
            'password' => bcrypt('a-new-secure-password'),
        ]);

        $this->actingAs($user)
            ->from(route('articles.create'))
            ->post(route('articles.store'), [
                'nom' => 'Article sans code',
                'prix' => 2,
                'taux_tva' => 20,
                'quantite_stock' => 10,
                'stock_minimum' => 2,
                'is_actif' => 1,
            ])
            ->assertRedirect(route('articles.create'))
            ->assertSessionHasErrors('code_barre');

        $this->assertDatabaseMissing('articles', ['nom' => 'Article sans code']);
    }
}
