<!DOCTYPE html>
<html lang="{{ app()->getLocale() }}" dir="{{ app()->getLocale() === 'ar' ? 'rtl' : 'ltr' }}">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ ($espace ?? old('espace')) === 'superviseur' ? 'Connexion Supervision - CaissePro' : 'Connexion Caisse &amp; Magasin - CaissePro' }}</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-gray-50 text-gray-800 min-h-screen flex items-center justify-center px-4 py-8">
    <div class="w-full max-w-[460px]">
        @php
            $currentEspace = old('espace', $espace ?? 'caisse');
            $isSuperviseur = ($currentEspace === 'superviseur');
        @endphp

        <!-- Top Navigation Bar -->
        <div class="flex items-center justify-between mb-4">
            @if($isSuperviseur)
                <a href="{{ route('welcome') }}" class="text-xs font-semibold text-gray-600 hover:text-gray-900 transition-colors">{{ __('CaissePro — Supervision') }}</a>
            @else
                <a href="{{ route('auth.portal') }}" class="inline-flex items-center space-x-1.5 rtl:space-x-reverse text-xs font-semibold text-gray-600 hover:text-gray-900 transition-colors">
                    <svg class="w-4 h-4 rtl:rotate-180" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"/>
                    </svg>
                    <span>{{ __('Changer d\'espace') }}</span>
                </a>
            @endif

            <!-- Language selector -->
            <form method="POST" action="{{ route('locale.update') }}">
                @csrf
                <label class="sr-only" for="login-locale">{{ __('Language') }}</label>
                <select id="login-locale" name="locale" onchange="this.form.submit()" class="text-xs font-medium rounded-lg border border-gray-300 bg-white px-2.5 py-1 text-gray-700 focus:outline-none focus:ring-2 focus:ring-emerald-500 shadow-sm">
                    <option value="fr" @selected(app()->getLocale() === 'fr')>{{ __('Français') }}</option>
                    <option value="ar" @selected(app()->getLocale() === 'ar')>العربية</option>
                    <option value="en" @selected(app()->getLocale() === 'en')>{{ __('English') }}</option>
                </select>
            </form>
        </div>

        <!-- Space Switcher Tabs -->
        @unless($isSuperviseur)
        <div class="flex rounded-lg bg-gray-200/80 p-1 mb-5 text-xs font-bold shadow-inner">
            <a href="{{ route('login', ['espace' => 'caisse']) }}"
               class="flex-1 py-2 text-center rounded-md transition-all flex items-center justify-center space-x-1.5 rtl:space-x-reverse {{ ! $isSuperviseur ? 'bg-white text-emerald-800 shadow-sm' : 'text-gray-600 hover:text-gray-900' }}">
                <svg class="w-4 h-4 text-emerald-700" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 3h2l.4 2M7 13h10l4-8H5.4M7 13L5.4 5M7 13l-2.293 2.293c-.63.63-.184 1.707.707 1.707H17m0 0a2 2 0 100 4 2 2 0 000-4zm-8 2a2 2 0 11-4 0 2 2 0 014 0z"></path>
                </svg>
                <span>Caisse &amp; Magasin</span>
            </a>
            <a href="{{ route('supervisor.login') }}"
               class="flex-1 py-2 text-center rounded-md transition-all flex items-center justify-center space-x-1.5 rtl:space-x-reverse {{ $isSuperviseur ? 'bg-white text-blue-800 shadow-sm' : 'text-gray-600 hover:text-gray-900' }}">
                <svg class="w-4 h-4 text-blue-700" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4"></path>
                </svg>
                <span>{{ __('Superviseur') }}</span>
            </a>
        </div>
        @endunless

        <!-- Login Card -->
        <div class="bg-white rounded-xl border border-gray-200 shadow-sm p-6 sm:p-8">
            <!-- Header Icon & Titles -->
            <div class="text-center mb-6">
                <div class="w-12 h-12 mx-auto rounded-xl flex items-center justify-center text-white mb-3 shadow-sm {{ $isSuperviseur ? 'bg-blue-700' : 'bg-emerald-700' }}">
                    @if($isSuperviseur)
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4"></path>
                        </svg>
                    @else
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 3h2l.4 2M7 13h10l4-8H5.4M7 13L5.4 5M7 13l-2.293 2.293c-.63.63-.184 1.707.707 1.707H17m0 0a2 2 0 100 4 2 2 0 000-4zm-8 2a2 2 0 11-4 0 2 2 0 014 0z"></path>
                        </svg>
                    @endif
                </div>

                <p class="text-xs font-bold uppercase tracking-wider text-gray-500 mb-1">{{ __('Cash register login') }}</p>
                <h1 class="text-xl sm:text-2xl font-bold text-gray-900 tracking-tight">
                    {{ $isSuperviseur ? __('Espace Superviseur') : __('Espace Caisse & Magasin') }}
                </h1>
                <p class="text-gray-500 text-xs mt-1">
                    {{ $isSuperviseur ? __('Gestion des organisations, abonnements et comptes système') : __('Gestion de caisse, stocks et opérations en magasin') }}
                </p>
            </div>

            <!-- Error Alerts -->
            @if($errors->any())
                <div class="mb-5 rounded-lg border border-red-200 bg-red-50 p-3 text-xs sm:text-sm text-red-700" role="alert">
                    <div class="flex items-start space-x-2 rtl:space-x-reverse">
                        <svg class="w-4 h-4 text-red-600 flex-shrink-0 mt-0.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                        </svg>
                        <div>
                            <p class="font-bold">{{ __('Erreur d\'authentification') }}</p>
                            <p class="mt-0.5">{{ $errors->first() }}</p>
                        </div>
                    </div>
                </div>
            @endif

            <!-- Login Form -->
            <form method="POST" action="{{ $isSuperviseur ? route('supervisor.login.submit') : route('login.submit') }}" class="space-y-4">
                @csrf
                <input type="hidden" name="espace" value="{{ $currentEspace }}">

                <div>
                    <label for="email" class="block text-xs font-bold text-gray-700 uppercase tracking-wider mb-1.5">
                        {{ __('Adresse email') }}
                    </label>
                    <input id="email"
                           type="email"
                           name="email"
                           value="{{ old('email') }}"
                           autocomplete="username"
                           spellcheck="false"
                           required
                           placeholder="{{ $isSuperviseur ? 'super@caisse.com' : 'caissier@caisse.com' }}"
                           class="w-full px-3.5 py-2.5 rounded-lg border border-gray-300 text-sm text-gray-900 bg-white placeholder-gray-400 focus:outline-none focus:ring-2 {{ $isSuperviseur ? 'focus:ring-blue-600 focus:border-blue-600' : 'focus:ring-emerald-600 focus:border-emerald-600' }} transition-colors">
                </div>

                <div>
                    <div class="flex items-center justify-between mb-1.5">
                        <label for="password" class="block text-xs font-bold text-gray-700 uppercase tracking-wider">
                            {{ __('Mot de passe') }}
                        </label>
                    </div>
                    <input id="password"
                           type="password"
                           name="password"
                           autocomplete="current-password"
                           required
                           placeholder="••••••••"
                           class="w-full px-3.5 py-2.5 rounded-lg border border-gray-300 text-sm text-gray-900 bg-white placeholder-gray-400 focus:outline-none focus:ring-2 {{ $isSuperviseur ? 'focus:ring-blue-600 focus:border-blue-600' : 'focus:ring-emerald-600 focus:border-emerald-600' }} transition-colors">
                </div>

                <div class="flex items-center justify-between pt-1">
                    <label class="flex items-center cursor-pointer">
                        <input type="checkbox" name="remember" class="h-4 w-4 rounded border-gray-300 text-emerald-700 focus:ring-emerald-600">
                        <span class="ml-2 rtl:mr-2 text-xs text-gray-600 font-medium">{{ __('Se souvenir de moi') }}</span>
                    </label>
                </div>

                <button type="submit"
                        class="w-full py-2.5 px-4 rounded-lg text-sm font-semibold text-white shadow-sm transition-colors {{ $isSuperviseur ? 'bg-blue-700 hover:bg-blue-800' : 'bg-emerald-700 hover:bg-emerald-800' }}">
                    {{ __('Se connecter à l\'espace') }} {{ $isSuperviseur ? __('Superviseur') : __('Caisse') }}
                </button>
            </form>

            @unless($isSuperviseur)
                <p class="mt-4 text-center text-xs text-gray-600">
                    {{ __('Nouveau commerce ?') }}
                    <a href="{{ route('register') }}" class="font-bold text-emerald-700 hover:text-emerald-800">
                        {{ __('Créez votre organisation gratuitement.') }}
                    </a>
                </p>
            @endunless

            <!-- Demo Credentials Helper -->
            @if($isSuperviseur)
                <p class="mt-6 border-t border-gray-100 pt-5 text-center text-xs text-blue-800">
                    {{ __('Accès réservé aux comptes superviseur et administrateur système.') }}
                </p>
            @endif
        </div>
    </div>
</body>
</html>
