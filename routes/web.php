<?php

use App\Http\Controllers\ArticleController;
use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\FactureController;
use App\Http\Controllers\CaisseController;
use App\Http\Controllers\ClientController;
use App\Http\Controllers\FournisseurController;
use App\Http\Controllers\CaisseSessionController;
use App\Http\Controllers\CommandeController;
use App\Http\Controllers\RapportController;
use App\Http\Controllers\DashboardController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return redirect()->route('login');
});

Route::get('/login', [LoginController::class, 'showLoginForm'])->name('login');
Route::post('/login', [LoginController::class, 'login'])->name('login.submit');
Route::post('/logout', [LoginController::class, 'logout'])->name('logout');

Route::middleware('auth')->group(function () {
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

    // Routes pour la caisse enregistreuse
    Route::prefix('caisse')->name('caisse.')->group(function () {
        Route::get('/', [CaisseController::class, 'index'])->name('index');
        Route::get('/search', [CaisseController::class, 'search'])->name('search');
        Route::post('/process', [CaisseController::class, 'processSale'])->name('process');
        Route::get('/article/{id}', [CaisseController::class, 'getArticle'])->name('article');
        Route::get('/held-carts', [CaisseController::class, 'getHeldCarts'])->name('held-carts');
        Route::post('/resume-cart/{facture}', [CaisseController::class, 'resumeCart'])->name('resume-cart');
        Route::post('/cancel-invoice/{facture}', [CaisseController::class, 'cancelInvoice'])->name('cancel-invoice');
        Route::post('/return-item/{facture}/{ligneFacture}', [CaisseController::class, 'returnItem'])->name('return-item');
        Route::get('/current-session', [CaisseController::class, 'getCurrentSession'])->name('current-session');
        Route::get('/ticket/{facture}', [CaisseController::class, 'ticket'])->name('ticket');
        Route::get('/rapport-z/{session}', [CaisseController::class, 'rapportZ'])->name('rapport-z');
    });

    // Routes pour les articles
    Route::resource('articles', ArticleController::class);

    // Routes pour les factures
    Route::resource('factures', FactureController::class);
    Route::post('factures/{id}/mark-as-paid', [FactureController::class, 'markAsPaid'])->name('factures.mark-as-paid');

    // Routes pour les clients
    Route::resource('clients', ClientController::class);
    Route::post('clients/{client}/ajouter-points', [ClientController::class, 'ajouterPoints'])->name('clients.ajouter-points');
    Route::post('clients/{client}/deduire-points', [ClientController::class, 'deduirePoints'])->name('clients.deduire-points');
    Route::post('clients/{client}/ajouter-credit', [ClientController::class, 'ajouterCredit'])->name('clients.ajouter-credit');
    Route::get('clients/search', [ClientController::class, 'search'])->name('clients.search');

    // Routes pour les fournisseurs
    Route::resource('fournisseurs', FournisseurController::class);
    Route::get('fournisseurs/search', [FournisseurController::class, 'search'])->name('fournisseurs.search');

    // Routes pour les sessions de caisse
    Route::resource('caisse-sessions', CaisseSessionController::class);
    Route::match(['get', 'post'], 'caisse-sessions/{session}/fermer', [CaisseSessionController::class, 'fermer'])->name('caisse-sessions.fermer');
    Route::get('caisse-sessions/{session}/rapport', [CaisseSessionController::class, 'rapport'])->name('caisse-sessions.rapport');
    Route::get('caisse-sessions/current', [CaisseSessionController::class, 'getCurrentSession'])->name('caisse-sessions.current');
    Route::post('caisse-sessions/{session}/mouvement', [CaisseSessionController::class, 'ajouterMouvement'])->name('caisse-sessions.mouvement');

    // Routes pour les commandes
    Route::resource('commandes', CommandeController::class);
    Route::post('commandes/{commande}/confirmer', [CommandeController::class, 'confirmer'])->name('commandes.confirmer');
    Route::post('commandes/{commande}/recevoir', [CommandeController::class, 'recevoir'])->name('commandes.recevoir');
    Route::post('commandes/{commande}/annuler', [CommandeController::class, 'annuler'])->name('commandes.annuler');

    // Routes pour les rapports
    Route::prefix('rapports')->name('rapports.')->group(function () {
        Route::get('/', [RapportController::class, 'index'])->name('index');
        Route::get('/vente-journaliere', [RapportController::class, 'venteJournaliere'])->name('vente-journaliere');
        Route::get('/vente-hebdomadaire', [RapportController::class, 'venteHebdomadaire'])->name('vente-hebdomadaire');
        Route::get('/vente-mensuelle', [RapportController::class, 'venteMensuelle'])->name('vente-mensuelle');
        Route::get('/produits-populaires', [RapportController::class, 'produitsPopulaires'])->name('produits-populaires');
        Route::get('/produits-moins-vendus', [RapportController::class, 'produitsMoinsVendus'])->name('produits-moins-vendus');
        Route::get('/marges-et-benefices', [RapportController::class, 'margesEtBenefices'])->name('marges-et-benefices');
        Route::get('/fin-de-journee/{caisseSessionId}', [RapportController::class, 'rapportFinDeJournee'])->name('fin-de-journee');
        Route::get('/ventes-par-caissier', [RapportController::class, 'ventesParCaissier'])->name('ventes-par-caissier');
        Route::get('/ventes-par-heure', [RapportController::class, 'ventesParHeure'])->name('ventes-par-heure');
        Route::get('/stock-faible', [RapportController::class, 'stockFaible'])->name('stock-faible');
        Route::get('/clients-fidelites', [RapportController::class, 'clientsFidelites'])->name('clients-fidelites');
        Route::post('/periode', [RapportController::class, 'periode'])->name('periode');
    });
});
