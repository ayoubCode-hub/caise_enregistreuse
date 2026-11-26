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

class WorkflowIntegrityTest extends TestCase
{
    use RefreshDatabase;

    public function test_receiving_a_confirmed_order_increases_stock_and_updates_purchase_cost(): void
    {
        $user = $this->manager();
        $fournisseur = $this->supplier();
        $article = $this->article(['quantite_stock' => 3, 'prix_achat' => 12]);
        $commande = Commande::create([
            'numero_commande' => 'CMD-RECEIVE-001',
            'fournisseur_id' => $fournisseur->id,
            'statut' => 'confirmee',
            'montant_total' => 24,
            'user_id' => $user->id,
        ]);
        $commande->commandeArticles()->create([
            'article_id' => $article->id,
            'quantite_commandee' => 2,
            'quantite_recue' => 0,
            'prix_unitaire' => 12,
            'prix_total' => 24,
        ]);

        $this->actingAs($user)
            ->post(route('commandes.recevoir', $commande))
            ->assertRedirect();

        $this->assertDatabaseHas('articles', [
            'id' => $article->id,
            'quantite_stock' => 5,
            'prix_achat' => 12,
        ]);
        $this->assertDatabaseHas('commande_articles', [
            'commande_id' => $commande->id,
            'quantite_recue' => 2,
        ]);
        $this->assertDatabaseHas('commandes', [
            'id' => $commande->id,
            'statut' => 'recue',
        ]);
    }

    public function test_a_cashier_cannot_manage_articles_or_read_another_users_cash_session(): void
    {
        $cashier = User::factory()->create([
            'role' => 'caissier',
            'is_active' => true,
            'must_change_password' => false,
        ]);
        $otherUser = User::factory()->create([
            'role' => 'caissier',
            'is_active' => true,
            'must_change_password' => false,
        ]);
        $session = CaisseSession::create([
            'user_id' => $otherUser->id,
            'fond_initial' => 100,
            'statut' => 'ouverte',
            'ouverture_at' => now(),
        ]);

        $this->actingAs($cashier)
            ->get(route('articles.index'))
            ->assertForbidden();

        $this->get(route('caisse-sessions.show', $session))
            ->assertForbidden();
    }

    public function test_a_cashier_can_only_open_one_cash_session_at_a_time(): void
    {
        $cashier = User::factory()->create([
            'role' => 'caissier',
            'is_active' => true,
            'must_change_password' => false,
        ]);
        $this->actingAs($cashier);

        $this->post(route('caisse-sessions.store'), ['fond_initial' => 50])->assertRedirect();
        $this->from(route('caisse-sessions.create'))
            ->post(route('caisse-sessions.store'), ['fond_initial' => 75])
            ->assertSessionHasErrors('fond_initial');

        $this->assertDatabaseCount('caisse_sessions', 1);
    }

    public function test_direct_invoice_creation_is_transactional_and_checks_available_stock(): void
    {
        $user = $this->manager();
        $article = $this->article(['quantite_stock' => 1]);

        $this->actingAs($user)
            ->from(route('factures.create'))
            ->post(route('factures.store'), [
                'articles' => [['id' => $article->id, 'quantite' => 2]],
            ])
            ->assertSessionHasErrors('articles');

        $this->assertDatabaseCount('factures', 0);
        $this->assertDatabaseHas('articles', ['id' => $article->id, 'quantite_stock' => 1]);

        $this->post(route('factures.store'), [
            'client_id' => Client::create(['nom' => 'Client facture', 'is_active' => true])->id,
            'articles' => [['id' => $article->id, 'quantite' => 1]],
        ])->assertRedirect();

        $facture = Facture::firstOrFail();
        $this->assertSame('en_attente', $facture->statut);
        $this->assertNotNull($facture->user_id);
        $this->assertNull($facture->caisse_session_id);
        $this->assertDatabaseHas('ligne_factures', [
            'facture_id' => $facture->id,
            'prix_achat_unitaire' => 10,
        ]);
        $this->assertDatabaseHas('articles', ['id' => $article->id, 'quantite_stock' => 0]);
    }

    public function test_item_and_invoice_discounts_are_both_applied_to_the_amount_due(): void
    {
        $user = $this->manager();
        CaisseSession::create([
            'user_id' => $user->id,
            'fond_initial' => 100,
            'statut' => 'ouverte',
            'ouverture_at' => now(),
        ]);
        $article = $this->article([
            'prix' => 100,
            'prix_achat' => 40,
            'quantite_stock' => 2,
            'taux_tva' => 0,
        ]);

        $response = $this->actingAs($user)->postJson(route('caisse.process'), [
            'client_telephone' => '0600000000',
            'articles' => [[
                'id' => $article->id,
                'quantite' => 1,
                'remise' => 10,
                'type_remise' => 'montant',
            ]],
            'remise_globale' => 10,
            'type_remise_globale' => 'montant',
            'mode_vente' => 'cash',
            'est_mise_en_attente' => false,
        ])->assertOk();

        $facture = Facture::findOrFail($response->json('facture_id'));
        $this->assertSame('80.00', $facture->montant_net);
        $this->assertSame('90.00', $facture->ligneFactures()->firstOrFail()->prix_net);
        $this->assertSame('40.00', $facture->ligneFactures()->firstOrFail()->prix_achat_unitaire);
    }

    public function test_cancelling_an_unpaid_invoice_restores_stock_once(): void
    {
        $user = $this->manager();
        CaisseSession::create([
            'user_id' => $user->id,
            'fond_initial' => 100,
            'statut' => 'ouverte',
            'ouverture_at' => now(),
        ]);
        $article = $this->article(['quantite_stock' => 2]);
        $sale = $this->actingAs($user)->postJson(route('caisse.process'), [
            'client_telephone' => '0600000000',
            'articles' => [['id' => $article->id, 'quantite' => 1]],
            'mode_vente' => 'credit',
            'est_mise_en_attente' => false,
        ])->assertOk();
        $factureId = $sale->json('facture_id');

        $this->postJson(route('caisse.cancel-invoice', $factureId), ['motif' => 'Erreur de saisie'])
            ->assertOk();
        $this->postJson(route('caisse.cancel-invoice', $factureId), ['motif' => 'Double annulation'])
            ->assertStatus(409);
        $this->post(route('factures.mark-as-paid', $factureId))->assertStatus(409);

        $this->assertDatabaseHas('articles', ['id' => $article->id, 'quantite_stock' => 2]);
        $this->assertDatabaseHas('factures', ['id' => $factureId, 'statut' => 'annulee']);
    }

    public function test_return_refunds_original_payment_methods_and_deducts_available_loyalty_points(): void
    {
        $user = $this->manager();
        $sessionOrigine = CaisseSession::create([
            'user_id' => $user->id,
            'fond_initial' => 100,
            'fond_final' => 160,
            'total_ventes' => 100,
            'total_especes' => 60,
            'total_carte' => 40,
            'statut' => 'fermee',
            'ouverture_at' => now()->subDay(),
            'fermeture_at' => now()->subDay(),
        ]);
        $session = CaisseSession::create([
            'user_id' => $user->id,
            'fond_initial' => 100,
            'statut' => 'ouverte',
            'ouverture_at' => now(),
        ]);
        $client = Client::create([
            'nom' => 'Client retour',
            'telephone' => '0600000001',
            'points_fidelite' => 0,
            'is_active' => true,
        ]);
        $article = $this->article(['quantite_stock' => 0, 'prix' => 100, 'prix_achat' => 40]);
        $facture = Facture::create([
            'numero_facture' => 'FAC-RETURN-001',
            'user_id' => $user->id,
            'client_id' => $client->id,
            'caisse_session_id' => $sessionOrigine->id,
            'montant_total' => 100,
            'montant_paye' => 100,
            'montant_net' => 100,
            'montant_especes' => 60,
            'montant_carte' => 40,
            'statut' => 'payee',
        ]);
        $facture->forceFill([
            'created_at' => now()->subDay(),
            'updated_at' => now()->subDay(),
        ])->save();
        $ligne = $facture->ligneFactures()->create([
            'article_id' => $article->id,
            'quantite' => 1,
            'prix_unitaire' => 100,
            'prix_achat_unitaire' => 40,
            'prix_total' => 100,
            'prix_net' => 100,
        ]);
        $this->assertSame(1, $facture->attribuerPointsFidelite());
        $client->update(['points_fidelite' => 3]);

        $this->actingAs($user)
            ->get(route('factures.show', $facture))
            ->assertOk()
            ->assertSee('Retourner et rembourser')
            ->assertSee('name="motif"', false);

        $this->post(route('caisse.return-item', [$facture, $ligne]), ['motif' => 'Produit non conforme'])
            ->assertRedirect(route('factures.show', $facture))
            ->assertSessionHas('success', fn (string $message): bool => str_contains($message, '100,00 DH')
                && str_contains($message, '60,00 DH espèces')
                && str_contains($message, '40,00 DH carte')
                && str_contains($message, 'Points fidélité retirés : 1'));

        $this->assertDatabaseHas('ligne_factures', [
            'id' => $ligne->id,
            'est_retourne' => true,
            'montant_rembourse' => 100,
            'remboursement_especes' => 60,
            'remboursement_carte' => 40,
            'remboursement_caisse_session_id' => $session->id,
        ]);
        $this->assertDatabaseHas('articles', ['id' => $article->id, 'quantite_stock' => 1]);
        $this->assertDatabaseHas('clients', ['id' => $client->id, 'points_fidelite' => 2]);
        $this->assertSame('-100.00', $session->fresh()->total_ventes);
        $this->assertSame('-60.00', $session->fresh()->total_especes);
        $this->assertSame('-40.00', $session->fresh()->total_carte);
        $this->assertSame('100.00', $sessionOrigine->fresh()->total_ventes);

        $this->get(route('rapports.vente-journaliere'))
            ->assertOk()
            ->assertSee('-100.00 DH');
        $this->get(route('dashboard'))
            ->assertOk()
            ->assertSee('-100.00 DH');
    }

    public function test_margin_report_uses_the_recorded_purchase_cost_and_flags_unknown_legacy_costs(): void
    {
        $user = $this->manager();
        $article = $this->article(['prix' => 100, 'prix_achat' => 40]);
        $facture = Facture::create([
            'numero_facture' => 'FAC-MARGIN-001',
            'user_id' => $user->id,
            'montant_total' => 100,
            'montant_paye' => 100,
            'montant_net' => 100,
            'statut' => 'payee',
        ]);
        $facture->ligneFactures()->create([
            'article_id' => $article->id,
            'quantite' => 1,
            'prix_unitaire' => 100,
            'prix_achat_unitaire' => 40,
            'prix_total' => 100,
            'prix_net' => 100,
        ]);

        $this->actingAs($user)
            ->get(route('rapports.marges-et-benefices'))
            ->assertOk()
            ->assertSee('40.00')
            ->assertSee('60.00');

        $facture->ligneFactures()->update(['prix_achat_unitaire' => null]);
        $this->get(route('rapports.marges-et-benefices'))
            ->assertOk()
            ->assertSee('Incomplète')
            ->assertSee('Une partie des ventes ne possède pas de coût');
    }

    private function manager(): User
    {
        $organization = \App\Models\Organization::create([
            'name' => 'Organisation workflow',
            'slug' => 'org-workflow-'.fake()->unique()->numberBetween(1000, 9999),
            'email' => 'workflow-'.fake()->unique()->numberBetween(1000, 9999).'@example.com',
            'plan' => 'enterprise',
            'status' => 'active',
            'max_users' => 10,
            'max_terminals' => 5,
        ]);

        return User::factory()->create([
            'role' => 'administrateur',
            'organization_id' => $organization->id,
            'is_active' => true,
            'must_change_password' => false,
        ]);
    }

    private function supplier(): Fournisseur
    {
        return Fournisseur::create([
            'nom' => 'Fournisseur workflow',
            'is_actif' => true,
        ]);
    }

    private function article(array $overrides = []): Article
    {
        return Article::create(array_merge([
            'nom' => 'Article workflow',
            'prix' => 20,
            'prix_achat' => 10,
            'taux_tva' => 0,
            'quantite_stock' => 10,
            'stock_minimum' => 1,
            'code_barre' => 'WORKFLOW-'.uniqid(),
            'is_actif' => true,
        ], $overrides));
    }
}
