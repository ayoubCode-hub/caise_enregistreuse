<!DOCTYPE html>
<html lang="{{ app()->getLocale() }}" dir="{{ app()->getLocale() === 'ar' ? 'rtl' : 'ltr' }}">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ __('Créer un compte Organisation - Caisse Pro') }}</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-gray-50 text-gray-800 min-h-screen flex flex-col justify-between py-8 px-4 sm:px-6">
    <!-- Top Navigation Bar -->
    <header class="max-w-2xl w-full mx-auto flex items-center justify-between mb-6">
        <a href="{{ route('welcome') }}" class="inline-flex items-center space-x-2 rtl:space-x-reverse text-gray-600 hover:text-emerald-700 text-xs sm:text-sm font-semibold transition-colors">
            <svg class="w-4 h-4 rtl:rotate-180" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"/>
            </svg>
            <span>{{ __('Retour à l\'accueil') }}</span>
        </a>

        <!-- Language switcher -->
        <form method="POST" action="{{ route('locale.update') }}">
            @csrf
            <label class="sr-only" for="register-locale">{{ __('Language') }}</label>
            <select id="register-locale" name="locale" onchange="this.form.submit()" class="text-xs font-medium rounded-lg border border-gray-300 bg-white px-2.5 py-1 text-gray-700 focus:outline-none focus:ring-2 focus:ring-emerald-500 shadow-sm">
                <option value="fr" @selected(app()->getLocale() === 'fr')>{{ __('Français') }}</option>
                <option value="ar" @selected(app()->getLocale() === 'ar')>العربية</option>
                <option value="en" @selected(app()->getLocale() === 'en')>{{ __('English') }}</option>
            </select>
        </form>
    </header>

    <!-- Main Container -->
    <main class="max-w-2xl w-full mx-auto">
        <!-- Brand & Heading -->
        <div class="text-center mb-8">
            <div class="w-12 h-12 mx-auto rounded-xl bg-gradient-to-br from-emerald-700 to-emerald-900 flex items-center justify-center text-white shadow-sm mb-3">
                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 3h2l.4 2M7 13h10l4-8H5.4M7 13L5.4 5M7 13l-2.293 2.293c-.63.63-.184 1.707.707 1.707H17m0 0a2 2 0 100 4 2 2 0 000-4zm-8 2a2 2 0 11-4 0 2 2 0 014 0z"></path>
                </svg>
            </div>
            <h1 class="text-2xl sm:text-3xl font-extrabold text-gray-900 tracking-tight">
                {{ __('Inscrivez votre organisation') }}
            </h1>
            <p class="text-xs sm:text-sm text-gray-600 max-w-md mx-auto mt-1.5">
                {{ __('Créez votre espace de point de vente et profitez immédiatement de') }} <span class="font-bold text-emerald-700">{{ __('14 jours d\'essai gratuit') }}</span>{{ __(', sans engagement.') }}
            </p>
        </div>

        <!-- Form Card -->
        <div class="bg-white rounded-xl border border-gray-200 shadow-sm p-6 sm:p-8">
            @if(session('error'))
                <div class="mb-6 rounded-lg border border-red-200 bg-red-50 p-3.5 text-xs sm:text-sm text-red-700" role="alert">
                    {{ session('error') }}
                </div>
            @endif

            <!-- Global error alert -->
            @if($errors->any())
                <div class="mb-6 rounded-lg border border-red-200 bg-red-50 p-3.5 text-xs sm:text-sm text-red-700" role="alert">
                    <p class="font-bold mb-1">{{ __('Veuillez corriger les informations suivantes :') }}</p>
                    <ul class="list-disc list-inside space-y-0.5">
                        @foreach($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <form method="POST" action="{{ route('register.submit') }}" class="space-y-6">
                @csrf

                <!-- Section 1 : Organisation / Boutique -->
                <div>
                    <div class="flex items-center space-x-2 rtl:space-x-reverse border-b border-gray-200 pb-2 mb-4">
                        <span class="w-6 h-6 rounded-full bg-emerald-100 text-emerald-800 text-xs font-bold flex items-center justify-center">1</span>
                        <h2 class="text-sm font-bold text-gray-900 uppercase tracking-wider">{{ __('Votre commerce / Organisation') }}</h2>
                    </div>

                    <div class="space-y-4">
                        <div>
                            <label for="organization_name" class="block text-xs font-bold text-gray-700 uppercase tracking-wider mb-1">
                                {{ __('Nom du magasin / de l\'organisation') }} <span class="text-red-500">*</span>
                            </label>
                            <input id="organization_name"
                                   type="text"
                                   name="organization_name"
                                   value="{{ old('organization_name') }}"
                                   autocomplete="organization"
                                   required
                                   placeholder="{{ __('Ex: Supermarché Atlas, Boutique Al Amal...') }}"
                                   class="w-full px-3.5 py-2.5 rounded-lg border border-gray-300 text-sm text-gray-900 placeholder-gray-400 focus:outline-none focus:ring-2 focus:ring-emerald-600 focus:border-emerald-600 transition-colors">
                        </div>

                        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                            <div>
                                <label for="organization_email" class="block text-xs font-bold text-gray-700 uppercase tracking-wider mb-1">
                                    {{ __('Email de contact') }} <span class="text-red-500">*</span>
                                </label>
                                <input id="organization_email"
                                       type="email"
                                       name="organization_email"
                                       value="{{ old('organization_email') }}"
                                       autocomplete="email"
                                       spellcheck="false"
                                       required
                                       placeholder="contact@monmagasin.com"
                                       class="w-full px-3.5 py-2.5 rounded-lg border border-gray-300 text-sm text-gray-900 placeholder-gray-400 focus:outline-none focus:ring-2 focus:ring-emerald-600 focus:border-emerald-600 transition-colors">
                            </div>

                            <div>
                                <label for="phone" class="block text-xs font-bold text-gray-700 uppercase tracking-wider mb-1">
                                    {{ __('Numéro de téléphone') }}
                                </label>
                                <input id="phone"
                                       type="tel"
                                       name="phone"
                                       value="{{ old('phone') }}"
                                       autocomplete="tel"
                                       placeholder="+212 600 000 000"
                                       class="w-full px-3.5 py-2.5 rounded-lg border border-gray-300 text-sm text-gray-900 placeholder-gray-400 focus:outline-none focus:ring-2 focus:ring-emerald-600 focus:border-emerald-600 transition-colors">
                            </div>
                        </div>

                        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                            <div>
                                <label for="city" class="block text-xs font-bold text-gray-700 uppercase tracking-wider mb-1">
                                    {{ __('Ville') }}
                                </label>
                                <input id="city"
                                       type="text"
                                       name="city"
                                       value="{{ old('city') }}"
                                       autocomplete="address-level2"
                                       placeholder="{{ __('Ex: Casablanca, Rabat, Marrakech...') }}"
                                       class="w-full px-3.5 py-2.5 rounded-lg border border-gray-300 text-sm text-gray-900 placeholder-gray-400 focus:outline-none focus:ring-2 focus:ring-emerald-600 focus:border-emerald-600 transition-colors">
                            </div>

                            <div>
                                <label for="address" class="block text-xs font-bold text-gray-700 uppercase tracking-wider mb-1">
                                    {{ __('Adresse') }}
                                </label>
                                <input id="address"
                                       type="text"
                                       name="address"
                                       value="{{ old('address') }}"
                                       autocomplete="street-address"
                                       placeholder="{{ __('Ex: 123 Boulevard Mohammed V') }}"
                                       class="w-full px-3.5 py-2.5 rounded-lg border border-gray-300 text-sm text-gray-900 placeholder-gray-400 focus:outline-none focus:ring-2 focus:ring-emerald-600 focus:border-emerald-600 transition-colors">
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Section 2 : Compte Administrateur Principal -->
                <div>
                    <div class="flex items-center space-x-2 rtl:space-x-reverse border-b border-gray-200 pb-2 mb-4">
                        <span class="w-6 h-6 rounded-full bg-emerald-100 text-emerald-800 text-xs font-bold flex items-center justify-center">2</span>
                        <h2 class="text-sm font-bold text-gray-900 uppercase tracking-wider">{{ __('Compte Administrateur du Magasin') }}</h2>
                    </div>

                    <div class="space-y-4">
                        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                            <div>
                                <label for="admin_name" class="block text-xs font-bold text-gray-700 uppercase tracking-wider mb-1">
                                    {{ __('Nom & Prénom') }} <span class="text-red-500">*</span>
                                </label>
                                <input id="admin_name"
                                       type="text"
                                       name="admin_name"
                                       value="{{ old('admin_name') }}"
                                       autocomplete="name"
                                       required
                                       placeholder="{{ __('Ahmed Benali') }}"
                                       class="w-full px-3.5 py-2.5 rounded-lg border border-gray-300 text-sm text-gray-900 placeholder-gray-400 focus:outline-none focus:ring-2 focus:ring-emerald-600 focus:border-emerald-600 transition-colors">
                            </div>

                            <div>
                                <label for="admin_email" class="block text-xs font-bold text-gray-700 uppercase tracking-wider mb-1">
                                    {{ __('Email de connexion') }} <span class="text-red-500">*</span>
                                </label>
                                <input id="admin_email"
                                       type="email"
                                       name="admin_email"
                                       value="{{ old('admin_email') }}"
                                       autocomplete="username"
                                       spellcheck="false"
                                       required
                                       placeholder="admin@monmagasin.com"
                                       class="w-full px-3.5 py-2.5 rounded-lg border border-gray-300 text-sm text-gray-900 placeholder-gray-400 focus:outline-none focus:ring-2 focus:ring-emerald-600 focus:border-emerald-600 transition-colors">
                            </div>
                        </div>

                        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                            <div>
                                <label for="password" class="block text-xs font-bold text-gray-700 uppercase tracking-wider mb-1">
                                    {{ __('Mot de passe') }} <span class="text-red-500">*</span>
                                </label>
                                <input id="password"
                                       type="password"
                                       name="password"
                                       autocomplete="new-password"
                                       required
                                       minlength="8"
                                       placeholder="{{ __('Au moins 8 caractères') }}"
                                       class="w-full px-3.5 py-2.5 rounded-lg border border-gray-300 text-sm text-gray-900 placeholder-gray-400 focus:outline-none focus:ring-2 focus:ring-emerald-600 focus:border-emerald-600 transition-colors">
                            </div>

                            <div>
                                <label for="password_confirmation" class="block text-xs font-bold text-gray-700 uppercase tracking-wider mb-1">
                                    {{ __('Confirmer le mot de passe') }} <span class="text-red-500">*</span>
                                </label>
                                <input id="password_confirmation"
                                       type="password"
                                       name="password_confirmation"
                                       autocomplete="new-password"
                                       required
                                       minlength="8"
                                       placeholder="{{ __('Répétez le mot de passe') }}"
                                       class="w-full px-3.5 py-2.5 rounded-lg border border-gray-300 text-sm text-gray-900 placeholder-gray-400 focus:outline-none focus:ring-2 focus:ring-emerald-600 focus:border-emerald-600 transition-colors">
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Features badge -->
                <div class="rounded-lg bg-emerald-50 border border-emerald-200 p-3 text-xs text-emerald-800 flex items-start space-x-2 rtl:space-x-reverse">
                    <svg class="w-4 h-4 text-emerald-700 flex-shrink-0 mt-0.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/>
                    </svg>
                    <span>{{ __('L\'inscription comprend 14 jours d\'accès complet à la caisse, la gestion des stocks, la fidélité client et la création de comptes caissiers. Aucune carte bancaire requise.') }}</span>
                </div>

                <!-- Submit Button -->
                <button type="submit"
                        class="w-full py-3 px-4 rounded-lg text-sm font-semibold text-white bg-emerald-700 hover:bg-emerald-800 shadow-sm transition-colors">
                    {{ __('Créer mon organisation & Démarrer l\'essai gratuit') }}
                </button>
            </form>

            <!-- Already have an account link -->
            <div class="mt-6 pt-5 border-t border-gray-100 text-center text-xs text-gray-600">
                <span>{{ __('Vous possédez déjà un compte ?') }}</span>
                <a href="{{ route('login') }}" class="font-bold text-emerald-700 hover:text-emerald-800 ml-1 rtl:mr-1 transition-colors">
                    {{ __('Connectez-vous ici') }}
                </a>
            </div>
        </div>
    </main>

    <!-- Footer -->
    <footer class="text-center text-xs text-gray-500 mt-8">
        <p>Caisse Pro &copy; {{ date('Y') }} - Inscription SaaS pour organisations et commerces</p>
    </footer>
</body>
</html>
