<?php

namespace Tests\Feature;

use App\Models\Article;
use App\Models\Facture;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ReportPaginationTest extends TestCase
{
    use RefreshDatabase;

    public function test_sales_report_paginates_rows_but_keeps_totals_for_the_full_period(): void
    {
        $this->actingAs(User::factory()->create([
            'email' => 'admin@caisse.com',
            'role' => 'administrateur',
            'is_active' => true,
            'password' => bcrypt('a-new-secure-password'),
        ]));

        for ($index = 1; $index <= 11; $index++) {
            Facture::create([
                'numero_facture' => sprintf('FAC-REPORT-%03d', $index),
                'montant_total' => 10,
                'montant_paye' => 10,
                'montant_net' => 10,
                'statut' => 'payee',
                'created_at' => now(),
            ]);
        }

        $this->get(route('rapports.vente-mensuelle', ['per_page' => 10]))
            ->assertOk()
            ->assertSee('FAC-REPORT-011')
            ->assertDontSee('FAC-REPORT-001')
            ->assertSee('110.00')
            ->assertSee('11', false)
            ->assertSee('per_page=10', false);
    }

    public function test_product_statistics_are_paginated(): void
    {
        $this->actingAs(User::factory()->create([
            'email' => 'admin@caisse.com',
            'role' => 'administrateur',
            'is_active' => true,
            'password' => bcrypt('a-new-secure-password'),
        ]));

        for ($index = 1; $index <= 11; $index++) {
            Article::create([
                'nom' => sprintf('Article rapport %02d', $index),
                'categorie' => 'Test',
                'prix' => 10,
                'prix_achat' => 5,
                'taux_tva' => 20,
                'quantite_stock' => 5,
                'stock_minimum' => 1,
                'code_barre' => sprintf('REPORT-%03d', $index),
                'is_actif' => true,
            ]);
        }

        $this->get(route('rapports.produits-populaires', ['per_page' => 10]))
            ->assertOk()
            ->assertSee('Article rapport 01')
            ->assertDontSee('Article rapport 11')
            ->assertSee('per_page=10', false);
    }

    public function test_statistical_reports_render_the_pagination_controls(): void
    {
        $this->actingAs(User::factory()->create([
            'email' => 'admin@caisse.com',
            'role' => 'administrateur',
            'is_active' => true,
            'password' => bcrypt('a-new-secure-password'),
        ]));

        $reports = [
            route('rapports.vente-journaliere'),
            route('rapports.vente-hebdomadaire'),
            route('rapports.vente-mensuelle'),
            route('rapports.produits-populaires'),
            route('rapports.produits-moins-vendus'),
            route('rapports.marges-et-benefices'),
            route('rapports.stock-faible'),
            route('rapports.clients-fidelites'),
            route('rapports.ventes-par-caissier'),
            route('rapports.periode', [
                'date_debut' => now()->startOfMonth()->toDateString(),
                'date_fin' => now()->toDateString(),
            ]),
        ];

        foreach ($reports as $report) {
            $this->get($report)
                ->assertOk()
                ->assertSee('Résultats par page');
        }
    }
}
