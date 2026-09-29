<?php

namespace App\Http\Controllers;

use App\Models\Facture;
use App\Models\Article;
use App\Models\CaisseSession;
use App\Models\Client;
use Illuminate\Http\Request;

class RapportController extends Controller
{
    public function index()
    {
        return view('rapports.index');
    }

    public function venteJournaliere()
    {
        $aujourdHui = now()->startOfDay();
        $factures = Facture::whereDate('created_at', $aujourdHui)
            ->where('statut', 'payee')
            ->with('ligneFactures.article', 'user', 'client')
            ->get();

        $totalVentes = $factures->sum('montant_total');
        $totalArticles = $factures->sum(function ($facture) {
            return $facture->ligneFactures->sum('quantite');
        });

        return view('rapports.vente_journaliere', compact('factures', 'totalVentes', 'totalArticles'));
    }

    public function venteHebdomadaire()
    {
        $debutSemaine = now()->startOfWeek();
        $finSemaine = now()->endOfWeek();

        $factures = Facture::whereBetween('created_at', [$debutSemaine, $finSemaine])
            ->where('statut', 'payee')
            ->with('ligneFactures.article', 'user', 'client')
            ->get();

        $totalVentes = $factures->sum('montant_total');
        $totalArticles = $factures->sum(function ($facture) {
            return $facture->ligneFactures->sum('quantite');
        });

        return view('rapports.vente_hebdomadaire', compact('factures', 'totalVentes', 'totalArticles'));
    }

    public function venteMensuelle()
    {
        $debutMois = now()->startOfMonth();
        $finMois = now()->endOfMonth();

        $factures = Facture::whereBetween('created_at', [$debutMois, $finMois])
            ->where('statut', 'payee')
            ->with('ligneFactures.article', 'user', 'client')
            ->get();

        $totalVentes = $factures->sum('montant_total');
        $totalArticles = $factures->sum(function ($facture) {
            return $facture->ligneFactures->sum('quantite');
        });

        return view('rapports.vente_mensuelle', compact('factures', 'totalVentes', 'totalArticles'));
    }

    public function produitsPopulaires()
    {
        $articles = Article::with('ligneFactures')
            ->get()
            ->map(function ($article) {
                $quantiteVendue = $article->ligneFactures->sum('quantite');
                $montantTotal = $article->ligneFactures->sum('prix_total');
                $article->total_quantity = $quantiteVendue;
                $article->total_sales = $montantTotal;
                return $article;
            })
            ->sortByDesc('total_quantity')
            ->take(20);

        return view('rapports.produits_populaires', compact('articles'));
    }

    public function produitsMoinsVendus()
    {
        $articles = Article::with('ligneFactures')
            ->get()
            ->map(function ($article) {
                $quantiteVendue = $article->ligneFactures->sum('quantite');
                $montantTotal = $article->ligneFactures->sum('prix_total');
                $article->total_quantity = $quantiteVendue;
                $article->total_sales = $montantTotal;
                return $article;
            })
            ->sortBy('total_quantity')
            ->take(20);

        return view('rapports.produits_moins_vendus', compact('articles'));
    }

    public function margesEtBenefices()
    {
        $articles = Article::with('ligneFactures')->get();

        $chiffreAffaires = 0;
        $coutTotal = 0;
        $margeTotale = 0;

        foreach ($articles as $article) {
            $quantiteVendue = $article->ligneFactures->sum('quantite');
            $ventesArticle = $article->ligneFactures->sum('prix_total');
            $coutArticle = $article->prix * 0.7 * $quantiteVendue; // Assuming 70% cost
            $margeArticle = $ventesArticle - $coutArticle;

            $chiffreAffaires += $ventesArticle;
            $coutTotal += $coutArticle;
            $margeTotale += $margeArticle;

            $article->cout = $article->prix * 0.7;
            $article->marge = $article->prix * 0.3;
            $article->taux_marge = 30;
        }

        $tauxMarge = $chiffreAffaires > 0 ? ($margeTotale / $chiffreAffaires) * 100 : 0;

        $articles = $articles->sortByDesc(function ($article) {
            return $article->ligneFactures->sum('prix_total');
        });

        return view('rapports.marges_et_benefices', compact('articles', 'chiffreAffaires', 'coutTotal', 'margeTotale', 'tauxMarge'));
    }

    public function rapportFinDeJournee($caisseSessionId)
    {
        $session = CaisseSession::with('factures.ligneFactures.article', 'user')->findOrFail($caisseSessionId);

        if ($session->statut !== 'fermee') {
            return back()->with('error', 'Le rapport de fin de journée n\'est disponible que pour les sessions fermées');
        }

        return view('rapports.fin_de_journee', compact('session'));
    }

    public function ventesParCaissier()
    {
        $ventesParCaissier = Facture::with('user')
            ->where('statut', 'payee')
            ->get()
            ->groupBy('user_id')
            ->map(function ($factures) {
                $user = $factures->first()->user;
                return [
                    'user' => $user,
                    'nombre_ventes' => $factures->count(),
                    'montant_total' => $factures->sum('montant_net'),
                    'panier_moyen' => $factures->avg('montant_net'),
                ];
            })
            ->sortByDesc('montant_total');

        return view('rapports.ventes_par_caissier', compact('ventesParCaissier'));
    }

    public function ventesParHeure()
    {
        $factures = Facture::where('statut', 'payee')
            ->whereDate('created_at', today())
            ->get();

        $ventesParHeure = $factures->groupBy(function ($facture) {
            return $facture->created_at->format('H');
        })->map(function ($factures) {
            return [
                'nombre_ventes' => $factures->count(),
                'montant_total' => $factures->sum('montant_net'),
            ];
        });

        // Fill missing hours with 0
        for ($i = 0; $i < 24; $i++) {
            $heure = str_pad($i, 2, '0', STR_PAD_LEFT);
            if (!isset($ventesParHeure[$heure])) {
                $ventesParHeure[$heure] = [
                    'nombre_ventes' => 0,
                    'montant_total' => 0,
                ];
            }
        }

        ksort($ventesParHeure);

        return view('rapports.ventes_par_heure', compact('ventesParHeure'));
    }

    public function stockFaible()
    {
        $articles = Article::where('quantite_stock', '<=', 10)
            ->orderBy('quantite_stock', 'asc')
            ->get();

        return view('rapports.stock_faible', compact('articles'));
    }

    public function clientsFidelites()
    {
        $clients = Facture::where('statut', 'payee')
            ->whereNotNull('client_nom')
            ->select('client_nom', \DB::raw('COUNT(*) as nombre_factures'), \DB::raw('SUM(montant_total) as total_achats'), \DB::raw('MAX(created_at) as dernier_achat'))
            ->groupBy('client_nom')
            ->orderByDesc('total_achats')
            ->get()
            ->map(function ($client) {
                $client->nom = $client->client_nom;
                $client->total_achats = $client->total_achats;
                $client->nombre_factures = $client->nombre_factures;
                $client->dernier_achat = $client->dernier_achat;
                return $client;
            });

        return view('rapports.clients_fidelites', compact('clients'));
    }

    public function periode(Request $request)
    {
        $validated = $request->validate([
            'date_debut' => 'required|date',
            'date_fin' => 'required|date|after_or_equal:date_debut',
        ]);

        $dateDebut = $validated['date_debut'];
        $dateFin = $validated['date_fin'];

        $factures = Facture::whereBetween('created_at', [$dateDebut, $dateFin])
            ->where('statut', 'payee')
            ->with('ligneFactures.article', 'user', 'client')
            ->get();

        $totalVentes = $factures->sum('montant_total');
        $totalArticles = $factures->sum(function ($facture) {
            return $facture->ligneFactures->sum('quantite');
        });

        return view('rapports.periode', compact('factures', 'totalVentes', 'totalArticles', 'dateDebut', 'dateFin'));
    }
}
