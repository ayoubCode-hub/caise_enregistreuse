<?php

namespace Tests\Feature;

use App\Models\Article;
use App\Models\CaisseSession;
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
            'password' => bcrypt('admin123'),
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
            'password' => bcrypt('admin123'),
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
                'client_nom' => null,
                'client_email' => null,
                'client_telephone' => null,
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
        $this->assertDatabaseHas('factures', [
            'user_id' => $user->id,
            'montant_total' => 25.00,
            'statut' => 'payee',
        ]);
    }
}
