<?php

use App\Http\Controllers\AdminDashboardController;
use App\Http\Controllers\ArticleController;
use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\Auth\PasswordChangeController;
use App\Http\Controllers\Auth\RegisterController;
use App\Http\Controllers\CaisseController;
use App\Http\Controllers\CaisseSessionController;
use App\Http\Controllers\CategoryController;
use App\Http\Controllers\ClientController;
use App\Http\Controllers\CommandeController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\FactureController;
use App\Http\Controllers\FournisseurController;
use App\Http\Controllers\InventaireController;
use App\Http\Controllers\OrganizationController;
use App\Http\Controllers\RapportController;
use App\Http\Controllers\SubscriptionController;
use App\Http\Controllers\StockMovementController;
use App\Http\Controllers\SystemAccountController;
use App\Http\Controllers\UserController;
use App\Http\Middleware\EnsureAccountIsActive;
use App\Http\Middleware\EnsureAdministrator;
use App\Http\Middleware\EnsureManagerOrAdministrator;
use App\Http\Middleware\EnsureNotSuperAdmin;
use App\Http\Middleware\EnsurePasswordIsChanged;
use App\Http\Middleware\IsSuperAdmin;
use App\Http\Middleware\SetTenantDatabase;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

Route::view('/', 'presentation')->name('welcome');
Route::view('/choix-espace', 'auth.choix-espace')->name('auth.portal');

Route::post('/language', function (Request $request) {
    $validated = $request->validate([
        'locale' => ['required', 'in:fr,ar,en'],
    ]);

    $request->session()->put('locale', $validated['locale']);

    return back();
})->name('locale.update');

Route::get('/login', [LoginController::class, 'showLoginForm'])->name('login');
Route::post('/login', [LoginController::class, 'login'])->middleware('throttle:5,1')->name('login.submit');
Route::get('/supervision/connexion', [LoginController::class, 'showSupervisorLoginForm'])->name('supervisor.login');
Route::post('/supervision/connexion', [LoginController::class, 'loginAsSupervisor'])->middleware('throttle:5,1')->name('supervisor.login.submit');

Route::get('/inscription', [RegisterController::class, 'showRegistrationForm'])->name('register');
Route::post('/inscription', [RegisterController::class, 'register'])->middleware('throttle:6,1')->name('register.submit');

Route::middleware(['auth', EnsureAccountIsActive::class])->group(function () {
    Route::get('/password/change', [PasswordChangeController::class, 'show'])->name('password.change');
    Route::put('/password/change', [PasswordChangeController::class, 'update'])->name('password.change.update');
    Route::post('/logout', [LoginController::class, 'logout'])->name('logout');
});

Route::middleware(['auth', EnsureAccountIsActive::class, EnsurePasswordIsChanged::class])->group(function () {
    Route::get('/dashboard', [DashboardController::class, 'index'])
        ->middleware(SetTenantDatabase::class)
        ->name('dashboard');

    // Dashboard Super-Admin
    Route::get('/admin/dashboard', [AdminDashboardController::class, 'index'])
        ->name('admin.dashboard')
        ->middleware(IsSuperAdmin::class);

    // Routes Super-Admin pour la gestion globale du système
    Route::prefix('admin')->name('admin.')->middleware(IsSuperAdmin::class)->group(function () {
        Route::get('/organizations', [OrganizationController::class, 'index'])->name('organizations.index');
        Route::get('/organizations/create', [OrganizationController::class, 'create'])->name('organizations.create');
        Route::post('/organizations', [OrganizationController::class, 'store'])->name('organizations.store');
        Route::get('/organizations/{organization}', [OrganizationController::class, 'show'])->name('organizations.show');
        Route::get('/organizations/{organization}/edit', [OrganizationController::class, 'edit'])->name('organizations.edit');
        Route::put('/organizations/{organization}', [OrganizationController::class, 'update'])->name('organizations.update');
        Route::delete('/organizations/{organization}', [OrganizationController::class, 'destroy'])->name('organizations.destroy');
        Route::post('/organizations/{organization}/suspend', [OrganizationController::class, 'suspend'])->name('organizations.suspend');
        Route::post('/organizations/{organization}/activate', [OrganizationController::class, 'activate'])->name('organizations.activate');
        Route::post('/organizations/{organization}/approve', [OrganizationController::class, 'approve'])->name('organizations.approve');
        Route::post('/organizations/{organization}/reject', [OrganizationController::class, 'reject'])->name('organizations.reject');
        Route::post('/organizations/{organization}/renew', [SubscriptionController::class, 'adminRenew'])->name('organizations.renew');

        Route::get('/transactions', [SubscriptionController::class, 'adminTransactions'])->name('transactions.index');
        Route::post('/transactions/{payment}/confirm-cash-plus', [SubscriptionController::class, 'confirmCashPlusPayment'])->name('transactions.confirm-cash-plus');
        Route::get('/comptes-systeme', [SystemAccountController::class, 'index'])->name('accounts.index');
        Route::resource('utilisateurs', UserController::class)->except('show');
    });

    Route::middleware([EnsureNotSuperAdmin::class, SetTenantDatabase::class])->group(function () {
        Route::middleware(EnsureAdministrator::class)->group(function () {
            Route::resource('utilisateurs', UserController::class)->except('show');
            Route::get('/mon-abonnement', [SubscriptionController::class, 'index'])->name('subscription.index');
            Route::post('/mon-abonnement/payer', [SubscriptionController::class, 'pay'])->name('subscription.pay');
            Route::get('/mon-abonnement/paiement/{payment}/reference', [SubscriptionController::class, 'printReference'])->name('subscription.payment-reference');
        });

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

        Route::get('caisse-sessions/current', [CaisseSessionController::class, 'getCurrentSession'])->name('caisse-sessions.current');
        Route::resource('caisse-sessions', CaisseSessionController::class)
            ->only(['index', 'create', 'store', 'show'])
            ->parameters(['caisse-sessions' => 'session']);
        Route::post('caisse-sessions/{session}/fermer', [CaisseSessionController::class, 'fermer'])->name('caisse-sessions.fermer');
        Route::post('caisse-sessions/{session}/mouvement', [CaisseSessionController::class, 'ajouterMouvement'])->name('caisse-sessions.mouvement');
        Route::get('caisse-sessions/{session}/rapport', [CaisseSessionController::class, 'rapport'])->name('caisse-sessions.rapport');
        Route::get('articles/search', [ArticleController::class, 'search'])->name('articles.search');
        Route::get('clients/search', [ClientController::class, 'search'])->name('clients.search');
        Route::get('rapports/stock-faible', [RapportController::class, 'stockFaible'])->name('rapports.stock-faible');
        Route::get('stock-mouvements', [StockMovementController::class, 'index'])->name('stock-mouvements.index');

        Route::resource('factures', FactureController::class)->only(['index', 'show']);
        Route::get('factures/{id}/pdf', [FactureController::class, 'pdf'])->name('factures.pdf');
        Route::post('factures/{id}/mark-as-paid', [FactureController::class, 'markAsPaid'])->name('factures.mark-as-paid');

        Route::middleware(EnsureManagerOrAdministrator::class)->group(function () {
            Route::post('categories', [CategoryController::class, 'store'])->name('categories.store');
            Route::resource('articles', ArticleController::class);

            Route::resource('factures', FactureController::class)->only(['create', 'store', 'edit', 'update', 'destroy']);
            Route::resource('clients', ClientController::class);
            Route::post('clients/{client}/ajouter-points', [ClientController::class, 'ajouterPoints'])->name('clients.ajouter-points');
            Route::post('clients/{client}/deduire-points', [ClientController::class, 'deduirePoints'])->name('clients.deduire-points');
            Route::post('clients/{client}/ajouter-credit', [ClientController::class, 'ajouterCredit'])->name('clients.ajouter-credit');

            Route::get('fournisseurs/search', [FournisseurController::class, 'search'])->name('fournisseurs.search');
            Route::resource('fournisseurs', FournisseurController::class);

            Route::resource('commandes', CommandeController::class);
            Route::post('commandes/{commande}/confirmer', [CommandeController::class, 'confirmer'])->name('commandes.confirmer');
            Route::post('commandes/{commande}/recevoir', [CommandeController::class, 'recevoir'])->name('commandes.recevoir');
            Route::post('commandes/{commande}/annuler', [CommandeController::class, 'annuler'])->name('commandes.annuler');

            Route::resource('inventaires', InventaireController::class)->only(['index', 'store', 'show']);
            Route::post('inventaires/{inventaire}/saisir', [InventaireController::class, 'saisir'])->name('inventaires.saisir');
            Route::post('inventaires/{inventaire}/valider', [InventaireController::class, 'valider'])->name('inventaires.valider');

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
                Route::get('/clients-fidelites', [RapportController::class, 'clientsFidelites'])->name('clients-fidelites');
                Route::match(['get', 'post'], '/periode', [RapportController::class, 'periode'])->name('periode');
            });
        });
    });
});
