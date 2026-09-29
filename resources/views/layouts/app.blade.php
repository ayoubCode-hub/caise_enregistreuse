<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Caisse Enregistreuse')</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <script src="https://cdn.tailwindcss.com"></script>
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
            <!-- Main Section -->
            <div class="mb-6">
                <p class="text-xs font-semibold uppercase tracking-wider text-emerald-200/80 mb-3 px-3">Principal</p>
                <a href="{{ route('caisse.index') }}" class="flex items-center space-x-3 rounded-lg px-3 py-2 transition-colors {{ request()->routeIs('caisse.*') ? 'bg-emerald-700 text-white shadow-sm' : 'text-slate-200 hover:bg-white/10 hover:text-white' }}">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 7h6m0 10v-3m-3 3h.01M9 17h.01M9 14h.01M12 14h.01M15 11h.01M12 11h.01M9 11h.01M7 21h10a2 2 0 002-2V5a2 2 0 00-2-2H7a2 2 0 00-2 2v14a2 2 0 002 2z"></path>
                    </svg>
                    <span>🖥️ Caisse</span>
                </a>
                <a href="{{ route('factures.index') }}" class="flex items-center space-x-3 rounded-lg px-3 py-2 transition-colors {{ request()->routeIs('factures.*') ? 'bg-emerald-700 text-white shadow-sm' : 'text-slate-200 hover:bg-white/10 hover:text-white' }}">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path>
                    </svg>
                    <span>📄 Factures</span>
                </a>
            </div>

            <!-- Inventory Section -->
            <div class="mb-6">
                <p class="text-xs font-semibold uppercase tracking-wider text-emerald-200/80 mb-3 px-3">Stock & Produits</p>
                <a href="{{ route('articles.index') }}" class="flex items-center space-x-3 rounded-lg px-3 py-2 transition-colors {{ request()->routeIs('articles.*') ? 'bg-emerald-700 text-white shadow-sm' : 'text-slate-200 hover:bg-white/10 hover:text-white' }}">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4"></path>
                    </svg>
                    <span>📦 Articles</span>
                </a>
                <a href="{{ route('fournisseurs.index') }}" class="flex items-center space-x-3 rounded-lg px-3 py-2 transition-colors {{ request()->routeIs('fournisseurs.*') ? 'bg-emerald-700 text-white shadow-sm' : 'text-slate-200 hover:bg-white/10 hover:text-white' }}">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4"></path>
                    </svg>
                    <span>🏭 Fournisseurs</span>
                </a>
                <a href="{{ route('commandes.index') }}" class="flex items-center space-x-3 rounded-lg px-3 py-2 transition-colors {{ request()->routeIs('commandes.*') ? 'bg-emerald-700 text-white shadow-sm' : 'text-slate-200 hover:bg-white/10 hover:text-white' }}">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2"></path>
                    </svg>
                    <span>📋 Commandes</span>
                </a>
            </div>

            <!-- Customers Section -->
            <div class="mb-6">
                <p class="text-xs font-semibold uppercase tracking-wider text-emerald-200/80 mb-3 px-3">Clients</p>
                <a href="{{ route('clients.index') }}" class="flex items-center space-x-3 rounded-lg px-3 py-2 transition-colors {{ request()->routeIs('clients.*') ? 'bg-emerald-700 text-white shadow-sm' : 'text-slate-200 hover:bg-white/10 hover:text-white' }}">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z"></path>
                    </svg>
                    <span>👥 Clients</span>
                </a>
            </div>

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
                    Déconnexion
                </button>
            </form>
        </div>
    </aside>

    <!-- Main Content -->
    <main class="min-w-0 w-full flex-1 p-4 pt-[4.5rem] sm:p-6 sm:pt-20 lg:ml-64 lg:p-8 lg:pt-8">
        <!-- Header -->
        <div class="mb-5 sm:mb-8">
            <h1 class="text-2xl font-bold text-gray-800 sm:text-3xl">@yield('page-title', 'Tableau de bord')</h1>
            <p class="text-gray-600 mt-1">@yield('page-description', 'Bienvenue sur votre système de caisse')</p>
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