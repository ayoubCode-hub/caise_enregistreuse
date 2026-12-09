<!DOCTYPE html>
<html lang="{{ app()->getLocale() }}" dir="{{ app()->getLocale() === 'ar' ? 'rtl' : 'ltr' }}">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ __('Choix de l\'espace') }} - Caisse Pro</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-gray-50 text-gray-800 min-h-screen flex flex-col justify-between py-8 px-4 sm:px-6">
    <!-- Top Navigation Bar -->
    <header class="max-w-4xl w-full mx-auto flex items-center justify-between mb-8">
        <a href="{{ route('welcome') }}" class="inline-flex items-center space-x-2 rtl:space-x-reverse text-gray-600 hover:text-emerald-700 text-sm font-semibold transition-colors">
            <svg class="w-4 h-4 rtl:rotate-180" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"/>
            </svg>
            <span>{{ __('Retour à la présentation') }}</span>
        </a>

        <div class="flex items-center space-x-3 rtl:space-x-reverse">
            <!-- Language switcher -->
            <form method="POST" action="{{ route('locale.update') }}" class="inline-block">
                @csrf
                <label for="portal-locale" class="sr-only">{{ __('Language') }}</label>
                <select id="portal-locale" name="locale" onchange="this.form.submit()" class="text-xs font-medium rounded-lg border border-gray-300 bg-white px-2.5 py-1.5 text-gray-700 focus:outline-none focus:ring-2 focus:ring-emerald-500 shadow-sm">
                    <option value="fr" @selected(app()->getLocale() === 'fr')>{{ __('Français') }}</option>
                    <option value="ar" @selected(app()->getLocale() === 'ar')>العربية</option>
                    <option value="en" @selected(app()->getLocale() === 'en')>{{ __('English') }}</option>
                </select>
            </form>
        </div>
    </header>

    <!-- Main Container -->
    <main class="max-w-4xl w-full mx-auto">
        <!-- Header -->
        <div class="text-center mb-10">
            <div class="w-12 h-12 mx-auto rounded-xl bg-white border border-gray-200 shadow-sm flex items-center justify-center text-emerald-700 mb-3">
                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z"></path>
                </svg>
            </div>
            <h1 class="text-2xl sm:text-3xl font-extrabold text-gray-900 tracking-tight">
                {{ __('Portail d\'authentification') }}
            </h1>
            <p class="text-sm sm:text-base text-gray-600 max-w-lg mx-auto mt-2">
                {{ __('Sélectionnez votre profil d\'activité pour ouvrir l\'espace de connexion adapté à vos privilèges.') }}
            </p>
        </div>

        <!-- Role Choices Grid -->
        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
            <!-- Space 1: Superviseur / Admin Système -->
            <a href="{{ route('supervisor.login') }}" class="group bg-white rounded-xl border border-gray-200 hover:border-blue-600 shadow-sm hover:shadow-md transition-all p-6 sm:p-8 flex flex-col justify-between">
                <div>
                    <div class="flex items-center justify-between mb-5">
                        <div class="w-12 h-12 rounded-xl bg-blue-50 text-blue-700 flex items-center justify-center group-hover:bg-blue-700 group-hover:text-white transition-colors">
                            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4"></path>
                            </svg>
                        </div>
                        <span class="text-xs font-semibold px-2.5 py-1 rounded-full bg-blue-100 text-blue-800">
                            {{ __('Supervision Globale') }}
                        </span>
                    </div>

                    <h2 class="text-xl font-bold text-gray-900 mb-2 group-hover:text-blue-700 transition-colors">
                        {{ __('Espace Superviseur & Système') }}
                    </h2>

                    <p class="text-sm text-gray-600 mb-6 leading-relaxed">
                        {{ __('Pour l\'administration globale de la plateforme, gestion des organisations, suivi des abonnements et supervision technique.') }}
                    </p>

                    <div class="flex flex-wrap gap-2 mb-6">
                        <span class="inline-flex items-center px-2 py-0.5 rounded text-xs font-medium bg-gray-100 text-gray-700">
                            {{ __('Super Admin') }}
                        </span>
                        <span class="inline-flex items-center px-2 py-0.5 rounded text-xs font-medium bg-gray-100 text-gray-700">
                            {{ __('Superviseur') }}
                        </span>
                        <span class="inline-flex items-center px-2 py-0.5 rounded text-xs font-medium bg-gray-100 text-gray-700">
                            {{ __('Admin Système') }}
                        </span>
                    </div>
                </div>

                <div class="pt-4 border-t border-gray-100 flex items-center justify-between text-sm font-bold text-blue-700">
                    <span>{{ __('Accéder à l\'espace Superviseur') }}</span>
                    <svg class="w-4 h-4 rtl:rotate-180 transform group-hover:translate-x-1 rtl:group-hover:-translate-x-1 transition-transform" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14 5l7 7m0 0l-7 7m7-7H3"/>
                    </svg>
                </div>
            </a>

            <!-- Space 2: Caisse & Équipe Magasin -->
            <a href="{{ route('login', ['espace' => 'caisse']) }}" class="group bg-white rounded-xl border border-gray-200 hover:border-emerald-600 shadow-sm hover:shadow-md transition-all p-6 sm:p-8 flex flex-col justify-between">
                <div>
                    <div class="flex items-center justify-between mb-5">
                        <div class="w-12 h-12 rounded-xl bg-emerald-50 text-emerald-700 flex items-center justify-center group-hover:bg-emerald-700 group-hover:text-white transition-colors">
                            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 3h2l.4 2M7 13h10l4-8H5.4M7 13L5.4 5M7 13l-2.293 2.293c-.63.63-.184 1.707.707 1.707H17m0 0a2 2 0 100 4 2 2 0 000-4zm-8 2a2 2 0 11-4 0 2 2 0 014 0z"></path>
                            </svg>
                        </div>
                        <span class="text-xs font-semibold px-2.5 py-1 rounded-full bg-emerald-100 text-emerald-800">
                            {{ __('Point de Vente') }}
                        </span>
                    </div>

                    <h2 class="text-xl font-bold text-gray-900 mb-2 group-hover:text-emerald-700 transition-colors">
                        {{ __('Espace Caisse & Magasin') }}
                    </h2>

                    <p class="text-sm text-gray-600 mb-6 leading-relaxed">
                        {{ __('Pour l\'équipe en magasin. Encaissement des ventes, gestion des stocks, des articles, des clients et clôture journalière.') }}
                    </p>

                    <div class="flex flex-wrap gap-2 mb-6">
                        <span class="inline-flex items-center px-2 py-0.5 rounded text-xs font-medium bg-gray-100 text-gray-700">
                            {{ __('Caissier') }}
                        </span>
                        <span class="inline-flex items-center px-2 py-0.5 rounded text-xs font-medium bg-gray-100 text-gray-700">
                            {{ __('Gérant') }}
                        </span>
                        <span class="inline-flex items-center px-2 py-0.5 rounded text-xs font-medium bg-gray-100 text-gray-700">
                            {{ __('Admin Magasin') }}
                        </span>
                    </div>
                </div>

                <div class="pt-4 border-t border-gray-100 flex items-center justify-between text-sm font-bold text-emerald-700">
                    <span>{{ __('Accéder à la Caisse') }}</span>
                    <svg class="w-4 h-4 rtl:rotate-180 transform group-hover:translate-x-1 rtl:group-hover:-translate-x-1 transition-transform" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14 5l7 7m0 0l-7 7m7-7H3"/>
                    </svg>
                </div>
            </a>
        </div>

        <div class="mt-8 rounded-xl border border-emerald-200 bg-emerald-50 px-6 py-5 text-center">
            <p class="text-sm text-emerald-900">
                {{ __('Nouveau commerce ?') }}
                <a href="{{ route('register') }}" class="font-bold text-emerald-800 underline hover:text-emerald-950">
                    {{ __('Créez votre organisation et commencez votre essai gratuit de 14 jours.') }}
                </a>
            </p>
        </div>
    </main>

    <!-- Footer -->
    <footer class="text-center text-xs text-gray-500 mt-10">
        <p>Caisse Pro &copy; {{ date('Y') }} - Contrôle des accès selon les privilèges</p>
    </footer>
</body>
</html>
