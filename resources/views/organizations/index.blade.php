@extends('layouts.superadmin')

@section('title', 'Organisations | CaissePro')

@section('content')
<div class="mx-auto max-w-[1480px] space-y-6 px-4 py-6 sm:px-6 lg:px-8 lg:py-9">
    <header class="flex flex-col gap-5 rounded-2xl border border-slate-200/80 bg-white p-6 shadow-sm sm:flex-row sm:items-center sm:justify-between sm:p-8">
        <div>
            <p class="mb-2 text-xs font-bold uppercase tracking-[0.16em] text-blue-700">{{ __('Gestion de la plateforme') }}</p>
            <h1 class="text-2xl font-bold tracking-tight text-slate-900 sm:text-3xl">{{ $filterDetails['title'] }}</h1>
            <p class="mt-2 max-w-2xl text-sm leading-6 text-slate-500">{{ $filterDetails['description'] }}</p>
        </div>
        <a href="{{ route('admin.organizations.create') }}" class="inline-flex shrink-0 items-center justify-center gap-2 rounded-xl bg-blue-700 px-5 py-3 text-sm font-semibold text-white shadow-sm transition hover:bg-blue-800 focus:outline-none focus:ring-2 focus:ring-blue-600 focus:ring-offset-2">
            <svg aria-hidden="true" class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 5v14m-7-7h14"/></svg>
            {{ __('Nouvelle organisation') }}
        </a>
    </header>

    @if(session('success'))
        <div role="status" class="flex items-start gap-3 rounded-xl border border-emerald-200 bg-emerald-50 px-4 py-3 text-sm text-emerald-800">
            <svg aria-hidden="true" class="mt-0.5 h-5 w-5 shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="m5 12 4 4L19 6"/></svg>
            <p>{{ session('success') }}</p>
        </div>
    @endif

    @if(session('error'))
        <div role="alert" class="flex items-start gap-3 rounded-xl border border-rose-200 bg-rose-50 px-4 py-3 text-sm text-rose-800">
            <svg aria-hidden="true" class="mt-0.5 h-5 w-5 shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v4m0 4h.01M10.3 3.9 2.7 17a2 2 0 0 0 1.7 3h15.2a2 2 0 0 0 1.7-3L13.7 3.9a2 2 0 0 0-3.4 0Z"/></svg>
            <p>{{ session('error') }}</p>
        </div>
    @endif

    {{-- Onglets de filtrage rapide --}}
    <div class="flex flex-wrap items-center gap-2 border-b border-slate-200 pb-3">
        <a href="{{ route('admin.organizations.index', ['filter' => 'all']) }}" class="inline-flex items-center gap-2 rounded-xl px-4 py-2 text-sm font-semibold transition {{ $filter === 'all' ? 'bg-blue-600 text-white' : 'bg-slate-100 text-slate-700 hover:bg-slate-200' }}">
            {{ __('Toutes') }}
        </a>
        <a href="{{ route('admin.organizations.index', ['filter' => 'pending']) }}" class="inline-flex items-center gap-2 rounded-xl px-4 py-2 text-sm font-semibold transition {{ $filter === 'pending' ? 'bg-amber-500 text-white shadow-sm' : 'bg-amber-50 text-amber-800 hover:bg-amber-100' }}">
            En attente de validation
            @if(isset($pendingCount) && $pendingCount > 0)
                <span class="rounded-full bg-white/90 px-2 py-0.5 text-xs font-bold text-amber-900">{{ $pendingCount }}</span>
            @endif
        </a>
        <a href="{{ route('admin.organizations.index', ['filter' => 'trial']) }}" class="inline-flex items-center gap-2 rounded-xl px-4 py-2 text-sm font-semibold transition {{ $filter === 'trial' ? 'bg-blue-600 text-white' : 'bg-slate-100 text-slate-700 hover:bg-slate-200' }}">
            {{ __('Essais gratuits') }}
        </a>
        <a href="{{ route('admin.organizations.index', ['filter' => 'expiring']) }}" class="inline-flex items-center gap-2 rounded-xl px-4 py-2 text-sm font-semibold transition {{ $filter === 'expiring' ? 'bg-blue-600 text-white' : 'bg-slate-100 text-slate-700 hover:bg-slate-200' }}">
            {{ __('Expirant bientôt') }}
        </a>
    </div>

    <section aria-labelledby="organizations-list-heading" class="overflow-hidden rounded-2xl border border-slate-200/80 bg-white shadow-sm">
        <div class="flex flex-col gap-1 border-b border-slate-100 px-5 py-5 sm:flex-row sm:items-end sm:justify-between sm:px-6">
            <div>
                <h2 id="organizations-list-heading" class="text-base font-bold text-slate-900">{{ $filterDetails['title'] }}</h2>
                <p class="mt-1 text-sm text-slate-500">{{ number_format($organizations->total(), 0, ',', ' ') }} résultat(s) · 20 par page</p>
            </div>
            <p class="text-xs font-medium text-slate-400">{{ __('Triées des plus récentes aux plus anciennes') }}</p>
        </div>

        <div class="overflow-x-auto">
            <table class="min-w-full divide-y divide-slate-100">
                <thead class="bg-slate-50/80">
                    <tr>
                        <th scope="col" class="px-5 py-3 text-left text-xs font-semibold uppercase tracking-wide text-slate-500 sm:px-6">{{ __('Organisation') }}</th>
                        <th scope="col" class="px-5 py-3 text-left text-xs font-semibold uppercase tracking-wide text-slate-500 sm:px-6">{{ __('E-mail') }}</th>
                        <th scope="col" class="px-5 py-3 text-left text-xs font-semibold uppercase tracking-wide text-slate-500 sm:px-6">{{ __('Formule') }}</th>
                        <th scope="col" class="px-5 py-3 text-left text-xs font-semibold uppercase tracking-wide text-slate-500 sm:px-6">{{ __('Statut') }}</th>
                        <th scope="col" class="px-5 py-3 text-left text-xs font-semibold uppercase tracking-wide text-slate-500 sm:px-6">{{ __('Utilisateurs') }}</th>
                        <th scope="col" class="px-5 py-3 text-right text-xs font-semibold uppercase tracking-wide text-slate-500 sm:px-6">{{ __('Actions') }}</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                    @forelse($organizations as $organization)
                        @php
                            $planBadge = match ($organization->plan) {
                                'trial' => 'bg-amber-50 text-amber-700 ring-amber-600/20',
                                'starter' => 'bg-blue-50 text-blue-700 ring-blue-600/20',
                                'pro' => 'bg-violet-50 text-violet-700 ring-violet-600/20',
                                default => 'bg-emerald-50 text-emerald-700 ring-emerald-600/20',
                            };
                            $statusBadge = match ($organization->status) {
                                'active' => 'bg-emerald-50 text-emerald-700',
                                'pending' => 'bg-amber-100 text-amber-900 border border-amber-300',
                                'rejected' => 'bg-rose-100 text-rose-800',
                                'suspended' => 'bg-rose-50 text-rose-700',
                                default => 'bg-slate-100 text-slate-600',
                            };
                        @endphp
                        <tr class="transition hover:bg-slate-50/70">
                            <td class="whitespace-nowrap px-5 py-4 sm:px-6">
                                <div class="flex items-center gap-3">
                                    <span class="flex h-10 w-10 shrink-0 items-center justify-center rounded-xl bg-blue-50 text-blue-700 ring-1 ring-inset ring-blue-100">
                                        <svg aria-hidden="true" class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M3 21h18M5 21V7l8-4v18m6 0V11l-6-4"/></svg>
                                    </span>
                                    <div>
                                        <span class="block text-sm font-semibold text-slate-800">{{ $organization->name }}</span>
                                        <span class="mt-0.5 block text-xs text-slate-400">{{ $organization->slug }}</span>
                                        @if($organization->status === 'pending')
                                            <span class="mt-1 inline-block text-[11px] font-medium text-amber-700">{{ __('En attente d\'approbation') }}</span>
                                        @endif
                                    </div>
                                </div>
                            </td>
                            <td class="whitespace-nowrap px-5 py-4 text-sm text-slate-600 sm:px-6">{{ $organization->email }}</td>
                            <td class="whitespace-nowrap px-5 py-4 sm:px-6">
                                <span class="inline-flex rounded-full px-2.5 py-1 text-xs font-semibold ring-1 ring-inset {{ $planBadge }}">{{ ucfirst($organization->plan) }}</span>
                            </td>
                            <td class="whitespace-nowrap px-5 py-4 sm:px-6">
                                <span class="inline-flex items-center gap-1.5 rounded-full px-2.5 py-1 text-xs font-semibold {{ $statusBadge }}">
                                    <span class="h-1.5 w-1.5 rounded-full {{ $organization->status === 'active' ? 'bg-emerald-500' : ($organization->status === 'pending' ? 'bg-amber-500' : ($organization->status === 'suspended' ? 'bg-rose-500' : 'bg-slate-400')) }}"></span>
                                    {{ $organization->status === 'pending' ? 'En attente' : ucfirst($organization->status) }}
                                </span>
                            </td>
                            <td class="whitespace-nowrap px-5 py-4 text-sm text-slate-600 sm:px-6">
                                <span class="font-semibold text-slate-800">{{ number_format($organization->current_users, 0, ',', ' ') }}</span>
                                <span class="text-slate-400">/ {{ $organization->plan === 'enterprise' ? '∞' : number_format($organization->max_users, 0, ',', ' ') }}</span>
                            </td>
                            <td class="whitespace-nowrap px-5 py-4 text-right sm:px-6">
                                <div class="inline-flex items-center gap-1">
                                    @if($organization->status === 'pending')
                                        <form action="{{ route('admin.organizations.approve', $organization) }}" method="POST" class="inline" onsubmit="return confirm('Valider et activer cette organisation ainsi que son compte administrateur ?')">
                                            @csrf
                                            <button type="submit" class="inline-flex items-center gap-1 rounded-lg bg-emerald-600 px-3 py-1.5 text-xs font-bold text-white shadow-sm transition hover:bg-emerald-700">
                                                <svg aria-hidden="true" class="h-3.5 w-3.5" viewBox="0 0 24 24" fill="none" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="m5 12 4 4L19 6"/></svg>
                                                {{ __('Valider') }}
                                            </button>
                                        </form>
                                        <form action="{{ route('admin.organizations.reject', $organization) }}" method="POST" class="inline" onsubmit="return confirm('Rejeter cette demande d\'organisation ?')">
                                            @csrf
                                            <button type="submit" class="rounded-lg border border-rose-200 px-2.5 py-1.5 text-xs font-semibold text-rose-700 transition hover:bg-rose-50">{{ __('Refuser') }}</button>
                                        </form>
                                    @endif
                                    <a href="{{ route('admin.organizations.show', $organization) }}" class="rounded-lg px-2.5 py-2 text-xs font-semibold text-slate-600 transition hover:bg-slate-100 hover:text-slate-900 focus:outline-none focus:ring-2 focus:ring-blue-600">{{ __('Voir') }}</a>
                                    <a href="{{ route('admin.organizations.edit', $organization) }}" class="rounded-lg px-2.5 py-2 text-xs font-semibold text-blue-700 transition hover:bg-blue-50 hover:text-blue-900 focus:outline-none focus:ring-2 focus:ring-blue-600">{{ __('Modifier') }}</a>
                                    <form action="{{ route('admin.organizations.destroy', $organization) }}" method="POST" class="inline" onsubmit="return confirm('Supprimer définitivement cette organisation et toutes ses données, même si son abonnement est actif ? Cette action est irréversible.')">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="rounded-lg px-2.5 py-2 text-xs font-semibold text-rose-700 transition hover:bg-rose-50 focus:outline-none focus:ring-2 focus:ring-rose-600">{{ __('Supprimer') }}</button>
                                    </form>
                                    @if($organization->status === 'active')
                                        <form action="{{ route('admin.organizations.suspend', $organization) }}" method="POST" class="inline-flex items-center gap-1">
                                            @csrf
                                            <input type="text" name="suspension_reason" maxlength="500" placeholder="{{ __('Motif (optionnel)') }}" class="w-32 rounded border border-slate-300 px-2 py-1.5 text-xs">
                                            <button type="submit" class="rounded-lg px-2.5 py-2 text-xs font-semibold text-rose-700 transition hover:bg-rose-50 focus:outline-none focus:ring-2 focus:ring-rose-600">{{ __('Suspendre') }}</button>
                                        </form>
                                    @elseif($organization->status === 'suspended')
                                        <form action="{{ route('admin.organizations.activate', $organization) }}" method="POST" class="inline">
                                            @csrf
                                            <button type="submit" class="rounded-lg px-2.5 py-2 text-xs font-semibold text-emerald-700 transition hover:bg-emerald-50 focus:outline-none focus:ring-2 focus:ring-emerald-600">{{ __('Activer') }}</button>
                                        </form>
                                    @endif
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="px-6 py-16 text-center">
                                <span class="mx-auto mb-4 flex h-14 w-14 items-center justify-center rounded-2xl bg-slate-100 text-slate-400">
                                    <svg aria-hidden="true" class="h-7 w-7" viewBox="0 0 24 24" fill="none" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.7" d="M3 21h18M5 21V7l8-4v18m6 0V11l-6-4"/></svg>
                                </span>
                                <p class="text-sm font-semibold text-slate-800">{{ __('Aucune organisation pour le moment') }}</p>
                                <p class="mt-1 text-sm text-slate-500">{{ __('Créez un espace client pour le voir apparaître ici.') }}</p>
                                <a href="{{ route('admin.organizations.create') }}" class="mt-4 inline-flex items-center gap-2 rounded-lg bg-blue-700 px-4 py-2.5 text-sm font-semibold text-white transition hover:bg-blue-800">{{ __('Créer une organisation') }}</a>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        @if($organizations->hasPages())
            <div class="border-t border-slate-100 px-5 py-4 sm:px-6">{{ $organizations->links() }}</div>
        @endif
    </section>
</div>
@endsection
