<?php

namespace Tests\Feature;

use App\Models\Article;
use App\Models\CaisseSession;
use App\Models\Client;
use App\Models\Facture;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class CaisseSessionTest extends TestCase
{
    use RefreshDatabase;

    public function test_admin_can_create_cash_session(): void
    {
        $user = User::factory()->create([
            'name' => 'Administrateur',
            'email' => 'admin@caisse.com',
            'role' => 'administrateur',
            'is_active' => true,
            'password' => bcrypt('a-new-secure-password'),
        ]);

        $response = $this->actingAs($user)
            ->from('/')->post(route('caisse-sessions.store'), [
                'fond_initial' => 1000,
                'notes' => 'Session de test',
            ]);

        $response->assertRedirect();
        $this->assertDatabaseHas('caisse_sessions', [
            'user_id' => $user->id,
            'fond_initial' => 1000,
            'statut' => 'ouverte',
        ]);
    }

    public function test_admin_can_close_cash_session_with_counted_final_fund(): void
    {
        $user = User::factory()->create([
            'role' => 'administrateur',
            'is_active' => true,
        ]);
        $session = CaisseSession::create([
            'user_id' => $user->id,
            'fond_initial' => 100,
            'statut' => 'ouverte',
            'ouverture_at' => now(),
        ]);

        $response = $this->actingAs($user)
            ->post(route('caisse-sessions.fermer', $session), [
                'fond_final' => 125,
                'motif_ecart' => 'Écart de caisse justifié',
            ]);

        $response->assertRedirect(route('caisse-sessions.show', $session));
        $this->assertDatabaseHas('caisse_sessions', [
            'id' => $session->id,
            'fond_final' => 125,
            'statut' => 'fermee',
        ]);
    }

    public function test_admin_can_open_session_report_from_session_history(): void
    {
        $user = User::factory()->create([
            'role' => 'administrateur',
            'is_active' => true,
        ]);
        $session = CaisseSession::create([
            'user_id' => $user->id,
            'fond_initial' => 100,
            'fond_final' => 100,
            'statut' => 'fermee',
            'ouverture_at' => now()->subHour(),
            'fermeture_at' => now(),
        ]);

        $response = $this->actingAs($user)
            ->get(route('caisse-sessions.rapport', $session));

        $response->assertRedirect(route('caisse.rapport-z', $session));

        $this->actingAs($user)
            ->followingRedirects()
            ->get(route('caisse-sessions.rapport', $session))
            ->assertOk()
            ->assertSee('RAPPORT Z (CLOTURE)');
    }

    public function test_admin_can_validate_sale_without_null_total(): void
    {
        $user = User::factory()->create([
            'name' => 'Administrateur',
            'email' => 'admin@caisse.com',
            'role' => 'administrateur',
            'is_active' => true,
            'password' => bcrypt('a-new-secure-password'),
        ]);

        CaisseSession::create([
            'user_id' => $user->id,
            'fond_initial' => 1000,
            'fond_actuel' => 1000,
            'statut' => 'ouverte',
        ]);

        $article = Article::create([
            'nom' => 'Produit test',
            'description' => 'Produit pour test de vente',
            'categorie' => 'Test',
            'prix' => 25.00,
            'prix_achat' => 15.00,
            'taux_tva' => 20,
            'quantite_stock' => 10,
            'stock_minimum' => 1,
            'code_barre' => 'ABC123',
            'is_actif' => true,
        ]);

        $response = $this->actingAs($user)
            ->post(route('caisse.process'), [
                'client_id' => null,
                'client_nom' => 'Client test',
                'client_email' => 'client@example.com',
                'client_telephone' => '0600000000',
                'notes' => 'Test de validation',
                'articles' => [[
                    'id' => $article->id,
                    'quantite' => 1,
                    'remise' => 0,
                    'type_remise' => 'montant',
                ]],
                'remise_globale' => 0,
                'type_remise_globale' => 'montant',
                'montant_especes' => 25,
                'montant_carte' => 0,
                'montant_cheque' => 0,
                'est_mise_en_attente' => false,
            ]);

        $response->assertOk();
        $response->assertJsonPath('stocks.0.id', $article->id);
        $response->assertJsonPath('stocks.0.quantite_stock', 9);
        $response->assertJsonPath('fidelite', null);
        $this->assertDatabaseHas('factures', [
            'user_id' => $user->id,
            'montant_total' => 25.00,
            'statut' => 'payee',
        ]);
        $this->assertDatabaseHas('articles', [
            'id' => $article->id,
            'quantite_stock' => 9,
        ]);
    }

    public function test_paid_sale_awards_loyalty_points_and_returns_the_new_balance(): void
    {
        [$user, $article, $client] = $this->createLoyaltySaleFixtures();

        $this->actingAs($user)->postJson(route('caisse.process'), [
            'client_id' => $client->id,
            'articles' => [[
                'id' => $article->id,
                'quantite' => 1,
            ]],
            'mode_vente' => 'cash',
            'est_mise_en_attente' => false,
        ])->assertOk()
            ->assertJsonPath('fidelite.client_id', $client->id)
            ->assertJsonPath('fidelite.points_gagnes', 2)
            ->assertJsonPath('fidelite.points_total', 7)
            ->assertJsonPath('fidelite.paiement_confirme', true);

        $this->assertDatabaseHas('clients', [
            'id' => $client->id,
            'points_fidelite' => 7,
        ]);
        $this->assertNotNull($client->factures()->latest('id')->first()->loyalty_points_awarded_at);
    }

    public function test_unpaid_sale_does_not_award_loyalty_points(): void
    {
        [$user, $article, $client] = $this->createLoyaltySaleFixtures();

        $this->actingAs($user)->postJson(route('caisse.process'), [
            'client_id' => $client->id,
            'articles' => [[
                'id' => $article->id,
                'quantite' => 1,
            ]],
            'mode_vente' => 'credit',
            'est_mise_en_attente' => false,
        ])->assertOk()
            ->assertJsonPath('fidelite.points_gagnes', 0)
            ->assertJsonPath('fidelite.points_total', 5)
            ->assertJsonPath('fidelite.paiement_confirme', false);

        $this->assertDatabaseHas('clients', [
            'id' => $client->id,
            'points_fidelite' => 5,
        ]);
        $this->assertDatabaseHas('factures', [
            'client_id' => $client->id,
            'statut' => 'en_attente',
        ]);
    }

    public function test_payment_of_a_pending_invoice_awards_loyalty_points_only_once(): void
    {
        [$user, $article, $client] = $this->createLoyaltySaleFixtures();

        $saleResponse = $this->actingAs($user)->postJson(route('caisse.process'), [
            'client_id' => $client->id,
            'articles' => [[
                'id' => $article->id,
                'quantite' => 1,
            ]],
            'mode_vente' => 'credit',
            'est_mise_en_attente' => false,
        ])->assertOk();

        $factureId = $saleResponse->json('facture_id');

        $this->post(route('factures.mark-as-paid', $factureId))
            ->assertRedirect(route('factures.show', $factureId));

        $this->assertDatabaseHas('clients', [
            'id' => $client->id,
            'points_fidelite' => 7,
        ]);

        $this->post(route('factures.mark-as-paid', $factureId))
            ->assertRedirect(route('factures.show', $factureId));

        $this->assertDatabaseHas('clients', [
            'id' => $client->id,
            'points_fidelite' => 7,
        ]);
    }

    public function test_payment_of_an_832_dh_invoice_awards_8_points(): void
    {
        $user = User::factory()->create([
            'role' => 'administrateur',
            'is_active' => true,
            'must_change_password' => false,
        ]);
        CaisseSession::create([
            'user_id' => $user->id,
            'fond_initial' => 100,
            'statut' => 'ouverte',
        ]);
        $article = Article::create([
            'nom' => 'Produit grand montant',
            'prix' => 832.60,
            'prix_achat' => 400,
            'taux_tva' => 0,
            'quantite_stock' => 2,
            'stock_minimum' => 1,
            'code_barre' => 'FIDELITE-832',
            'is_actif' => true,
        ]);
        $client = Client::create([
            'nom' => 'Client grand montant',
            'points_fidelite' => 0,
            'is_active' => true,
        ]);

        $saleResponse = $this->actingAs($user)->postJson(route('caisse.process'), [
            'client_id' => $client->id,
            'articles' => [[
                'id' => $article->id,
                'quantite' => 1,
            ]],
            'mode_vente' => 'credit',
            'est_mise_en_attente' => false,
        ])->assertOk()
            ->assertJsonPath('fidelite.points_gagnes', 0)
            ->assertJsonPath('fidelite.points_total', 0);

        $factureId = $saleResponse->json('facture_id');

        $this->post(route('factures.mark-as-paid', $factureId))
            ->assertRedirect(route('factures.show', $factureId));

        $this->assertDatabaseHas('clients', [
            'id' => $client->id,
            'points_fidelite' => 8,
        ]);
    }

    public function test_editing_a_facture_to_paid_awards_points_and_cannot_award_twice(): void
    {
        [$user, $article, $client] = $this->createLoyaltySaleFixtures();

        $saleResponse = $this->actingAs($user)->postJson(route('caisse.process'), [
            'client_id' => $client->id,
            'articles' => [[
                'id' => $article->id,
                'quantite' => 1,
            ]],
            'mode_vente' => 'credit',
            'est_mise_en_attente' => false,
        ])->assertOk();

        $factureId = $saleResponse->json('facture_id');
        $payload = [
            'montant_paye' => 250,
            'statut' => 'payee',
        ];

        $this->put(route('factures.update', $factureId), $payload)
            ->assertRedirect(route('factures.show', $factureId));

        $this->assertDatabaseHas('clients', [
            'id' => $client->id,
            'points_fidelite' => 7,
        ]);

        $this->put(route('factures.update', $factureId), $payload)
            ->assertRedirect(route('factures.show', $factureId));

        $this->assertDatabaseHas('clients', [
            'id' => $client->id,
            'points_fidelite' => 7,
        ]);
    }

    public function test_facture_cannot_be_marked_as_paid_below_its_net_total(): void
    {
        [$user, $article, $client] = $this->createLoyaltySaleFixtures();

        $saleResponse = $this->actingAs($user)->postJson(route('caisse.process'), [
            'client_id' => $client->id,
            'articles' => [[
                'id' => $article->id,
                'quantite' => 1,
            ]],
            'mode_vente' => 'credit',
            'est_mise_en_attente' => false,
        ])->assertOk();

        $factureId = $saleResponse->json('facture_id');

        $this->from(route('factures.edit', $factureId))
            ->put(route('factures.update', $factureId), [
                'montant_paye' => 0,
                'statut' => 'payee',
            ])
            ->assertSessionHasErrors('montant_paye');

        $this->assertDatabaseHas('clients', [
            'id' => $client->id,
            'points_fidelite' => 5,
        ]);
    }

    public function test_legacy_paid_invoice_with_missing_paid_amount_is_reconciled_and_awarded(): void
    {
        $user = User::factory()->create([
            'role' => 'administrateur',
            'is_active' => true,
            'must_change_password' => false,
        ]);
        $client = Client::create([
            'nom' => 'Client facture historique',
            'points_fidelite' => 0,
            'is_active' => true,
        ]);
        $facture = Facture::create([
            'numero_facture' => 'LEGACY-832',
            'client_id' => $client->id,
            'client_nom' => $client->nom,
            'montant_total' => 450.40,
            'montant_net' => 440.32,
            'montant_paye' => 0,
            'statut' => 'payee',
        ]);

        $this->actingAs($user)
            ->post(route('factures.mark-as-paid', $facture))
            ->assertRedirect(route('factures.show', $facture));

        $this->assertDatabaseHas('factures', [
            'id' => $facture->id,
            'montant_paye' => 440.32,
            'loyalty_points_awarded_at' => $facture->fresh()->loyalty_points_awarded_at,
        ]);
        $this->assertNotNull($facture->fresh()->loyalty_points_awarded_at);
        $this->assertDatabaseHas('clients', [
            'id' => $client->id,
            'points_fidelite' => 4,
        ]);

        $this->post(route('factures.mark-as-paid', $facture))
            ->assertRedirect(route('factures.show', $facture));

        $this->assertDatabaseHas('clients', [
            'id' => $client->id,
            'points_fidelite' => 4,
        ]);
    }

    private function createLoyaltySaleFixtures(): array
    {
        $user = User::factory()->create([
            'role' => 'administrateur',
            'is_active' => true,
            'must_change_password' => false,
        ]);

        CaisseSession::create([
            'user_id' => $user->id,
            'fond_initial' => 100,
            'statut' => 'ouverte',
        ]);

        $article = Article::create([
            'nom' => 'Produit fidélité',
            'prix' => 250,
            'prix_achat' => 100,
            'taux_tva' => 0,
            'quantite_stock' => 10,
            'stock_minimum' => 1,
            'code_barre' => 'FIDELITE-001',
            'is_actif' => true,
        ]);

        $client = Client::create([
            'nom' => 'Client fidèle',
            'points_fidelite' => 5,
            'is_active' => true,
        ]);

        return [$user, $article, $client];
    }
}
