<!DOCTYPE html>
<html lang="{{ app()->getLocale() }}" dir="{{ app()->getLocale() === 'ar' ? 'rtl' : 'ltr' }}" class="scroll-smooth">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ __('Caisse Pro - Solution de Caisse Enregistreuse & Gestion de Commerce') }}</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-gray-50 text-gray-800 antialiased min-h-screen flex flex-col justify-between">
    <!-- Header Navigation -->
    <header class="bg-white border-b border-gray-200 sticky top-0 z-30 shadow-sm">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 h-16 flex items-center justify-between">
            <!-- Brand Logo matching app layout -->
            <a href="{{ route('welcome') }}" class="flex items-center space-x-3 rtl:space-x-reverse">
                <div class="w-10 h-10 bg-gradient-to-br from-emerald-700 to-emerald-900 rounded-lg flex items-center justify-center text-white shadow-sm">
                    <svg class="w-6 h-6 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 3h2l.4 2M7 13h10l4-8H5.4M7 13L5.4 5M7 13l-2.293 2.293c-.63.63-.184 1.707.707 1.707H17m0 0a2 2 0 100 4 2 2 0 000-4zm-8 2a2 2 0 11-4 0 2 2 0 014 0z"></path>
                    </svg>
                </div>
                <div>
                    <span class="text-xl font-bold text-gray-900 tracking-tight">CaissePro</span>
                    <span class="hidden sm:inline-block ml-2 rtl:mr-2 text-xs font-semibold uppercase tracking-wider bg-emerald-100 text-emerald-800 px-2 py-0.5 rounded-full">SaaS POS</span>
                </div>
            </a>

            <!-- Action buttons & Language -->
            <div class="flex items-center space-x-3 rtl:space-x-reverse">
                <!-- Language selector -->
                <form method="POST" action="{{ route('locale.update') }}" class="inline-block">
                    @csrf
                    <label for="landing-locale" class="sr-only">{{ __('Language') }}</label>
                    <select id="landing-locale" name="locale" onchange="this.form.submit()" class="text-xs font-medium rounded-lg border border-gray-300 bg-white px-3 py-2 text-gray-700 focus:outline-none focus:ring-2 focus:ring-emerald-500 shadow-sm">
                        <option value="fr" @selected(app()->getLocale() === 'fr')>{{ __('Français') }}</option>
                        <option value="ar" @selected(app()->getLocale() === 'ar')>العربية</option>
                        <option value="en" @selected(app()->getLocale() === 'en')>{{ __('English') }}</option>
                    </select>
                </form>

                <a href="{{ route('register') }}" class="hidden sm:inline-flex items-center space-x-1.5 px-3.5 py-2 rounded-lg text-xs font-bold text-emerald-700 hover:bg-emerald-50 border border-emerald-300 transition-colors">
                    <span>{{ __('Créer un compte') }}</span>
                </a>

                <a href="{{ route('auth.portal') }}" class="inline-flex items-center space-x-2 rtl:space-x-reverse px-4 py-2 rounded-lg text-sm font-semibold text-white bg-emerald-700 hover:bg-emerald-800 shadow-sm transition-colors">
                    <span>{{ __('Espace Connexion') }}</span>
                    <svg class="w-4 h-4 rtl:rotate-180" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14 5l7 7m0 0l-7 7m7-7H3"/>
                    </svg>
                </a>
            </div>
        </div>
    </header>

    <main class="flex-grow">
        <!-- Hero Section matching system slate-emerald aesthetic -->
        <section class="landing-hero bg-gradient-to-b from-slate-950 via-slate-900 to-emerald-950 text-white py-16 lg:py-24 relative overflow-hidden">
            <div class="landing-hero__glow landing-hero__glow--one" aria-hidden="true"></div>
            <div class="landing-hero__glow landing-hero__glow--two" aria-hidden="true"></div>
            <div class="landing-hero__grid" aria-hidden="true"></div>

            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 text-center relative z-10">
                <div class="inline-flex items-center space-x-2 rtl:space-x-reverse px-3 py-1 rounded-full bg-emerald-900/60 border border-emerald-500/30 text-emerald-200 text-xs sm:text-sm font-medium mb-6">
                    <span class="flex h-2 w-2 rounded-full bg-emerald-400"></span>
                    <span>{{ __('Solution complète de point de vente et gestion de commerce') }}</span>
                </div>

                <h1 class="text-3xl sm:text-5xl lg:text-6xl font-extrabold tracking-tight max-w-4xl mx-auto leading-tight mb-6">
                    {{ __('La caisse enregistreuse moderne qui propulse votre activité') }}
                </h1>

                <p class="text-base sm:text-xl text-slate-300 max-w-2xl mx-auto mb-10 leading-relaxed">
                    {{ __('Une application robuste conçue pour les commerces indépendants, les magasins et les réseaux de franchises. Encaissement rapide, inventaire en temps réel et séparation stricte des rôles.') }}
                </p>

                <div class="flex flex-col sm:flex-row items-center justify-center gap-4">
                    <a href="{{ route('register') }}" class="w-full sm:w-auto inline-flex items-center justify-center space-x-2 rtl:space-x-reverse px-6 py-3.5 rounded-lg text-base font-bold text-white bg-emerald-600 hover:bg-emerald-500 shadow-md transition-colors">
                        <span>{{ __('Créer mon organisation (Essai 14j)') }}</span>
                        <svg class="w-5 h-5 rtl:rotate-180" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 7l5 5m0 0l-5 5m5-5H6"/>
                        </svg>
                    </a>
                    <a href="{{ route('auth.portal') }}" class="w-full sm:w-auto inline-flex items-center justify-center px-6 py-3.5 rounded-lg text-base font-semibold text-slate-200 bg-white/10 hover:bg-white/20 border border-white/20 transition-colors">
                        {{ __('Accéder à la plateforme') }}
                    </a>
                </div>
                </div>

                <!-- Fast metric highlights -->
                <div class="landing-hero__metrics grid grid-cols-2 md:grid-cols-4 gap-4 mt-16 max-w-4xl mx-auto text-left rtl:text-right">
                    <div class="landing-hero__metric-card bg-white/10 backdrop-blur-sm p-4 rounded-xl border border-white/10">
                        <div class="text-2xl font-bold text-emerald-400">100%</div>
                        <div class="text-xs text-slate-300">{{ __('Conforme normes de caisse') }}</div>
                    </div>
                    <div class="landing-hero__metric-card bg-white/10 backdrop-blur-sm p-4 rounded-xl border border-white/10">
                        <div class="text-2xl font-bold text-emerald-400">{{ __('Multi-rôles') }}</div>
                        <div class="text-xs text-slate-300">{{ __('Caissier, Gérant & Admin') }}</div>
                    </div>
                    <div class="landing-hero__metric-card bg-white/10 backdrop-blur-sm p-4 rounded-xl border border-white/10">
                        <div class="text-2xl font-bold text-emerald-400">{{ __('Temps réel') }}</div>
                        <div class="text-xs text-slate-300">{{ __('Alertes de stocks faibles') }}</div>
                    </div>
                    <div class="landing-hero__metric-card bg-white/10 backdrop-blur-sm p-4 rounded-xl border border-white/10">
                        <div class="text-2xl font-bold text-emerald-400">{{ __('Rapport Z') }}</div>
                        <div class="text-xs text-slate-300">{{ __('Clôture journalière automatisée') }}</div>
                    </div>
                </div>
            </div>
        </section>

        <!-- System Modules Section -->
        <section id="modules" class="py-16 max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="text-center max-w-3xl mx-auto mb-12">
                <p class="text-xs font-bold uppercase tracking-wider text-emerald-700 mb-2">{{ __('Modules intégrés') }}</p>
                <h2 class="text-2xl sm:text-3xl font-bold text-gray-900">{{ __('Tout ce dont votre point de vente a besoin') }}</h2>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
                <!-- Module 1: Cash Register -->
                <div class="bg-white rounded-xl shadow-sm border border-gray-200 p-6 hover:shadow-md transition-shadow">
                    <div class="w-12 h-12 bg-emerald-100 rounded-xl flex items-center justify-center text-emerald-700 mb-4">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 7h6m0 10v-3m-3 3h.01M9 17h.01M9 14h.01M12 14h.01M15 11h.01M12 11h.01M9 11h.01M7 21h10a2 2 0 002-2V5a2 2 0 00-2-2H7a2 2 0 00-2 2v14a2 2 0 002 2z"></path>
                        </svg>
                    </div>
                    <h3 class="text-lg font-bold text-gray-900 mb-2">{{ __('Poste de Caisse & Tickets') }}</h3>
                    <p class="text-sm text-gray-600 leading-relaxed">
                        {{ __('Saisie au code-barres ou tactile, mise en attente de paniers, paiements multiples (espèces, carte bancaire, crédit) et impression instantanée de tickets.') }}
                    </p>
                </div>

                <!-- Module 2: Products & Stocks -->
                <div class="bg-white rounded-xl shadow-sm border border-gray-200 p-6 hover:shadow-md transition-shadow">
                    <div class="w-12 h-12 bg-blue-100 rounded-xl flex items-center justify-center text-blue-700 mb-4">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4"></path>
                        </svg>
                    </div>
                    <h3 class="text-lg font-bold text-gray-900 mb-2">{{ __('Articles & Suivi des Stocks') }}</h3>
                    <p class="text-sm text-gray-600 leading-relaxed">
                        {{ __('Catalogue produit avec prix d\'achat, prix de vente, TVA, seuil d\'alerte de stock critique et catégorisation dynamique.') }}
                    </p>
                </div>

                <!-- Module 3: Customers & Loyalty -->
                <div class="bg-white rounded-xl shadow-sm border border-gray-200 p-6 hover:shadow-md transition-shadow">
                    <div class="w-12 h-12 bg-purple-100 rounded-xl flex items-center justify-center text-purple-700 mb-4">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z"></path>
                        </svg>
                    </div>
                    <h3 class="text-lg font-bold text-gray-900 mb-2">{{ __('Clients & Programme de Fidélité') }}</h3>
                    <p class="text-sm text-gray-600 leading-relaxed">
                        {{ __('Fichier client centralisé, attribution de points de fidélité lors des ventes et suivi rigoureux des soldes de crédits accordés aux clients.') }}
                    </p>
                </div>

                <!-- Module 4: Suppliers & Orders -->
                <div class="bg-white rounded-xl shadow-sm border border-gray-200 p-6 hover:shadow-md transition-shadow">
                    <div class="w-12 h-12 bg-amber-100 rounded-xl flex items-center justify-center text-amber-700 mb-4">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4"></path>
                        </svg>
                    </div>
                    <h3 class="text-lg font-bold text-gray-900 mb-2">{{ __('Fournisseurs & Réassort') }}</h3>
                    <p class="text-sm text-gray-600 leading-relaxed">
                        {{ __('Gestion des coordonnées fournisseurs, commandes d\'approvisionnement avec statuts (en attente, reçue, annulée) et mise à jour automatique des stocks.') }}
                    </p>
                </div>

                <!-- Module 5: Financial Reports -->
                <div class="bg-white rounded-xl shadow-sm border border-gray-200 p-6 hover:shadow-md transition-shadow">
                    <div class="w-12 h-12 bg-green-100 rounded-xl flex items-center justify-center text-green-700 mb-4">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z"></path>
                        </svg>
                    </div>
                    <h3 class="text-lg font-bold text-gray-900 mb-2">{{ __('Rapports & Marges Brutes') }}</h3>
                    <p class="text-sm text-gray-600 leading-relaxed">
                        {{ __('Ventes journalières, hebdomadaires et mensuelles, palmarès des produits populaires, calcul précis des marges et des bénéfices réels.') }}
                    </p>
                </div>

                <!-- Module 6: Administration & Security -->
                <div class="bg-white rounded-xl shadow-sm border border-gray-200 p-6 hover:shadow-md transition-shadow">
                    <div class="w-12 h-12 bg-slate-100 rounded-xl flex items-center justify-center text-slate-800 mb-4">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z"></path>
                        </svg>
                    </div>
                    <h3 class="text-lg font-bold text-gray-900 mb-2">{{ __('Contrôle des Accès & Audit') }}</h3>
                    <p class="text-sm text-gray-600 leading-relaxed">
                        {{ __('Chaque profil n\'accède qu\'aux fonctions autorisées. Traçabilité des actions sensibles (annulations de tickets, remises exceptionnelles, clôtures).') }}
                    </p>
                </div>
            </div>
        </section>

        <!-- Call to Action Banner -->
        <section class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 mb-16">
            <div class="bg-gradient-to-r from-slate-900 to-emerald-950 rounded-2xl p-8 sm:p-12 text-white flex flex-col md:flex-row items-center justify-between gap-6">
                <div>
                    <h3 class="text-2xl sm:text-3xl font-bold mb-2">{{ __('Prêt à utiliser le système ?') }}</h3>
                    <p class="text-slate-300 text-sm sm:text-base max-w-xl">
                        {{ __('Sélectionnez votre espace d\'activité pour vous authentifier avec vos identifiants dédiés.') }}
                    </p>
                </div>
                <div class="flex items-center space-x-3 rtl:space-x-reverse flex-shrink-0">
                    <a href="{{ route('register') }}" class="inline-flex items-center space-x-2 rtl:space-x-reverse px-5 py-3 rounded-lg text-sm font-bold text-white bg-emerald-600 hover:bg-emerald-500 transition-colors shadow-sm">
                        <span>{{ __('Créer un compte (14j gratuits)') }}</span>
                    </a>
                    <a href="{{ route('auth.portal') }}" class="inline-flex items-center space-x-2 rtl:space-x-reverse px-5 py-3 rounded-lg text-sm font-bold text-gray-900 bg-white hover:bg-emerald-50 transition-colors shadow-sm">
                        <span>{{ __('Connexion') }}</span>
                        <svg class="w-4 h-4 rtl:rotate-180 text-emerald-800" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14 5l7 7m0 0l-7 7m7-7H3"/>
                        </svg>
                    </a>
                </div>
            </div>
        </section>
    </main>

    <!-- Footer -->
    <footer class="bg-white border-t border-gray-200 py-6 text-sm text-gray-500">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 flex flex-col sm:flex-row items-center justify-between gap-4">
            <div class="flex items-center space-x-2 rtl:space-x-reverse">
                <span class="font-bold text-gray-900">Caisse Pro</span>
                <span>&copy; {{ date('Y') }} Tous droits réservés.</span>
            </div>
            <div class="flex items-center space-x-6 rtl:space-x-reverse text-xs sm:text-sm">
                <a href="{{ route('auth.portal') }}" class="hover:text-emerald-700 transition-colors">{{ __('Portail d\'authentification') }}</a>
                <a href="#modules" class="hover:text-emerald-700 transition-colors">{{ __('Modules') }}</a>
            </div>
        </div>
    </footer>
</body>
</html>
