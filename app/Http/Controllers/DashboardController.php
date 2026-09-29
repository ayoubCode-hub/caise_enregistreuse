<?php

namespace App\Http\Controllers;

use App\Models\Article;
use App\Models\Facture;
use App\Models\Client;
use App\Models\CaisseSession;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    public function index()
    {
        // Get today's statistics
        $today = now()->startOfDay();
        $ventesAujourdhui = Facture::whereDate('created_at', $today)
            ->where('statut', 'payee')
            ->sum('montant_net');

        $nombreVentesAujourdhui = Facture::whereDate('created_at', $today)
            ->where('statut', 'payee')
            ->count();

        // Get stock alerts
        $articlesStockFaible = Article::where('quantite_stock', '<=', \DB::raw('stock_minimum'))
            ->orWhere('quantite_stock', '<=', 5)
            ->count();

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
        $articlesStockBas = Article::where('quantite_stock', '<=', \DB::raw('stock_minimum'))
            ->orWhere('quantite_stock', '<=', 5)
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
