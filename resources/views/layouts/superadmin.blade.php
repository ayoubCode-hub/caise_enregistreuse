<!DOCTYPE html>
<html lang="{{ app()->getLocale() }}" dir="{{ app()->getLocale() === 'ar' ? 'rtl' : 'ltr' }}">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'CaissePro - Administration plateforme')</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <meta name="csrf-token" content="{{ csrf_token() }}">
</head>
<body class="min-h-screen bg-slate-50 text-slate-900 antialiased lg:flex">
    <header class="fixed inset-x-0 top-0 z-30 flex h-16 items-center gap-3 border-b border-slate-200/80 bg-white/95 px-4 shadow-sm backdrop-blur lg:hidden">
        <button id="sidebar-toggle" type="button" aria-label="{{ __('Ouvrir le menu') }}" aria-controls="app-sidebar" aria-expanded="false" class="inline-flex h-10 w-10 items-center justify-center rounded-xl text-slate-700 transition hover:bg-slate-100 focus:outline-none focus:ring-2 focus:ring-blue-600">
            <svg aria-hidden="true" class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16"></path></svg>
        </button>
        <span class="font-bold text-gray-900">{{ __('CaissePro — Supervision') }}</span>
    </header>
    <button id="sidebar-backdrop" type="button" aria-label="{{ __('Fermer le menu') }}" class="fixed inset-0 z-30 hidden bg-slate-950/50 backdrop-blur-[2px] lg:hidden"></button>

    <!-- Sidebar -->
    <aside id="app-sidebar" class="fixed left-0 top-0 z-40 flex h-screen min-h-screen w-72 -translate-x-full flex-col border-r border-white/10 bg-slate-950 text-white shadow-2xl shadow-slate-950/20 transition-transform duration-200 lg:w-64 lg:translate-x-0 lg:shadow-none">
        <!-- Logo -->
        <div class="border-b border-white/10 px-5 py-6">
            <div class="flex items-center gap-3">
                <div class="flex h-11 w-11 items-center justify-center rounded-2xl bg-gradient-to-br from-blue-400 to-indigo-500 shadow-lg shadow-blue-950/40">
                    <svg class="h-6 w-6 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4"></path>
                    </svg>
                </div>
                <div>
                    <h1 class="text-base font-bold tracking-tight">CaissePro</h1>
                    <p class="mt-0.5 text-xs text-slate-400">{{ __('Console d’administration') }}</p>
                </div>
            </div>
        </div>

        <!-- Navigation -->
        <nav class="flex-1 space-y-7 overflow-y-auto px-3 py-6">
            <!-- Dashboard -->
            <div>
                <p class="mb-2 px-3 text-[10px] font-bold uppercase tracking-[0.18em] text-slate-500">{{ __('Vue d\'ensemble') }}</p>
                <a href="{{ route('admin.dashboard') }}" class="group flex items-center gap-3 rounded-xl px-3 py-2.5 text-sm font-medium transition {{ request()->routeIs('admin.dashboard') ? 'bg-blue-500/15 text-blue-200 ring-1 ring-inset ring-blue-400/20' : 'text-slate-300 hover:bg-white/[0.06] hover:text-white' }}">
                    <svg class="h-5 w-5 shrink-0 text-slate-400 group-hover:text-slate-200" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6"></path>
                    </svg>
                    <span>{{ __('Tableau de bord') }}</span>
                </a>
            </div>

            <!-- Organizations -->
            <div>
                <p class="mb-2 px-3 text-[10px] font-bold uppercase tracking-[0.18em] text-slate-500">{{ __('Organisations') }}</p>
                <a href="{{ route('admin.organizations.index') }}" class="group flex items-center gap-3 rounded-xl px-3 py-2.5 text-sm font-medium transition {{ request()->routeIs('admin.organizations.*') ? 'bg-blue-500/15 text-blue-200 ring-1 ring-inset ring-blue-400/20' : 'text-slate-300 hover:bg-white/[0.06] hover:text-white' }}">
                    <svg class="h-5 w-5 shrink-0 text-slate-400 group-hover:text-slate-200" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4"></path>
                    </svg>
                    <span>{{ __('Gérer les organisations') }}</span>
                </a>
                <a href="{{ route('admin.organizations.create') }}" class="group mt-1 flex items-center gap-3 rounded-xl px-3 py-2.5 text-sm font-medium transition {{ request()->routeIs('admin.organizations.create') ? 'bg-blue-500/15 text-blue-200 ring-1 ring-inset ring-blue-400/20' : 'text-slate-300 hover:bg-white/[0.06] hover:text-white' }}">
                    <svg class="h-5 w-5 shrink-0 text-slate-400 group-hover:text-slate-200" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6v6m0 0v6m0-6h6m-6 0H6"></path>
                    </svg>
                    <span>{{ __('Créer une organisation') }}</span>
                </a>
            </div>

            <!-- Abonnements -->
            <div>
                <p class="mb-2 px-3 text-[10px] font-bold uppercase tracking-[0.18em] text-slate-500">{{ __('Abonnements') }}</p>
                <a href="{{ route('admin.organizations.index') }}?filter=trial" class="group flex items-center gap-3 rounded-xl px-3 py-2.5 text-sm font-medium text-slate-300 transition hover:bg-white/[0.06] hover:text-white">
                    <svg class="h-5 w-5 shrink-0 text-slate-400 group-hover:text-slate-200" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                    </svg>
                    <span>{{ __('Essais en cours') }}</span>
                </a>
                <a href="{{ route('admin.organizations.index') }}?filter=expiring" class="group mt-1 flex items-center gap-3 rounded-xl px-3 py-2.5 text-sm font-medium text-slate-300 transition hover:bg-white/[0.06] hover:text-white">
                    <svg class="h-5 w-5 shrink-0 text-slate-400 group-hover:text-slate-200" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"></path>
                    </svg>
                    <span>{{ __('Expirant bientôt') }}</span>
                </a>
            </div>

            <!-- Utilisateurs -->
            <div>
                <p class="mb-2 px-3 text-[10px] font-bold uppercase tracking-[0.18em] text-slate-500">{{ __('Comptes système') }}</p>
                <a href="{{ route('admin.accounts.index') }}" class="group flex items-center gap-3 rounded-xl px-3 py-2.5 text-sm font-medium transition {{ request()->routeIs('admin.accounts.*') ? 'bg-blue-500/15 text-blue-200 ring-1 ring-inset ring-blue-400/20' : 'text-slate-300 hover:bg-white/[0.06] hover:text-white' }}">
                    <svg class="h-5 w-5 shrink-0 text-slate-400 group-hover:text-slate-200" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 21v-2a4 4 0 00-4-4H8a4 4 0 00-4 4v2m16 0v-2a4 4 0 00-3-3.87M14 3.13a4 4 0 010 7.75M14 7a4 4 0 11-8 0 4 4 0 018 0z"></path>
                    </svg>
                    <span>{{ __('Superviseurs et admins') }}</span>
                </a>
            </div>

            <!-- Revenus & Transactions -->
            <div>
                <p class="mb-2 px-3 text-[10px] font-bold uppercase tracking-[0.18em] text-slate-500">{{ __('Revenus & Facturation') }}</p>
                <a href="{{ route('admin.transactions.index') }}" class="group flex items-center gap-3 rounded-xl px-3 py-2.5 text-sm font-medium transition {{ request()->routeIs('admin.transactions.*') ? 'bg-blue-500/15 text-blue-200 ring-1 ring-inset ring-blue-400/20' : 'text-slate-300 hover:bg-white/[0.06] hover:text-white' }}">
                    <svg class="h-5 w-5 shrink-0 text-slate-400 group-hover:text-slate-200" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 10h18M7 15h1m4 0h1m-7 4h12a3 3 0 003-3V8a3 3 0 00-3-3H6a3 3 0 00-3 3v8a3 3 0 003 3z"></path>
                    </svg>
                    <span>{{ __('Journal des Transactions') }}</span>
                </a>
                <a href="{{ route('admin.organizations.index') }}?filter=revenue" class="group mt-1 flex items-center gap-3 rounded-xl px-3 py-2.5 text-sm font-medium text-slate-300 transition hover:bg-white/[0.06] hover:text-white">
                    <svg class="h-5 w-5 shrink-0 text-slate-400 group-hover:text-slate-200" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                    </svg>
                    <span>{{ __('Revenus mensuels') }}</span>
                </a>
            </div>
        </nav>

        <!-- User Info -->
        <div class="border-t border-white/10 p-4">
            <div class="mb-4 flex items-center gap-3 rounded-xl bg-white/[0.05] p-3">
                <div class="flex h-10 w-10 shrink-0 items-center justify-center rounded-xl bg-blue-500/20 text-blue-200 ring-1 ring-inset ring-blue-400/20">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"></path>
                    </svg>
                </div>
                <div class="min-w-0 flex-1">
                    <p class="truncate text-sm font-semibold">{{ auth()->user()->name ?? 'Super Admin' }}</p>
                    <p class="mt-0.5 text-xs text-slate-400">{{ __('Super administrateur') }}</p>
                </div>
            </div>

            <form action="{{ route('logout') }}" method="POST">
                @csrf
                <button type="submit" class="flex w-full items-center justify-center gap-2 rounded-xl border border-white/10 px-3 py-2.5 text-sm font-medium text-slate-300 transition hover:border-rose-400/30 hover:bg-rose-500/10 hover:text-rose-200 focus:outline-none focus:ring-2 focus:ring-rose-400">
                    <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1"></path>
                    </svg>
                    <span>{{ __('Déconnexion') }}</span>
                </button>
            </form>
        </div>
    </aside>

    <!-- Main Content -->
    <main class="min-w-0 flex-1 pt-16 lg:ml-64 lg:pt-0">
        <div class="min-h-screen">
            @yield('content')
        </div>
    </main>

    <script>
        const sidebarToggle = document.getElementById('sidebar-toggle');
        const sidebar = document.getElementById('app-sidebar');
        const backdrop = document.getElementById('sidebar-backdrop');

        if (sidebarToggle && sidebar && backdrop) {
            const closeSidebar = () => {
                sidebar.classList.add('-translate-x-full');
                backdrop.classList.add('hidden');
                sidebarToggle.setAttribute('aria-expanded', 'false');
            };

            sidebarToggle.addEventListener('click', () => {
                sidebar.classList.toggle('-translate-x-full');
                backdrop.classList.toggle('hidden');
                sidebarToggle.setAttribute('aria-expanded', String(!sidebar.classList.contains('-translate-x-full')));
            });

            backdrop.addEventListener('click', closeSidebar);
            sidebar.querySelectorAll('a').forEach((link) => link.addEventListener('click', closeSidebar));
            document.addEventListener('keydown', (event) => {
                if (event.key === 'Escape') closeSidebar();
            });
        }
    </script>
</body>
</html>
