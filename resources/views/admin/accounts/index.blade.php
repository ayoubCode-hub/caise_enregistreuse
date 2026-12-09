@extends('layouts.superadmin')

@section('title', 'Comptes système | CaissePro')

@section('content')
<div class="mx-auto max-w-[1480px] space-y-6 px-4 py-6 sm:px-6 lg:px-8 lg:py-9">
    <header class="flex flex-col gap-5 rounded-2xl border border-slate-200/80 bg-white p-6 shadow-sm sm:flex-row sm:items-center sm:justify-between sm:p-8">
        <div>
            <p class="mb-2 text-xs font-bold uppercase tracking-[0.16em] text-blue-700">{{ __('Administration de la plateforme') }}</p>
            <h1 class="text-2xl font-bold tracking-tight text-slate-900 sm:text-3xl">{{ __('Superviseurs et administrateurs') }}</h1>
            <p class="mt-2 max-w-2xl text-sm leading-6 text-slate-500">{{ __('Gérez les comptes qui administrent et supervisent la plateforme CaissePro.') }}</p>
        </div>
        <a href="{{ route('admin.utilisateurs.index') }}" class="inline-flex shrink-0 items-center justify-center gap-2 rounded-xl bg-blue-700 px-5 py-3 text-sm font-semibold text-white shadow-sm transition hover:bg-blue-800 focus:outline-none focus:ring-2 focus:ring-blue-600 focus:ring-offset-2">
            <svg aria-hidden="true" class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 21v-2a4 4 0 0 0-4-4H8a4 4 0 0 0-4 4v2m16 0v-2a4 4 0 0 0-3-3.87M15 3.13a4 4 0 0 1 0 7.75M12 7a4 4 0 1 1-8 0 4 4 0 0 1 8 0Z"/></svg>
            {{ __('Gérer les comptes système') }}
        </a>
    </header>

    <section aria-labelledby="system-accounts-heading" class="overflow-hidden rounded-2xl border border-slate-200/80 bg-white shadow-sm">
        <div class="flex flex-col gap-4 border-b border-slate-100 px-5 py-5 sm:flex-row sm:items-end sm:justify-between sm:px-6">
            <div>
                <h2 id="system-accounts-heading" class="text-base font-bold text-slate-900">{{ __('Comptes de la plateforme') }}</h2>
                <p class="mt-1 text-sm text-slate-500">{{ number_format($accounts->total(), 0, ',', ' ') }} compte(s) système</p>
            </div>
            <form method="GET" action="{{ route('admin.accounts.index') }}" class="flex w-full flex-col gap-2 sm:w-auto sm:flex-row">
                <label for="q" class="sr-only">{{ __('Rechercher un compte système') }}</label>
                <input id="q" name="q" type="search" value="{{ $search }}" placeholder="{{ __('Nom ou adresse e-mail') }}" class="w-full rounded-xl border border-slate-300 bg-white px-3.5 py-2.5 text-sm shadow-sm focus:border-blue-500 focus:outline-none focus:ring-4 focus:ring-blue-500/10 sm:w-72">
                <button type="submit" class="inline-flex items-center justify-center gap-2 rounded-xl border border-slate-300 bg-white px-4 py-2.5 text-sm font-semibold text-slate-700 transition hover:bg-slate-50 focus:outline-none focus:ring-2 focus:ring-blue-600">
                    <svg aria-hidden="true" class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor"><circle cx="11" cy="11" r="7" stroke-width="2"/><path stroke-linecap="round" stroke-width="2" d="m20 20-4-4"/></svg>
                    {{ __('Rechercher') }}
                </button>
                @if($search !== '')
                    <a href="{{ route('admin.accounts.index') }}" class="inline-flex items-center justify-center rounded-xl px-3 py-2.5 text-sm font-semibold text-slate-500 transition hover:bg-slate-100 hover:text-slate-800">{{ __('Effacer') }}</a>
                @endif
            </form>
        </div>

        <div class="overflow-x-auto">
            <table class="min-w-full divide-y divide-slate-100">
                <thead class="bg-slate-50/80">
                    <tr>
                        <th scope="col" class="px-5 py-3 text-left text-xs font-semibold uppercase tracking-wide text-slate-500 sm:px-6">{{ __('Compte') }}</th>
                        <th scope="col" class="px-5 py-3 text-left text-xs font-semibold uppercase tracking-wide text-slate-500 sm:px-6">{{ __('Rôle système') }}</th>
                        <th scope="col" class="px-5 py-3 text-left text-xs font-semibold uppercase tracking-wide text-slate-500 sm:px-6">{{ __('Statut') }}</th>
                        <th scope="col" class="px-5 py-3 text-left text-xs font-semibold uppercase tracking-wide text-slate-500 sm:px-6">{{ __('Créé le') }}</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                    @forelse($accounts as $account)
                        @php
                            $roleLabel = match ($account->role) {
                                'super_admin' => 'Super administrateur',
                                'superviseur' => 'Superviseur',
                                'admin_systeme' => 'Administrateur système',
                                'administrateur' => 'Administrateur',
                                default => str_replace('_', ' ', ucfirst($account->role)),
                            };
                            $roleBadge = match ($account->role) {
                                'super_admin' => 'bg-violet-50 text-violet-700 ring-violet-600/20',
                                'superviseur' => 'bg-blue-50 text-blue-700 ring-blue-600/20',
                                default => 'bg-indigo-50 text-indigo-700 ring-indigo-600/20',
                            };
                        @endphp
                        <tr class="transition hover:bg-slate-50/70">
                            <td class="whitespace-nowrap px-5 py-4 sm:px-6">
                                <div class="flex items-center gap-3">
                                    <span class="flex h-10 w-10 shrink-0 items-center justify-center rounded-xl bg-slate-100 text-slate-600">
                                        <svg aria-hidden="true" class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M16 21v-2a4 4 0 0 0-4-4H8a4 4 0 0 0-4 4v2m16 0v-2a4 4 0 0 0-3-3.87M15 3.13a4 4 0 0 1 0 7.75M12 7a4 4 0 1 1-8 0 4 4 0 0 1 8 0Z"/></svg>
                                    </span>
                                    <span>
                                        <span class="block text-sm font-semibold text-slate-800">{{ $account->name }}</span>
                                        <span class="mt-0.5 block text-xs text-slate-500">{{ $account->email }}</span>
                                    </span>
                                </div>
                            </td>
                            <td class="whitespace-nowrap px-5 py-4 sm:px-6">
                                <span class="inline-flex rounded-full px-2.5 py-1 text-xs font-semibold ring-1 ring-inset {{ $roleBadge }}">{{ $roleLabel }}</span>
                            </td>
                            <td class="whitespace-nowrap px-5 py-4 sm:px-6">
                                <span class="inline-flex items-center gap-1.5 rounded-full px-2.5 py-1 text-xs font-semibold {{ $account->is_active ? 'bg-emerald-50 text-emerald-700' : 'bg-rose-50 text-rose-700' }}">
                                    <span class="h-1.5 w-1.5 rounded-full {{ $account->is_active ? 'bg-emerald-500' : 'bg-rose-500' }}"></span>
                                    {{ $account->is_active ? 'Actif' : 'Désactivé' }}
                                </span>
                            </td>
                            <td class="whitespace-nowrap px-5 py-4 text-sm text-slate-500 sm:px-6">{{ $account->created_at?->format('d/m/Y') ?? '—' }}</td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="4" class="px-6 py-16 text-center">
                                <span class="mx-auto mb-4 flex h-14 w-14 items-center justify-center rounded-2xl bg-slate-100 text-slate-400">
                                    <svg aria-hidden="true" class="h-7 w-7" viewBox="0 0 24 24" fill="none" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M16 21v-2a4 4 0 0 0-4-4H8a4 4 0 0 0-4 4v2m16 0v-2a4 4 0 0 0-3-3.87M15 3.13a4 4 0 0 1 0 7.75"/></svg>
                                </span>
                                <p class="text-sm font-semibold text-slate-800">{{ __('Aucun compte système trouvé') }}</p>
                                <p class="mt-1 text-sm text-slate-500">{{ $search !== '' ? 'Essayez une autre recherche.' : 'Les comptes de supervision apparaîtront ici.' }}</p>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        @if($accounts->hasPages())
            <div class="border-t border-slate-100 px-5 py-4 sm:px-6">{{ $accounts->links() }}</div>
        @endif
    </section>
</div>
@endsection
