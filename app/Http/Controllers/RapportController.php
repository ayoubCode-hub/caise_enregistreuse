<?php

namespace App\Http\Controllers;

use App\Models\Article;
use App\Models\CaisseSession;
use App\Models\Facture;
use App\Models\LigneFacture;
use Illuminate\Contracts\View\View;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\DB;

class RapportController extends Controller
{
    public function index()
    {
        return view('rapports.index');
    }

    public function venteJournaliere(Request $request): View
    {
        $aujourdHui = now()->startOfDay();
        $finJournee = $aujourdHui->copy()->endOfDay();
        $query = Facture::whereBetween('created_at', [$aujourdHui, $finJournee])->where('statut', 'payee');

        return $this->salesReport($request, $query, 'rapports.vente_journaliere', [], [$aujourdHui, $finJournee]);
    }

    public function venteHebdomadaire(Request $request): View
    {
        $debutSemaine = now()->startOfWeek();
        $finSemaine = now()->endOfWeek();
        $query = Facture::whereBetween('created_at', [$debutSemaine, $finSemaine])->where('statut', 'payee');

        return $this->salesReport($request, $query, 'rapports.vente_hebdomadaire', [], [$debutSemaine, $finSemaine]);
    }

    public function venteMensuelle(Request $request): View
    {
        $debutMois = now()->startOfMonth();
        $finMois = now()->endOfMonth();
        $query = Facture::whereBetween('created_at', [$debutMois, $finMois])->where('statut', 'payee');

        return $this->salesReport($request, $query, 'rapports.vente_mensuelle', [], [$debutMois, $finMois]);
    }

    public function produitsPopulaires(Request $request)
    {
        $query = $this->articlesWithSales()->orderByDesc('total_quantity');

        if ($request->query('export') === 'csv') {
            return $this->exportArticlesCsv($query->get(), 'produits-populaires');
        }

        $articles = $query
            ->paginate($this->perPage($request))
            ->withQueryString();

        return view('rapports.produits_populaires', compact('articles'));
    }

    public function produitsMoinsVendus(Request $request)
    {
        $query = $this->articlesWithSales()->orderBy('total_quantity');

        if ($request->query('export') === 'csv') {
            return $this->exportArticlesCsv($query->get(), 'produits-moins-vendus');
        }

        $articles = $query
            ->paginate($this->perPage($request))
            ->withQueryString();

        return view('rapports.produits_moins_vendus', compact('articles'));
    }

    public function margesEtBenefices(Request $request)
    {
        $ventesArticles = $this->salesByArticle()
            ->selectRaw('SUM(CASE WHEN lignes.prix_achat_unitaire IS NOT NULL THEN lignes.prix_achat_unitaire * lignes.quantite ELSE 0 END) as total_cost')
            ->selectRaw('SUM(CASE WHEN lignes.prix_achat_unitaire IS NULL THEN lignes.quantite ELSE 0 END) as missing_cost_quantity');

        $query = Article::query()
            ->leftJoinSub($ventesArticles, 'ventes_articles', function ($join) {
                $join->on('articles.id', '=', 'ventes_articles.article_id');
            })
            ->select('articles.*')
            ->selectRaw('COALESCE(ventes_articles.total_sales, 0) as total_sales')
            ->selectRaw('COALESCE(ventes_articles.total_cost, 0) as total_cost')
            ->selectRaw('COALESCE(ventes_articles.missing_cost_quantity, 0) as missing_cost_quantity')
            ->orderByDesc('total_sales');

        if ($request->query('export') === 'csv') {
            return $this->exportCsvRows(
                ['Article', 'Ventes totales', 'Coût total', 'Marge', 'Taux de marge %'],
                $query->get()->map(function ($a) {
                    $marge = (int) $a->missing_cost_quantity === 0 ? (float) $a->total_sales - (float) $a->total_cost : null;
                    $taux = $marge !== null && (float) $a->total_sales > 0 ? ($marge / (float) $a->total_sales) * 100 : null;
                    return [$a->nom, number_format((float) $a->total_sales, 2, ',', ' '), number_format((float) $a->total_cost, 2, ',', ' '), $marge === null ? 'N/A' : number_format($marge, 2, ',', ' '), $taux === null ? 'N/A' : number_format($taux, 1, ',', ' ')];
                }),
                'marges-et-benefices'
            );
        }

        $articles = $query
            ->paginate($this->perPage($request))
            ->withQueryString();

        $articles->getCollection()->each(function ($article) {
            $article->cout = (float) $article->total_cost;
            $article->marge = (int) $article->missing_cost_quantity === 0
                ? (float) $article->total_sales - (float) $article->total_cost
                : null;
            $article->taux_marge = $article->marge !== null && (float) $article->total_sales > 0
                ? ($article->marge / (float) $article->total_sales) * 100
                : null;
        });

        $totals = DB::table('factures')
            ->where('statut', 'payee')
            ->selectRaw('COALESCE(SUM(montant_net - COALESCE((SELECT SUM(lignes.montant_rembourse) FROM ligne_factures AS lignes WHERE lignes.facture_id = factures.id), 0)), 0) as chiffre_affaires')
            ->first();
        $chiffreAffaires = (float) $totals->chiffre_affaires;
        $coutTotal = (float) DB::table('ligne_factures as lignes')
            ->join('factures', 'factures.id', '=', 'lignes.facture_id')
            ->join('articles', 'articles.id', '=', 'lignes.article_id')
            ->where('factures.statut', 'payee')
            ->where('lignes.est_retourne', false)
            ->whereNotNull('lignes.prix_achat_unitaire')
            ->selectRaw('COALESCE(SUM(lignes.prix_achat_unitaire * lignes.quantite), 0) as total_cost')
            ->value('total_cost');
        $missingCostQuantity = (int) DB::table('ligne_factures as lignes')
            ->join('factures', 'factures.id', '=', 'lignes.facture_id')
            ->join('articles', 'articles.id', '=', 'lignes.article_id')
            ->where('factures.statut', 'payee')
            ->where('lignes.est_retourne', false)
            ->whereNull('lignes.prix_achat_unitaire')
            ->sum('lignes.quantite');
        $margeTotale = $missingCostQuantity === 0 ? $chiffreAffaires - $coutTotal : null;
        $tauxMarge = $margeTotale !== null && $chiffreAffaires > 0 ? ($margeTotale / $chiffreAffaires) * 100 : null;

        return view('rapports.marges_et_benefices', compact(
            'articles',
            'chiffreAffaires',
            'coutTotal',
            'margeTotale',
            'tauxMarge',
            'missingCostQuantity'
        ));
    }

    public function rapportFinDeJournee($caisseSessionId)
    {
        $session = CaisseSession::with('factures.ligneFactures.article', 'user')->findOrFail($caisseSessionId);

        if ($session->statut !== 'fermee') {
            return back()->with('error', __('Le rapport de fin de journée n\'est disponible que pour les sessions fermées'));
        }

        return view('rapports.fin_de_journee', compact('session'));
    }

    public function ventesParCaissier(Request $request)
    {
        $remboursements = DB::table('ligne_factures')
            ->select('facture_id')
            ->selectRaw('SUM(montant_rembourse) as montant_rembourse')
            ->groupBy('facture_id');
        $montantNet = 'factures.montant_net - COALESCE(remboursements.montant_rembourse, 0)';

        $ventesParCaissier = DB::table('factures')
            ->leftJoin('users', 'users.id', '=', 'factures.user_id')
            ->leftJoinSub($remboursements, 'remboursements', 'remboursements.facture_id', '=', 'factures.id')
            ->where('factures.statut', 'payee')
            ->select('factures.user_id')
            ->selectRaw('COALESCE(users.name, ?) as caissier', ['Utilisateur supprimé'])
            ->selectRaw('COUNT(*) as nombre_ventes')
            ->selectRaw("SUM({$montantNet}) as montant_total")
            ->selectRaw("AVG({$montantNet}) as panier_moyen")
            ->groupBy('factures.user_id', 'users.name')
            ->orderByDesc('montant_total');

        if ($request->query('export') === 'csv') {
            return $this->exportCsvRows(
                ['Caissier', 'Nombre de ventes', 'Montant total', 'Panier moyen'],
                $ventesParCaissier->get()->map(fn ($r) => [$r->caissier, $r->nombre_ventes, number_format((float) $r->montant_total, 2, ',', ' '), number_format((float) $r->panier_moyen, 2, ',', ' ')]),
                'ventes-par-caissier'
            );
        }

        $ventesParCaissier = $ventesParCaissier
            ->paginate($this->perPage($request))
            ->withQueryString();

        return view('rapports.ventes_par_caissier', compact('ventesParCaissier'));
    }

    public function ventesParHeure(Request $request)
    {
        $factures = Facture::where('statut', 'payee')
            ->whereDate('created_at', today())
            ->withSum('ligneFactures as montant_rembourse', 'montant_rembourse')
            ->get();

        $ventesParHeure = $factures->groupBy(function ($facture) {
            return $facture->created_at->format('H');
        })->map(function ($factures) {
            return [
                'nombre_ventes' => $factures->count(),
                'montant_total' => $factures->sum(fn (Facture $facture): float => max(0, (float) $facture->montant_net - (float) $facture->montant_rembourse)),
            ];
        });

        // Fill missing hours with 0
        for ($i = 0; $i < 24; $i++) {
            $heure = str_pad($i, 2, '0', STR_PAD_LEFT);
            if (! isset($ventesParHeure[$heure])) {
                $ventesParHeure[$heure] = [
                    'nombre_ventes' => 0,
                    'montant_total' => 0,
                ];
            }
        }

        ksort($ventesParHeure);

        if ($request->query('export') === 'csv') {
            return $this->exportCsvRows(
                ['Heure', 'Nombre de ventes', 'Montant total'],
                collect($ventesParHeure)->map(fn ($v, $h) => [$h.'h', $v['nombre_ventes'], number_format((float) $v['montant_total'], 2, ',', ' ')]),
                'ventes-par-heure'
            );
        }

        return view('rapports.ventes_par_heure', compact('ventesParHeure'));
    }

    public function stockFaible(Request $request)
    {
        $query = Article::stockFaible()->orderBy('quantite_stock', 'asc');

        if ($request->query('export') === 'csv') {
            return $this->exportArticlesCsv($query->get(), 'stock-faible');
        }

        $articles = $query
            ->paginate($this->perPage($request))
            ->withQueryString();

        return view('rapports.stock_faible', compact('articles'));
    }

    public function clientsFidelites(Request $request)
    {
        $remboursements = DB::table('ligne_factures')
            ->select('facture_id')
            ->selectRaw('SUM(montant_rembourse) as montant_rembourse')
            ->groupBy('facture_id');
        $montantNet = 'factures.montant_net - COALESCE(remboursements.montant_rembourse, 0)';

        $clients = Facture::query()
            ->leftJoinSub($remboursements, 'remboursements', 'remboursements.facture_id', '=', 'factures.id')
            ->where('factures.statut', 'payee')
            ->whereNotNull('factures.client_nom')
            ->select('factures.client_id', 'factures.client_nom', 'factures.client_email')
            ->selectRaw('COUNT(*) as nombre_factures')
            ->selectRaw("SUM({$montantNet}) as total_achats")
            ->selectRaw('MAX(factures.created_at) as dernier_achat')
            ->groupBy('factures.client_id', 'factures.client_nom', 'factures.client_email')
            ->orderByDesc('total_achats');

        if ($request->query('export') === 'csv') {
            return $this->exportCsvRows(
                ['Client', 'Email', 'Nombre de factures', 'Total achats', 'Dernier achat'],
                $clients->get()->map(fn ($r) => [$r->client_nom, $r->client_email ?? '', $r->nombre_factures, number_format((float) $r->total_achats, 2, ',', ' '), $r->dernier_achat ? \Illuminate\Support\Carbon::parse($r->dernier_achat)->format('d/m/Y') : '']),
                'clients-fidelites'
            );
        }

        $clients = $clients
            ->paginate($this->perPage($request))
            ->withQueryString();

        return view('rapports.clients_fidelites', compact('clients'));
    }

    public function periode(Request $request)
    {
        $validated = $request->validate([
            'date_debut' => 'required|date',
            'date_fin' => 'required|date|after_or_equal:date_debut',
            'per_page' => ['nullable', 'in:10,25,50,100'],
        ]);

        $dateDebut = $validated['date_debut'];
        $dateFin = $validated['date_fin'];
        $query = Facture::whereBetween('created_at', [
            Carbon::parse($dateDebut)->startOfDay(),
            Carbon::parse($dateFin)->endOfDay(),
        ])->where('statut', 'payee');

        return $this->salesReport($request, $query, 'rapports.periode', compact('dateDebut', 'dateFin'), [
            Carbon::parse($dateDebut)->startOfDay(),
            Carbon::parse($dateFin)->endOfDay(),
        ]);
    }

    private function perPage(Request $request): int
    {
        $validated = $request->validate([
            'per_page' => ['nullable', 'in:10,25,50,100'],
        ]);

        return (int) ($validated['per_page'] ?? 10);
    }

    private function salesByArticle()
    {
        $subtotal = '(SELECT SUM(lignes_remise.prix_net) FROM ligne_factures AS lignes_remise WHERE lignes_remise.facture_id = factures.id)';
        $netLineAmount = "CASE WHEN factures.type_remise = 'pourcentage' THEN lignes.prix_net * (1 - factures.remise / 100) "
            ."WHEN {$subtotal} > 0 THEN lignes.prix_net * (1 - factures.remise / {$subtotal}) "
            .'ELSE lignes.prix_net END';

        return DB::table('ligne_factures as lignes')
            ->join('factures', 'factures.id', '=', 'lignes.facture_id')
            ->where('factures.statut', 'payee')
            ->where('lignes.est_retourne', false)
            ->select('lignes.article_id')
            ->selectRaw('SUM(lignes.quantite) as total_quantity')
            ->selectRaw("SUM({$netLineAmount}) as total_sales")
            ->groupBy('lignes.article_id');
    }

    private function articlesWithSales()
    {
        return Article::query()
            ->leftJoinSub($this->salesByArticle(), 'ventes_articles', function ($join) {
                $join->on('articles.id', '=', 'ventes_articles.article_id');
            })
            ->select('articles.*')
            ->selectRaw('COALESCE(ventes_articles.total_quantity, 0) as total_quantity')
            ->selectRaw('COALESCE(ventes_articles.total_sales, 0) as total_sales');
    }

    private function salesReport(Request $request, Builder $query, string $viewName, array $data = [], ?array $periodeRemboursement = null): View
    {
        $totalVentes = (clone $query)->sum('montant_net');
        if ($periodeRemboursement) {
            [$debutRemboursement, $finRemboursement] = $periodeRemboursement;
            $totalVentes -= DB::table('ligne_factures')
                ->whereBetween('retourne_at', [$debutRemboursement, $finRemboursement])
                ->sum('montant_rembourse');
        }
        $totalFactures = (clone $query)->count();
        $totalArticles = LigneFacture::whereIn('facture_id', (clone $query)->select('id'))
            ->where('est_retourne', false)
            ->sum('quantite');

        if ($request->query('export') === 'csv') {
            return $this->exportSalesCsv(
                (clone $query)->with('user', 'client')->latest()->get(),
                'ventes'
            );
        }

        $factures = $query
            ->with('ligneFactures.article', 'user', 'client')
            ->latest()
            ->orderByDesc('id')
            ->paginate($this->perPage($request))
            ->withQueryString();

        return view($viewName, array_merge($data, compact('factures', 'totalVentes', 'totalArticles', 'totalFactures')));
    }

    private function exportCsvRows(array $headers, iterable $rows, string $filename): \Symfony\Component\HttpFoundation\StreamedResponse
    {
        return response()->streamDownload(function () use ($headers, $rows) {
            $out = fopen('php://output', 'w');
            fwrite($out, "\xEF\xBB\xBF");
            fputcsv($out, $headers);
            foreach ($rows as $row) {
                fputcsv($out, $row);
            }
            fclose($out);
        }, $filename . '-' . now()->format('Ymd-His') . '.csv', ['Content-Type' => 'text/csv; charset=UTF-8']);
    }

    private function exportArticlesCsv($articles, string $filename): \Symfony\Component\HttpFoundation\StreamedResponse
    {
        return response()->streamDownload(function () use ($articles) {
            $out = fopen('php://output', 'w');
            fwrite($out, "\xEF\xBB\xBF");
            fputcsv($out, ['Référence', 'Nom', 'Catégorie', 'Prix vente', 'Prix achat', 'Stock', 'Stock minimum', 'Total vendu']);
            foreach ($articles as $a) {
                fputcsv($out, [
                    $a->reference,
                    $a->nom,
                    $a->category?->nom ?? '—',
                    number_format((float) $a->prix, 2, ',', ' '),
                    number_format((float) $a->prix_achat, 2, ',', ' '),
                    $a->quantite_stock,
                    $a->stock_minimum,
                    $a->total_quantity ?? '',
                ]);
            }
            fclose($out);
        }, $filename . '-' . now()->format('Ymd-His') . '.csv', ['Content-Type' => 'text/csv; charset=UTF-8']);
    }

    private function exportSalesCsv($factures, string $filename): \Symfony\Component\HttpFoundation\StreamedResponse
    {
        return response()->streamDownload(function () use ($factures) {
            $out = fopen('php://output', 'w');
            fwrite($out, "\xEF\xBB\xBF");
            fputcsv($out, ['Date', 'N° Facture', 'Client', 'Caissier', 'Total HT', 'TVA', 'Total Net', 'Statut', 'Payé']);
            foreach ($factures as $f) {
                fputcsv($out, [
                    $f->created_at?->format('d/m/Y H:i'),
                    $f->numero_facture ?? $f->id,
                    $f->client?->nom ?? 'Comptoir',
                    $f->user?->name ?? '—',
                    number_format((float) $f->montant_ht, 2, ',', ' '),
                    number_format((float) $f->montant_tva, 2, ',', ' '),
                    number_format((float) $f->montant_net, 2, ',', ' '),
                    __($f->statut),
                    number_format((float) $f->montant_paye, 2, ',', ' '),
                ]);
            }
            fclose($out);
        }, $filename . '-' . now()->format('Ymd-His') . '.csv', ['Content-Type' => 'text/csv; charset=UTF-8']);
    }
}
