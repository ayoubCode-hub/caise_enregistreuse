<?php

namespace Tests\Feature;

use App\Models\Article;
use App\Models\Commande;
use App\Models\Fournisseur;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class CommandeControllerTest extends TestCase
{
    use RefreshDatabase;

    public function test_user_can_create_order_with_selected_articles(): void
    {
        $user = User::factory()->create([
            'role' => 'administrateur',
            'is_active' => true,
        ]);

        $fournisseur = Fournisseur::create([
            'nom' => 'Fournisseur Test',
            'contact' => 'Jean Dupont',
            'telephone' => '0102030405',
            'email' => 'test@fournisseur.fr',
            'adresse' => 'Paris',
            'is_actif' => true,
        ]);

        $article1 = Article::create([
            'nom' => 'Produit A',
            'description' => 'Description A',
            'categorie' => 'Divers',
            'prix' => 15.50,
            'prix_achat' => 10.00,
            'taux_tva' => 20,
            'quantite_stock' => 20,
            'stock_minimum' => 2,
            'code_barre' => 'A001',
            'fournisseur_id' => $fournisseur->id,
            'is_actif' => true,
        ]);

        $article2 = Article::create([
            'nom' => 'Produit B',
            'description' => 'Description B',
            'categorie' => 'Divers',
            'prix' => 25.00,
            'prix_achat' => 18.00,
            'taux_tva' => 20,
            'quantite_stock' => 15,
            'stock_minimum' => 2,
            'code_barre' => 'B001',
            'fournisseur_id' => $fournisseur->id,
            'is_actif' => true,
        ]);

        $response = $this->actingAs($user)
            ->from('/commandes/create')
            ->post(route('commandes.store'), [
                'fournisseur_id' => $fournisseur->id,
                'date_commande' => '2026-09-27',
                'date_reception_prevue' => '2026-09-30',
                'notes' => 'Commande test',
                'articles' => [
                    [
                        'article_id' => $article1->id,
                        'quantite' => 3,
                    ],
                    [
                        'article_id' => $article2->id,
                        'quantite' => 2,
                    ],
                ],
            ]);

        $response->assertRedirect();
        $this->assertDatabaseHas('commandes', [
            'fournisseur_id' => $fournisseur->id,
            'notes' => 'Commande test',
        ]);

        $commande = Commande::first();
        $this->assertDatabaseHas('commande_articles', [
            'commande_id' => $commande->id,
            'article_id' => $article1->id,
            'quantite_commandee' => 3,
        ]);
        $this->assertDatabaseHas('commande_articles', [
            'commande_id' => $commande->id,
            'article_id' => $article2->id,
            'quantite_commandee' => 2,
        ]);
    }

    public function test_user_can_update_order_with_selected_articles(): void
    {
        $user = User::factory()->create([
            'role' => 'administrateur',
            'is_active' => true,
        ]);

        $fournisseur = Fournisseur::create([
            'nom' => 'Fournisseur Edit',
            'contact' => 'Marie Martin',
            'telephone' => '0601020304',
            'email' => 'edit@fournisseur.fr',
            'adresse' => 'Lyon',
            'is_actif' => true,
        ]);

        $article1 = Article::create([
            'nom' => 'Produit X',
            'description' => 'Description X',
            'categorie' => 'Divers',
            'prix' => 18.00,
            'prix_achat' => 12.00,
            'taux_tva' => 20,
            'quantite_stock' => 30,
            'stock_minimum' => 3,
            'code_barre' => 'X001',
            'fournisseur_id' => $fournisseur->id,
            'is_actif' => true,
        ]);

        $article2 = Article::create([
            'nom' => 'Produit Y',
            'description' => 'Description Y',
            'categorie' => 'Divers',
            'prix' => 35.00,
            'prix_achat' => 22.00,
            'taux_tva' => 20,
            'quantite_stock' => 20,
            'stock_minimum' => 2,
            'code_barre' => 'Y001',
            'fournisseur_id' => $fournisseur->id,
            'is_actif' => true,
        ]);

        $commande = Commande::create([
            'numero_commande' => 'CMD-EDIT-001',
            'fournisseur_id' => $fournisseur->id,
            'statut' => 'en_attente',
            'montant_total' => 0,
            'date_commande' => '2026-09-27',
            'date_reception_prevue' => '2026-09-30',
            'notes' => 'Ancienne commande',
            'user_id' => $user->id,
        ]);

        $commande->commandeArticles()->create([
            'article_id' => $article1->id,
            'quantite_commandee' => 2,
            'quantite_recue' => 0,
            'prix_unitaire' => $article1->prix,
            'prix_total' => $article1->prix * 2,
        ]);

        $response = $this->actingAs($user)
            ->from(route('commandes.edit', $commande))
            ->put(route('commandes.update', $commande), [
                'fournisseur_id' => $fournisseur->id,
                'date_reception_prevue' => '2026-10-02',
                'notes' => 'Commande mise à jour',
                'articles' => [
                    [
                        'article_id' => $article1->id,
                        'quantite' => 3,
                    ],
                    [
                        'article_id' => $article2->id,
                        'quantite' => 1,
                    ],
                ],
            ]);

        $response->assertRedirect();
        $this->assertDatabaseHas('commandes', [
            'id' => $commande->id,
            'notes' => 'Commande mise à jour',
        ]);
        $this->assertDatabaseHas('commande_articles', [
            'commande_id' => $commande->id,
            'article_id' => $article1->id,
            'quantite_commandee' => 3,
        ]);
        $this->assertDatabaseHas('commande_articles', [
            'commande_id' => $commande->id,
            'article_id' => $article2->id,
            'quantite_commandee' => 1,
        ]);
    }
}
