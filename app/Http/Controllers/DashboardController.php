<?php

namespace App\Http\Controllers;

use App\Models\Article;
use App\Models\CaisseSession;
use App\Models\Client;
use App\Models\Facture;
use App\Models\LigneFacture;

class DashboardController extends Controller
{
    public function index()
    {
        if (auth()->user()?->isPlatformAdministrator()) {
            return redirect()->route('admin.dashboard');
        }

        // Get today's statistics
        $today = now()->startOfDay();
        $ventesAujourdhui = Facture::whereDate('created_at', $today)
            ->where('statut', 'payee')
            ->sum('montant_net')
            - LigneFacture::whereDate('retourne_at', $today)->sum('montant_rembourse');

        $nombreVentesAujourdhui = Facture::whereDate('created_at', $today)
            ->where('statut', 'payee')
            ->count();

        // Get stock alerts
        $articlesStockFaible = Article::stockFaible()->count();

        // Get client count
        $nombreClients = Client::count();

        // Get current cash session
        $currentSession = CaisseSession::where('user_id', auth()->id())
            ->where('statut', 'ouverte')
            ->latest()
            ->first();

        // Get recent invoices
        $facturesRecentes = Facture::with('client')
            ->where('statut', 'payee')
            ->latest()
            ->take(5)
            ->get();

        // Get low stock articles
        $articlesStockBas = Article::stockFaible()
            ->where('quantite_stock', '<=', \DB::raw('stock_minimum'))
            ->take(5)
            ->get();

        return view('dashboard', compact(
            'ventesAujourdhui',
            'nombreVentesAujourdhui',
            'articlesStockFaible',
            'nombreClients',
            'currentSession',
            'facturesRecentes',
            'articlesStockBas'
        ));
    }
}
