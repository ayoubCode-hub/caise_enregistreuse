<!DOCTYPE html>
<html lang="{{ app()->getLocale() }}" dir="{{ app()->getLocale() === 'ar' ? 'rtl' : 'ltr' }}">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Caisse Enregistreuse')</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <style>
        [dir="rtl"] #app-sidebar { left: auto; right: 0; }
        [dir="rtl"] #app-sidebar.-translate-x-full { transform: translateX(100%); }
        [dir="rtl"] main { margin-left: 0; margin-right: 16rem; }
        @media (max-width: 1023px) {
            [dir="rtl"] main { margin-right: 0; }
        }
    </style>
</head>
<body class="bg-gray-50 min-h-screen lg:flex">
    <header class="fixed inset-x-0 top-0 z-30 flex h-14 items-center gap-3 border-b border-gray-200 bg-white px-4 shadow-sm lg:hidden">
        <button id="sidebar-toggle" type="button" aria-label="Ouvrir le menu" aria-controls="app-sidebar" aria-expanded="false" class="inline-flex h-10 w-10 items-center justify-center rounded-lg text-gray-700 hover:bg-gray-100">
            <svg aria-hidden="true" class="h-6 w-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16"></path></svg>
        </button>
        <span class="font-bold text-gray-900">Caisse Pro</span>
    </header>
    <button id="sidebar-backdrop" type="button" aria-label="Fermer le menu" class="fixed inset-0 z-30 hidden bg-black/50 lg:hidden"></button>

    <!-- Sidebar -->
    <aside id="app-sidebar" class="fixed left-0 top-0 z-40 flex h-screen min-h-screen w-64 -translate-x-full flex-col bg-gradient-to-b from-slate-950 via-slate-900 to-emerald-950 text-white transition-transform duration-200 lg:translate-x-0">
        <!-- Logo -->
        <div class="border-b border-white/10 p-6">
            <div class="flex items-center space-x-3">
                <div class="w-10 h-10 bg-white rounded-lg flex items-center justify-center">
                    <svg class="w-6 h-6 text-emerald-800" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 3h2l.4 2M7 13h10l4-8H5.4M7 13L5.4 5M7 13l-2.293 2.293c-.63.63-.184 1.707.707 1.707H17m0 0a2 2 0 100 4 2 2 0 000-4zm-8 2a2 2 0 11-4 0 2 2 0 014 0z"></path>
                    </svg>
                </div>
                <div>
                    <h1 class="font-bold text-lg">Caisse Pro</h1>
                    <p class="text-xs text-emerald-200">Système complet</p>
                </div>
            </div>
        </div>

        <!-- Navigation -->
        <nav class="flex-1 p-4 space-y-2 overflow-y-auto">
            @if(!auth()->user()->isSuperAdmin())
            <!-- Main Section -->
            <div class="mb-6">
                <p class="text-xs font-semibold uppercase tracking-wider text-emerald-200/80 mb-3 px-3">{{ __('Main') }}</p>
                <a href="{{ route('caisse.index') }}" class="flex items-center space-x-3 rounded-lg px-3 py-2 transition-colors {{ request()->routeIs('caisse.*') ? 'bg-emerald-700 text-white shadow-sm' : 'text-slate-200 hover:bg-white/10 hover:text-white' }}">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 7h6m0 10v-3m-3 3h.01M9 17h.01M9 14h.01M12 14h.01M15 11h.01M12 11h.01M9 11h.01M7 21h10a2 2 0 002-2V5a2 2 0 00-2-2H7a2 2 0 00-2 2v14a2 2 0 002 2z"></path>
                    </svg>
                    <span>🖥️ {{ __('Cash register') }}</span>
                </a>
                <a href="{{ route('factures.index') }}" class="flex items-center space-x-3 rounded-lg px-3 py-2 transition-colors {{ request()->routeIs('factures.*') ? 'bg-emerald-700 text-white shadow-sm' : 'text-slate-200 hover:bg-white/10 hover:text-white' }}">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path>
                    </svg>
                    <span>📄 {{ __('Invoices') }}</span>
                </a>
            </div>
            @endif

            @if(auth()->user()->isGerant() || auth()->user()->isAdministrateur())
            <!-- Inventory Section -->
            <div class="mb-6">
                <p class="text-xs font-semibold uppercase tracking-wider text-emerald-200/80 mb-3 px-3">{{ __('Stock & Products') }}</p>
                <a href="{{ route('articles.index') }}" class="flex items-center space-x-3 rounded-lg px-3 py-2 transition-colors {{ request()->routeIs('articles.*') ? 'bg-emerald-700 text-white shadow-sm' : 'text-slate-200 hover:bg-white/10 hover:text-white' }}">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4"></path>
                    </svg>
                    <span>📦 {{ __('Products') }}</span>
                </a>
                <a href="{{ route('fournisseurs.index') }}" class="flex items-center space-x-3 rounded-lg px-3 py-2 transition-colors {{ request()->routeIs('fournisseurs.*') ? 'bg-emerald-700 text-white shadow-sm' : 'text-slate-200 hover:bg-white/10 hover:text-white' }}">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4"></path>
                    </svg>
                    <span>🏭 {{ __('Suppliers') }}</span>
                </a>
                <a href="{{ route('commandes.index') }}" class="flex items-center space-x-3 rounded-lg px-3 py-2 transition-colors {{ request()->routeIs('commandes.*') ? 'bg-emerald-700 text-white shadow-sm' : 'text-slate-200 hover:bg-white/10 hover:text-white' }}">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2"></path>
                    </svg>
                    <span>📋 {{ __('Orders') }}</span>
                </a>
            </div>

            <!-- Customers Section -->
            <div class="mb-6">
                <p class="text-xs font-semibold uppercase tracking-wider text-emerald-200/80 mb-3 px-3">{{ __('Customers') }}</p>
                <a href="{{ route('clients.index') }}" class="flex items-center space-x-3 rounded-lg px-3 py-2 transition-colors {{ request()->routeIs('clients.*') ? 'bg-emerald-700 text-white shadow-sm' : 'text-slate-200 hover:bg-white/10 hover:text-white' }}">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z"></path>
                    </svg>
                    <span>👥 {{ __('Customers') }}</span>
                </a>
            </div>
            @endif

            @if(auth()->user()->isSuperAdmin() || auth()->user()->isSuperviseur() || auth()->user()->isAdminSysteme() || auth()->user()->isAdministrateur())
                <div class="mb-6">
                    <p class="text-xs font-semibold uppercase tracking-wider text-emerald-200/80 mb-3 px-3">{{ __('Administration') }}</p>
                    @if(auth()->user()->isSuperAdmin())
                        <a href="{{ route('admin.utilisateurs.index') }}" class="flex items-center space-x-3 rounded-lg px-3 py-2 transition-colors {{ request()->routeIs('admin.utilisateurs.*') ? 'bg-emerald-700 text-white shadow-sm' : 'text-slate-200 hover:bg-white/10 hover:text-white' }}">
                            <svg aria-hidden="true" class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 21v-2a4 4 0 00-4-4H8a4 4 0 00-4 4v2m16 0v-2a4 4 0 00-3-3.87M14 3.13a4 4 0 010 7.75M14 7a4 4 0 11-8 0 4 4 0 018 0z"></path>
                            </svg>
                            <span>Utilisateurs &amp; abonnés</span>
                        </a>
                    @else
                        <a href="{{ route('utilisateurs.index') }}" class="flex items-center space-x-3 rounded-lg px-3 py-2 transition-colors {{ request()->routeIs('utilisateurs.*') ? 'bg-emerald-700 text-white shadow-sm' : 'text-slate-200 hover:bg-white/10 hover:text-white' }}">
                            <svg aria-hidden="true" class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 21v-2a4 4 0 00-4-4H8a4 4 0 00-4 4v2m16 0v-2a4 4 0 00-3-3.87M14 3.13a4 4 0 010 7.75M14 7a4 4 0 11-8 0 4 4 0 018 0z"></path>
                            </svg>
                            <span>{{ __('Users') }}</span>
                        </a>
                        <a href="{{ route('subscription.index') }}" class="flex items-center space-x-3 rounded-lg px-3 py-2 transition-colors {{ request()->routeIs('subscription.*') ? 'bg-emerald-700 text-white shadow-sm' : 'text-slate-200 hover:bg-white/10 hover:text-white' }}">
                            <svg aria-hidden="true" class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 10h18M7 15h1m4 0h1m-7 4h12a3 3 0 003-3V8a3 3 0 00-3-3H6a3 3 0 00-3 3v8a3 3 0 003 3z"></path>
                            </svg>
                            <span>Mon Abonnement</span>
                        </a>
                    @endif
                    @if(auth()->user()->isSuperAdmin() || (auth()->user()->organization && auth()->user()->organization->is_super_admin))
                    <a href="{{ route('admin.dashboard') }}" class="flex items-center space-x-3 rounded-lg px-3 py-2 transition-colors {{ request()->routeIs('admin.*') ? 'bg-emerald-700 text-white shadow-sm' : 'text-slate-200 hover:bg-white/10 hover:text-white' }}">
                        <svg aria-hidden="true" class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4"></path>
                        </svg>
                        <span>Super-Admin global</span>
                    </a>
                    @endif
                </div>
            @endif

            @if(auth()->user()->isGerant() || auth()->user()->isAdministrateur())
            <!-- Reports Section -->
            <div class="mb-6">
                <p class="text-xs font-semibold uppercase tracking-wider text-emerald-200/80 mb-3 px-3">Rapports</p>
                <a href="{{ route('rapports.index') }}" class="flex items-center space-x-3 rounded-lg px-3 py-2 transition-colors {{ request()->routeIs('rapports.*') ? 'bg-emerald-700 text-white shadow-sm' : 'text-slate-200 hover:bg-white/10 hover:text-white' }}">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z"></path>
                    </svg>
                    <span>📊 Statistiques</span>
                </a>
            </div>
            @endif

            @if(!auth()->user()->isSuperAdmin())
            <!-- Cash Management -->
            <div class="mb-6">
                <p class="text-xs font-semibold uppercase tracking-wider text-emerald-200/80 mb-3 px-3">Caisse</p>
                <a href="{{ route('caisse-sessions.index') }}" class="flex items-center space-x-3 rounded-lg px-3 py-2 transition-colors {{ request()->routeIs('caisse-sessions.*') ? 'bg-emerald-700 text-white shadow-sm' : 'text-slate-200 hover:bg-white/10 hover:text-white' }}">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                    </svg>
                    <span>💰 Sessions</span>
                </a>
            </div>
            @endif
        </nav>

        <!-- User Info -->
        <div class="border-t border-white/10 p-4">
            <div class="flex items-center space-x-3">
                <div class="flex h-10 w-10 items-center justify-center rounded-full bg-emerald-700">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"></path>
                    </svg>
                </div>
                <div class="flex-1">
                    <p class="font-medium text-sm">{{ auth()->user()->name ?? 'Utilisateur' }}</p>
                    <p class="text-xs text-emerald-200">{{ auth()->user()->role ?? 'caissier' }}</p>
                </div>
            </div>

            <form method="POST" action="{{ route('logout') }}" class="mt-4">
                @csrf
                <button type="submit" class="w-full bg-red-600 hover:bg-red-700 text-white px-3 py-2 rounded-lg text-sm font-medium transition-colors">
                    {{ __('Log out') }}
                </button>
            </form>
        </div>
    </aside>

    <!-- Main Content -->
    <main class="min-w-0 w-full flex-1 p-4 pt-[4.5rem] sm:p-6 sm:pt-20 lg:ml-64 lg:p-8 lg:pt-8">
        <!-- Header -->
        <div class="mb-5 flex items-start justify-between gap-4 sm:mb-8">
            <div>
                <h1 class="text-2xl font-bold text-gray-800 sm:text-3xl">@yield('page-title', __('Dashboard'))</h1>
                <p class="text-gray-600 mt-1">@yield('page-description', __('Welcome to your cash register system'))</p>
            </div>

            <div class="flex items-start gap-3">
            <form method="POST" action="{{ route('locale.update') }}">
                @csrf
                <label class="sr-only" for="locale-select">{{ __('Language') }}</label>
                <select id="locale-select" name="locale" onchange="this.form.submit()" class="h-11 rounded-lg border border-gray-200 bg-white px-2 text-sm text-gray-700 shadow-sm">
                    <option value="fr" @selected(app()->getLocale() === 'fr')>Français</option>
                    <option value="ar" @selected(app()->getLocale() === 'ar')>العربية</option>
                    <option value="en" @selected(app()->getLocale() === 'en')>English</option>
                </select>
            </form>

            <details class="relative shrink-0">
                <summary aria-label="Notifications de stock faible" title="Notifications de stock faible" class="relative flex h-11 w-11 cursor-pointer list-none items-center justify-center rounded-full border border-gray-200 bg-white text-gray-600 shadow-sm hover:bg-gray-50 focus:outline-none focus:ring-2 focus:ring-emerald-500 [&::-webkit-details-marker]:hidden">
                    <svg aria-hidden="true" class="h-6 w-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 17h5l-1.405-1.405A2.032 2.032 0 0118 14.158V11a6.002 6.002 0 00-4-5.659V5a2 2 0 10-4 0v.341C7.67 6.165 6 8.388 6 11v3.159c0 .538-.214 1.055-.595 1.436L4 17h5m6 0v1a3 3 0 11-6 0v-1m6 0H9"></path>
                    </svg>
                    @if($lowStockCount > 0)
                        <span class="absolute -right-1 -top-1 min-w-5 rounded-full bg-red-600 px-1.5 py-0.5 text-center text-xs font-bold leading-4 text-white">{{ $lowStockCount }}</span>
                    @endif
                </summary>

                <div class="absolute right-0 z-50 mt-2 w-80 max-w-[calc(100vw-2rem)] overflow-hidden rounded-xl border border-gray-200 bg-white shadow-xl">
                    <div class="flex items-center justify-between border-b border-gray-100 px-4 py-3">
                        <h2 class="font-semibold text-gray-900">Stocks faibles</h2>
                        <span class="text-sm text-gray-500">{{ $lowStockCount }} article(s)</span>
                    </div>
                    @if($lowStockArticles->isEmpty())
                        <p class="px-4 py-5 text-sm text-gray-500">Aucun stock faible pour le moment.</p>
                    @else
                        <ul class="max-h-72 divide-y divide-gray-100 overflow-y-auto">
                            @foreach($lowStockArticles as $article)
                                <li class="flex items-center justify-between gap-3 px-4 py-3">
                                    <span class="truncate text-sm font-medium text-gray-800">{{ $article->nom }}</span>
                                    <span class="shrink-0 text-sm font-semibold text-red-600">{{ $article->quantite_stock }} / {{ $article->stock_minimum }}</span>
                                </li>
                            @endforeach
                        </ul>
                    @endif
                    <a href="{{ route('rapports.stock-faible') }}" class="block border-t border-gray-100 px-4 py-3 text-center text-sm font-semibold text-emerald-700 hover:bg-emerald-50">
                        Voir les stocks faibles
                    </a>
                </div>
            </details>
            </div>
        </div>

        <!-- Flash Messages -->
        @if(session('success'))
            <div class="mb-6 bg-green-50 border-l-4 border-green-500 p-4 rounded-md shadow-sm">
                <div class="flex">
                    <div class="flex-shrink-0">
                        <svg class="h-5 w-5 text-green-400" viewBox="0 0 20 20" fill="currentColor">
                            <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"/>
                        </svg>
                    </div>
                    <div class="ml-3">
                        <p class="text-sm text-green-700">{{ session('success') }}</p>
                    </div>
                </div>
            </div>
        @endif

        @if(session('error'))
            <div class="mb-6 bg-red-50 border-l-4 border-red-500 p-4 rounded-md shadow-sm">
                <div class="flex">
                    <div class="flex-shrink-0">
                        <svg class="h-5 w-5 text-red-400" viewBox="0 0 20 20" fill="currentColor">
                            <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zM8.707 7.293a1 1 0 00-1.414 1.414L8.586 10l-1.293 1.293a1 1 0 101.414 1.414L10 11.414l1.293 1.293a1 1 0 001.414-1.414L11.414 10l1.293-1.293a1 1 0 00-1.414-1.414L10 8.586 8.707 7.293z" clip-rule="evenodd"/>
                        </svg>
                    </div>
                    <div class="ml-3">
                        <p class="text-sm text-red-700">{{ session('error') }}</p>
                    </div>
                </div>
            </div>
        @endif

        @yield('content')
    </main>

    <script>
        const sidebar = document.getElementById('app-sidebar');
        const sidebarToggle = document.getElementById('sidebar-toggle');
        const sidebarBackdrop = document.getElementById('sidebar-backdrop');

        function setSidebarOpen(isOpen) {
            sidebar.classList.toggle('-translate-x-full', !isOpen);
            sidebarBackdrop.classList.toggle('hidden', !isOpen);
            sidebarToggle.setAttribute('aria-expanded', String(isOpen));
            document.body.classList.toggle('overflow-hidden', isOpen);
        }

        sidebarToggle.addEventListener('click', () => {
            setSidebarOpen(sidebarToggle.getAttribute('aria-expanded') !== 'true');
        });
        sidebarBackdrop.addEventListener('click', () => setSidebarOpen(false));
        sidebar.querySelectorAll('a').forEach((link) => link.addEventListener('click', () => setSidebarOpen(false)));
        document.addEventListener('keydown', (event) => {
            if (event.key === 'Escape') setSidebarOpen(false);
        });
        window.addEventListener('resize', () => {
            if (window.innerWidth >= 1024) setSidebarOpen(false);
        });
    </script>

    @stack('scripts')
</body>
</html>