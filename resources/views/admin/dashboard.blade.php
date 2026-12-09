@extends('layouts.superadmin')

@section('title', 'Supervision de la plateforme | CaissePro')

@section('content')
<div class="mx-auto max-w-[1480px] space-y-9 px-4 py-6 sm:px-6 lg:px-8 lg:py-9">
    <header class="relative isolate overflow-hidden rounded-[1.75rem] bg-gradient-to-br from-slate-950 via-blue-950 to-indigo-900 px-6 py-8 text-white shadow-xl shadow-blue-950/10 ring-1 ring-white/10 sm:px-8 sm:py-10">
        <div class="pointer-events-none absolute -right-12 -top-20 h-72 w-72 rounded-full bg-blue-400/15 blur-3xl" aria-hidden="true"></div>
        <div class="pointer-events-none absolute -bottom-24 right-1/3 h-56 w-56 rounded-full bg-indigo-300/15 blur-3xl" aria-hidden="true"></div>
        <div class="pointer-events-none absolute inset-0 -z-10 opacity-[0.08]" aria-hidden="true" style="background-image: radial-gradient(#fff 1px, transparent 1px); background-size: 24px 24px;"></div>
        <div class="relative flex flex-col gap-6 sm:flex-row sm:items-end sm:justify-between">
            <div>
                <p class="mb-3 inline-flex items-center gap-2 rounded-full border border-blue-300/20 bg-white/10 px-3 py-1 text-xs font-semibold uppercase tracking-wider text-blue-100">
                    <span class="h-2 w-2 rounded-full bg-emerald-400"></span>
                    {{ __('Vue d\'ensemble de la plateforme') }}
                </p>
                <h1 class="text-2xl font-bold tracking-tight sm:text-3xl lg:text-4xl">{{ __('Bonjour,') }} {{ auth()->user()->name }}</h1>
                <p class="mt-2 max-w-2xl text-sm text-blue-100/80 sm:text-base">
                    {{ __('Suivez les inscriptions, les abonnements et l\'activité des organisations CaissePro.') }}
                </p>
            </div>
            <div class="flex flex-wrap gap-3">
                <a href="{{ route('admin.accounts.index') }}" class="inline-flex items-center justify-center gap-2 rounded-xl border border-white/20 bg-white/10 px-4 py-3 text-sm font-semibold text-white shadow-sm backdrop-blur transition hover:border-white/30 hover:bg-white/15 focus:outline-none focus:ring-2 focus:ring-white/70">
                    <svg aria-hidden="true" class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M16 21v-2a4 4 0 0 0-4-4H8a4 4 0 0 0-4 4v2m16 0v-2a4 4 0 0 0-3-3.87M15 3.13a4 4 0 0 1 0 7.75M12 7a4 4 0 1 1-8 0 4 4 0 0 1 8 0Z"/>
                    </svg>
                    {{ __('Comptes système') }}
                </a>
                <a href="{{ route('admin.organizations.create') }}" class="inline-flex items-center justify-center gap-2 rounded-xl bg-white px-4 py-3 text-sm font-semibold text-blue-950 shadow-lg shadow-blue-950/20 transition hover:bg-blue-50 focus:outline-none focus:ring-2 focus:ring-white/70">
                    <svg aria-hidden="true" class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 5v14m-7-7h14"/>
                    </svg>
                    {{ __('Nouvelle organisation') }}
                </a>
            </div>
        </div>
    </header>

    <section aria-labelledby="main-statistics-heading">
        <div class="mb-4 flex items-end justify-between gap-4">
            <div>
                <h2 id="main-statistics-heading" class="text-lg font-bold tracking-tight text-slate-900">{{ __('Indicateurs clés') }}</h2>
                <p class="mt-1 text-sm text-slate-500">{{ __('Aperçu de la croissance et des abonnements.') }}</p>
            </div>
            <p class="hidden text-xs font-medium text-slate-400 sm:block">{{ __('Mis à jour') }} {{ now()->format('d/m/Y') }}</p>
        </div>

        <div class="grid grid-cols-1 gap-4 sm:grid-cols-2 xl:grid-cols-4">
            @php
                $primaryStats = [
                    ['label' => 'Organisations', 'value' => $statistics['totalOrganizations'], 'note' => 'Au total', 'icon' => 'building', 'color' => 'blue'],
                    ['label' => 'Nouvelles aujourd’hui', 'value' => $statistics['newOrganizationsToday'], 'note' => 'Inscriptions du jour', 'icon' => 'sparkles', 'color' => 'emerald'],
                    ['label' => 'Nouvelles ce mois-ci', 'value' => $statistics['newOrganizationsThisMonth'], 'note' => 'Depuis le début du mois', 'icon' => 'calendar', 'color' => 'violet'],
                    ['label' => 'Abonnements payants actifs', 'value' => $statistics['activeSubscriptions'], 'note' => 'Comptes en formule payante', 'icon' => 'credit-card', 'color' => 'cyan'],
                ];
                $statColors = [
                    'blue' => ['icon' => 'bg-blue-50 text-blue-700', 'value' => 'text-blue-700'],
                    'emerald' => ['icon' => 'bg-emerald-50 text-emerald-700', 'value' => 'text-emerald-700'],
                    'violet' => ['icon' => 'bg-violet-50 text-violet-700', 'value' => 'text-violet-700'],
                    'cyan' => ['icon' => 'bg-cyan-50 text-cyan-700', 'value' => 'text-cyan-700'],
                ];
            @endphp

            @foreach($primaryStats as $stat)
                <article class="group relative overflow-hidden rounded-2xl border border-slate-200/80 bg-white p-5 shadow-sm transition duration-200 hover:-translate-y-1 hover:border-slate-300 hover:shadow-lg hover:shadow-slate-200/60">
                    <div class="pointer-events-none absolute inset-x-0 top-0 h-1 bg-gradient-to-r from-blue-500/80 to-indigo-400/30 opacity-0 transition group-hover:opacity-100" aria-hidden="true"></div>
                    <div class="flex items-start justify-between gap-3">
                        <div>
                            <p class="text-sm font-medium text-slate-500">{{ $stat['label'] }}</p>
                            <p class="mt-3 text-3xl font-bold tracking-tight text-slate-900">{{ number_format($stat['value'], 0, ',', ' ') }}</p>
                        </div>
                        <span class="flex h-12 w-12 shrink-0 items-center justify-center rounded-2xl {{ $statColors[$stat['color']]['icon'] }} ring-1 ring-inset ring-black/[0.03]">
                            @if($stat['icon'] === 'building')
                                <svg aria-hidden="true" class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M3 21h18M5 21V7l8-4v18m6 0V11l-6-4M9 9v.01M9 12v.01M9 15v.01M9 18v.01"/></svg>
                            @elseif($stat['icon'] === 'sparkles')
                                <svg aria-hidden="true" class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="m12 3 1.9 5.8L20 11l-6.1 2.2L12 19l-2-5.8L4 11l6-2.2L12 3Zm7 12 .9 2.1L22 18l-2.1.9L19 21l-.9-2.1L16 18l2.1-.9L19 15Z"/></svg>
                            @elseif($stat['icon'] === 'calendar')
                                <svg aria-hidden="true" class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M8 3v3m8-3v3M4 9h16M5 5h14a1 1 0 0 1 1 1v13H4V6a1 1 0 0 1 1-1Z"/></svg>
                            @else
                                <svg aria-hidden="true" class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor"><rect x="3" y="5" width="18" height="14" rx="2" stroke-width="1.8"/><path stroke-linecap="round" stroke-width="1.8" d="M3 10h18m-14 5h4"/></svg>
                            @endif
                        </span>
                    </div>
                    <p class="mt-3 text-xs text-slate-400">{{ $stat['note'] }}</p>
                </article>
            @endforeach
        </div>
    </section>

    <section aria-labelledby="subscription-status-heading">
        <div class="mb-4">
            <h2 id="subscription-status-heading" class="text-lg font-bold text-slate-900">{{ __('État des organisations') }}</h2>
            <p class="mt-1 text-sm text-slate-500">{{ __('Repérez rapidement les comptes qui nécessitent un suivi.') }}</p>
        </div>
        <div class="grid grid-cols-1 gap-4 sm:grid-cols-2 xl:grid-cols-4">
            @php
                $statusStats = [
                    ['label' => 'En attente de validation', 'value' => $statistics['pendingOrganizations'] ?? 0, 'color' => 'amber', 'dot' => 'bg-amber-500', 'link' => route('admin.organizations.index', ['filter' => 'pending'])],
                    ['label' => 'Organisations actives', 'value' => $statistics['activeOrganizations'], 'color' => 'emerald', 'dot' => 'bg-emerald-500'],
                    ['label' => 'Essais gratuits en cours', 'value' => $statistics['activeTrials'], 'color' => 'amber', 'dot' => 'bg-amber-500'],
                    ['label' => 'Essais expirés', 'value' => $statistics['expiredTrials'], 'color' => 'orange', 'dot' => 'bg-orange-500'],
                    ['label' => 'Abonnements expirant sous 7 jours', 'value' => $statistics['expiringSubscriptions'], 'color' => 'yellow', 'dot' => 'bg-yellow-500'],
                    ['label' => 'Organisations suspendues', 'value' => $statistics['suspendedOrganizations'], 'color' => 'rose', 'dot' => 'bg-rose-500'],
                    ['label' => 'Comptes système', 'value' => $statistics['globalAccounts'], 'color' => 'slate', 'dot' => 'bg-slate-500'],
                ];
                $statusColors = [
                    'emerald' => 'text-emerald-700',
                    'amber' => 'text-amber-700',
                    'orange' => 'text-orange-700',
                    'yellow' => 'text-yellow-700',
                    'rose' => 'text-rose-700',
                    'slate' => 'text-slate-700',
                ];
            @endphp
            @foreach($statusStats as $stat)
                <article class="flex min-h-24 items-center justify-between gap-4 rounded-2xl border border-slate-200/80 bg-white px-5 py-4 shadow-sm transition hover:border-slate-300 hover:shadow-md">
                    <div class="flex items-center gap-3">
                        <span class="flex h-9 w-9 shrink-0 items-center justify-center rounded-xl bg-slate-50 ring-1 ring-inset ring-slate-100"><span class="h-2.5 w-2.5 rounded-full {{ $stat['dot'] }} shadow-sm"></span></span>
                        @if(isset($stat['link']))
                            <a href="{{ $stat['link'] }}" class="text-sm font-semibold leading-5 text-blue-600 hover:underline">{{ $stat['label'] }}</a>
                        @else
                            <h3 class="text-sm font-medium leading-5 text-slate-600">{{ $stat['label'] }}</h3>
                        @endif
                    </div>
                    <p class="text-2xl font-bold {{ $statusColors[$stat['color']] }}">{{ number_format($stat['value'], 0, ',', ' ') }}</p>
                </article>
            @endforeach
        </div>
    </section>

    <div class="grid grid-cols-1 gap-6 xl:grid-cols-3">
        <section aria-labelledby="plan-distribution-heading" class="rounded-2xl border border-slate-200/80 bg-white p-6 shadow-sm">
            <div class="mb-6">
                <h2 id="plan-distribution-heading" class="text-base font-bold text-slate-900">{{ __('Répartition des formules') }}</h2>
                <p class="mt-1 text-sm text-slate-500">{{ __('Organisations par type d’abonnement.') }}</p>
            </div>
            @php
                $plans = [
                    ['key' => 'trial', 'label' => 'Essai gratuit', 'color' => 'bg-amber-500'],
                    ['key' => 'starter', 'label' => 'Starter', 'color' => 'bg-blue-500'],
                    ['key' => 'pro', 'label' => 'Pro', 'color' => 'bg-violet-500'],
                    ['key' => 'enterprise', 'label' => 'Enterprise', 'color' => 'bg-emerald-500'],
                ];
                $totalPlans = max((int) $planDistribution->sum(), 1);
            @endphp
            <div class="space-y-5">
                @foreach($plans as $plan)
                    @php
                        $planCount = (int) ($planDistribution[$plan['key']] ?? 0);
                        $planPercent = (int) round(($planCount / $totalPlans) * 100);
                    @endphp
                    <div>
                        <div class="mb-2 flex items-center justify-between gap-3 text-sm">
                            <span class="font-medium text-slate-700">{{ $plan['label'] }}</span>
                            <span class="text-slate-500">{{ number_format($planCount, 0, ',', ' ') }} <span class="text-xs text-slate-400">({{ $planPercent }} %)</span></span>
                        </div>
                        <div class="h-2 overflow-hidden rounded-full bg-slate-100" role="progressbar" aria-label="{{ __('Part des organisations') }}" aria-valuenow="{{ $planPercent }}" aria-valuemin="0" aria-valuemax="100">
                            <div class="h-full rounded-full {{ $plan['color'] }}" style="width: {{ $planPercent }}%"></div>
                        </div>
                    </div>
                @endforeach
            </div>
        </section>

        <section aria-labelledby="quick-actions-heading" class="rounded-2xl border border-slate-200/80 bg-white p-6 shadow-sm xl:col-span-2">
            <div class="mb-6">
                <h2 id="quick-actions-heading" class="text-base font-bold text-slate-900">{{ __('Actions rapides') }}</h2>
                <p class="mt-1 text-sm text-slate-500">{{ __('Accédez directement aux outils de supervision.') }}</p>
            </div>
            <div class="grid gap-3 sm:grid-cols-2">
                <a href="{{ route('admin.organizations.index') }}" class="group flex items-center gap-4 rounded-2xl border border-slate-200/80 p-4 transition hover:border-blue-200 hover:bg-blue-50/60 focus:outline-none focus:ring-2 focus:ring-blue-500">
                    <span class="flex h-11 w-11 shrink-0 items-center justify-center rounded-xl bg-blue-50 text-blue-700">
                        <svg aria-hidden="true" class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M3 21h18M5 21V7l8-4v18m6 0V11l-6-4M9 9v.01M9 12v.01M9 15v.01"/></svg>
                    </span>
                    <span><span class="block text-sm font-semibold text-slate-800">{{ __('Organisations') }}</span><span class="mt-1 block text-xs text-slate-500">{{ __('Consulter et gérer les comptes') }}</span></span>
                    <svg aria-hidden="true" class="ml-auto h-4 w-4 text-slate-400 transition group-hover:translate-x-1 group-hover:text-blue-700" viewBox="0 0 24 24" fill="none" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="m9 18 6-6-6-6"/></svg>
                </a>
                <a href="{{ route('admin.organizations.index') }}?filter=trial" class="group flex items-center gap-4 rounded-2xl border border-slate-200/80 p-4 transition hover:border-amber-200 hover:bg-amber-50/60 focus:outline-none focus:ring-2 focus:ring-amber-500">
                    <span class="flex h-11 w-11 shrink-0 items-center justify-center rounded-xl bg-amber-50 text-amber-700">
                        <svg aria-hidden="true" class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor"><circle cx="12" cy="12" r="9" stroke-width="1.8"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M12 7v5l3 2"/></svg>
                    </span>
                    <span><span class="block text-sm font-semibold text-slate-800">{{ __('Essais gratuits') }}</span><span class="mt-1 block text-xs text-slate-500">{{ __('Suivre les périodes d’essai') }}</span></span>
                    <svg aria-hidden="true" class="ml-auto h-4 w-4 text-slate-400 transition group-hover:translate-x-1 group-hover:text-amber-700" viewBox="0 0 24 24" fill="none" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="m9 18 6-6-6-6"/></svg>
                </a>
                <a href="{{ route('admin.accounts.index') }}" class="group flex items-center gap-4 rounded-2xl border border-slate-200/80 p-4 transition hover:border-indigo-200 hover:bg-indigo-50/60 focus:outline-none focus:ring-2 focus:ring-indigo-500">
                    <span class="flex h-11 w-11 shrink-0 items-center justify-center rounded-xl bg-indigo-50 text-indigo-700">
                        <svg aria-hidden="true" class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M16 21v-2a4 4 0 0 0-4-4H8a4 4 0 0 0-4 4v2m16 0v-2a4 4 0 0 0-3-3.87M15 3.13a4 4 0 0 1 0 7.75M12 7a4 4 0 1 1-8 0 4 4 0 0 1 8 0Z"/></svg>
                    </span>
                    <span><span class="block text-sm font-semibold text-slate-800">{{ __('Comptes système') }}</span><span class="mt-1 block text-xs text-slate-500">{{ __('Superviseurs et administrateurs') }}</span></span>
                    <svg aria-hidden="true" class="ml-auto h-4 w-4 text-slate-400 transition group-hover:translate-x-1 group-hover:text-indigo-700" viewBox="0 0 24 24" fill="none" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="m9 18 6-6-6-6"/></svg>
                </a>
                <a href="{{ route('admin.organizations.index') }}?filter=expiring" class="group flex items-center gap-4 rounded-2xl border border-slate-200/80 p-4 transition hover:border-rose-200 hover:bg-rose-50/60 focus:outline-none focus:ring-2 focus:ring-rose-500">
                    <span class="flex h-11 w-11 shrink-0 items-center justify-center rounded-xl bg-rose-50 text-rose-700">
                        <svg aria-hidden="true" class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M12 9v4m0 4h.01M10.3 3.9 2.7 17a2 2 0 0 0 1.7 3h15.2a2 2 0 0 0 1.7-3L13.7 3.9a2 2 0 0 0-3.4 0Z"/></svg>
                    </span>
                    <span><span class="block text-sm font-semibold text-slate-800">{{ __('Échéances proches') }}</span><span class="mt-1 block text-xs text-slate-500">{{ __('Repérer les abonnements à renouveler') }}</span></span>
                    <svg aria-hidden="true" class="ml-auto h-4 w-4 text-slate-400 transition group-hover:translate-x-1 group-hover:text-rose-700" viewBox="0 0 24 24" fill="none" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="m9 18 6-6-6-6"/></svg>
                </a>
            </div>
        </section>
    </div>

    <section aria-labelledby="recent-organizations-heading" class="overflow-hidden rounded-2xl border border-slate-200/80 bg-white shadow-sm">
        <div class="flex flex-col gap-3 border-b border-slate-200 px-5 py-5 sm:flex-row sm:items-center sm:justify-between sm:px-6">
            <div>
                <h2 id="recent-organizations-heading" class="text-base font-bold text-slate-900">{{ __('Organisations récemment inscrites') }}</h2>
                <p class="mt-1 text-sm text-slate-500">{{ __('Les derniers comptes créés sur la plateforme.') }}</p>
            </div>
            <a href="{{ route('admin.organizations.index') }}" class="inline-flex items-center gap-1 text-sm font-semibold text-blue-700 hover:text-blue-900">
                {{ __('Toutes les organisations') }}
                <svg aria-hidden="true" class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="m9 18 6-6-6-6"/></svg>
            </a>
        </div>
        <div class="overflow-x-auto">
            <table class="min-w-full divide-y divide-slate-100">
                <thead class="bg-slate-50/80">
                    <tr>
                        <th scope="col" class="px-5 py-3 text-left text-xs font-semibold uppercase tracking-wide text-slate-500 sm:px-6">{{ __('Organisation') }}</th>
                        <th scope="col" class="px-5 py-3 text-left text-xs font-semibold uppercase tracking-wide text-slate-500 sm:px-6">{{ __('E-mail') }}</th>
                        <th scope="col" class="px-5 py-3 text-left text-xs font-semibold uppercase tracking-wide text-slate-500 sm:px-6">{{ __('Formule') }}</th>
                        <th scope="col" class="px-5 py-3 text-left text-xs font-semibold uppercase tracking-wide text-slate-500 sm:px-6">{{ __('Statut') }}</th>
                        <th scope="col" class="px-5 py-3 text-left text-xs font-semibold uppercase tracking-wide text-slate-500 sm:px-6">{{ __('Inscription') }}</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                    @forelse($recentOrganizations as $organization)
                        <tr class="transition hover:bg-slate-50/70">
                            <td class="whitespace-nowrap px-5 py-4 text-sm font-semibold text-slate-800 sm:px-6">
                                <span class="flex items-center gap-3">
                                    <span class="flex h-9 w-9 shrink-0 items-center justify-center rounded-xl bg-blue-50 text-blue-700 ring-1 ring-inset ring-blue-100">
                                        <svg aria-hidden="true" class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M3 21h18M5 21V7l8-4v18m6 0V11l-6-4"/></svg>
                                    </span>
                                    <span>{{ $organization->name }}</span>
                                </span>
                            </td>
                            <td class="whitespace-nowrap px-5 py-4 text-sm text-slate-500 sm:px-6">{{ $organization->email }}</td>
                            <td class="whitespace-nowrap px-5 py-4 sm:px-6">
                                @php
                                    $planBadge = match ($organization->plan) {
                                        'trial' => 'bg-amber-50 text-amber-700 ring-amber-600/20',
                                        'starter' => 'bg-blue-50 text-blue-700 ring-blue-600/20',
                                        'pro' => 'bg-violet-50 text-violet-700 ring-violet-600/20',
                                        default => 'bg-emerald-50 text-emerald-700 ring-emerald-600/20',
                                    };
                                @endphp
                                <span class="inline-flex rounded-full px-2.5 py-1 text-xs font-semibold ring-1 ring-inset {{ $planBadge }}">{{ ucfirst($organization->plan) }}</span>
                            </td>
                            <td class="whitespace-nowrap px-5 py-4 sm:px-6">
                                <span class="inline-flex items-center gap-1.5 text-xs font-medium {{ $organization->status === 'active' ? 'text-emerald-700' : ($organization->status === 'suspended' ? 'text-rose-700' : 'text-slate-500') }}">
                                    <span class="h-1.5 w-1.5 rounded-full {{ $organization->status === 'active' ? 'bg-emerald-500' : ($organization->status === 'suspended' ? 'bg-rose-500' : 'bg-slate-400') }}"></span>
                                    {{ ucfirst($organization->status) }}
                                </span>
                            </td>
                            <td class="whitespace-nowrap px-5 py-4 text-sm text-slate-500 sm:px-6">{{ $organization->created_at?->format('d/m/Y') }}</td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="px-6 py-14 text-center">
                                <span class="mx-auto mb-3 flex h-12 w-12 items-center justify-center rounded-full bg-slate-100 text-slate-400">
                                    <svg aria-hidden="true" class="h-6 w-6" viewBox="0 0 24 24" fill="none" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.6" d="M3 21h18M5 21V7l8-4v18m6 0V11l-6-4"/></svg>
                                </span>
                                <p class="text-sm font-semibold text-slate-700">{{ __('Aucune organisation pour le moment') }}</p>
                                <p class="mt-1 text-sm text-slate-500">{{ __('Les nouvelles inscriptions apparaîtront ici.') }}</p>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </section>
</div>
@endsection
