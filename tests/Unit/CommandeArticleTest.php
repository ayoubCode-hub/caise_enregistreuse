<?php

namespace Tests\Unit;

use App\Models\Article;
use App\Models\Commande;
use App\Models\CommandeArticle;
use App\Models\Fournisseur;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class CommandeArticleTest extends TestCase
{
    use RefreshDatabase;

    public function test_received_quantity_cannot_exceed_ordered_quantity(): void
    {
        $fournisseur = Fournisseur::create([
            'nom' => 'Fournisseur Test',
            'contact' => 'Jean Dupont',
            'telephone' => '0102030405',
            'email' => 'test@fournisseur.fr',
            'adresse' => 'Paris',
            'is_actif' => true,
        ]);

        $commande = Commande::create([
            'numero_commande' => 'CMD-TEST-001',
            'fournisseur_id' => $fournisseur->id,
            'statut' => 'en_attente',
            'montant_total' => 0,
            'user_id' => null,
        ]);

        $article = Article::create([
            'nom' => 'Produit test',
            'description' => 'Description produit test',
            'categorie' => 'Divers',
            'prix' => 12.5,
            'prix_achat' => 8.0,
            'taux_tva' => 20.0,
            'quantite_stock' => 10,
            'stock_minimum' => 2,
            'code_barre' => 'TEST-001',
            'fournisseur_id' => $fournisseur->id,
            'is_actif' => true,
        ]);

        $ligne = CommandeArticle::create([
            'commande_id' => $commande->id,
            'article_id' => $article->id,
            'quantite_commandee' => 5,
            'quantite_recue' => 0,
            'prix_unitaire' => 10.0,
            'prix_total' => 50.0,
        ]);

        $this->expectException(\RuntimeException::class);

        $ligne->mettreAJourQuantiteRecue(10);
    }
}
