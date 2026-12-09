@extends('layouts.app')

@section('title', __('Customer management'))

@section('page-title', __('Customer management'))
@section('page-description', __('Manage your customer records and loyalty'))

@section('content')
<div class="space-y-6">
    <section aria-labelledby="clients-heading" class="overflow-hidden rounded-2xl border border-slate-200/80 bg-white shadow-sm">
        <div class="flex flex-col gap-4 border-b border-slate-100 px-5 py-5 sm:flex-row sm:items-end sm:justify-between sm:px-6">
            <div>
                <h2 id="clients-heading" class="text-base font-bold text-slate-900">{{ __('Clients') }}</h2>
                <p class="mt-1 text-sm text-slate-500">{{ number_format($clients->total(), 0, ',', ' ') }} client(s)</p>
            </div>
            <div class="flex flex-col gap-2 sm:flex-row sm:items-center">
                <form method="GET" action="{{ route('clients.index') }}" class="flex w-full flex-col gap-2 sm:w-auto sm:flex-row">
                    <label for="client-list-search" class="sr-only">{{ __('Rechercher par nom, email, téléphone ou carte fidélité') }}</label>
                    <input id="client-list-search" type="search" name="q" value="{{ request('q') }}" placeholder="{{ __('Nom, email, téléphone, carte fidélité...') }}" class="w-full rounded-xl border border-slate-300 bg-white px-3.5 py-2.5 text-sm shadow-sm focus:border-blue-500 focus:outline-none focus:ring-4 focus:ring-blue-500/10 sm:w-64">
                    <label for="client-per-page" class="sr-only">{{ __('Clients par page') }}</label>
                    <select id="client-per-page" name="per_page" class="rounded-xl border border-slate-300 bg-white px-3.5 py-2.5 text-sm shadow-sm focus:border-blue-500 focus:outline-none focus:ring-4 focus:ring-blue-500/10">
                        @foreach([10, 25, 50, 100] as $pageSize)
                            <option value="{{ $pageSize }}" @selected((int) request('per_page', 10) === $pageSize)>{{ $pageSize }} {{ __('/ page') }}</option>
                        @endforeach
                    </select>
                    <button type="submit" class="inline-flex items-center justify-center gap-2 rounded-xl border border-slate-300 bg-white px-4 py-2.5 text-sm font-semibold text-slate-700 transition hover:bg-slate-50 focus:outline-none focus:ring-2 focus:ring-blue-600">
                        <svg aria-hidden="true" class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor"><circle cx="11" cy="11" r="7" stroke-width="2"/><path stroke-linecap="round" stroke-width="2" d="m20 20-4-4"/></svg>
                        {{ __('Rechercher') }}
                    </button>
                </form>
                <a href="{{ route('clients.create') }}" class="inline-flex shrink-0 items-center justify-center gap-2 rounded-xl bg-blue-700 px-5 py-3 text-sm font-semibold text-white shadow-sm transition hover:bg-blue-800 focus:outline-none focus:ring-2 focus:ring-blue-600 focus:ring-offset-2">
                    <svg aria-hidden="true" class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6v6m0 0v6m0-6h6m-6 0H6"/></svg>
                    {{ __('Ajouter un client') }}
                </a>
            </div>
        </div>

        <div class="overflow-x-auto">
            <table class="min-w-full divide-y divide-slate-100">
                <thead class="bg-slate-50/80">
                    <tr>
                        <th scope="col" class="px-5 py-3 text-start text-xs font-semibold uppercase tracking-wide text-slate-500 sm:px-6">{{ __('Client') }}</th>
                        <th scope="col" class="px-5 py-3 text-start text-xs font-semibold uppercase tracking-wide text-slate-500 sm:px-6">{{ __('Contact') }}</th>
                        <th scope="col" class="px-5 py-3 text-start text-xs font-semibold uppercase tracking-wide text-slate-500 sm:px-6">{{ __('Points fidélité') }}</th>
                        <th scope="col" class="px-5 py-3 text-start text-xs font-semibold uppercase tracking-wide text-slate-500 sm:px-6">{{ __('Crédit') }}</th>
                        <th scope="col" class="px-5 py-3 text-start text-xs font-semibold uppercase tracking-wide text-slate-500 sm:px-6">{{ __('Carte fidélité') }}</th>
                        <th scope="col" class="px-5 py-3 text-start text-xs font-semibold uppercase tracking-wide text-slate-500 sm:px-6">{{ __('Statut') }}</th>
                        <th scope="col" class="px-5 py-3 text-end text-xs font-semibold uppercase tracking-wide text-slate-500 sm:px-6">{{ __('Actions') }}</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                    @forelse($clients as $client)
                        <tr class="transition hover:bg-slate-50/70">
                            <td class="whitespace-nowrap px-5 py-4 sm:px-6">
                                <div class="flex items-center gap-3">
                                    <span class="flex h-10 w-10 shrink-0 items-center justify-center rounded-xl bg-violet-50 text-violet-600">
                                        <svg aria-hidden="true" class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M16 7a4 4 0 1 1-8 0 4 4 0 0 1 8 0Zm-8 14a7 7 0 0 1 14 0"/></svg>
                                    </span>
                                    <span>
                                        <span class="block text-sm font-semibold text-slate-800">{{ $client->nom }}</span>
                                        <span class="mt-0.5 block text-xs text-slate-500">{{ $client->adresse ?? __('Adresse non renseignée') }}</span>
                                    </span>
                                </div>
                            </td>
                            <td class="whitespace-nowrap px-5 py-4 sm:px-6">
                                <span class="block text-sm font-medium text-slate-800">{{ $client->email ?? '—' }}</span>
                                <span class="mt-0.5 block text-xs text-slate-500">{{ $client->telephone ?? '—' }}</span>
                            </td>
                            <td class="whitespace-nowrap px-5 py-4 sm:px-6">
                                <span class="inline-flex rounded-full bg-violet-50 px-2.5 py-1 text-xs font-semibold text-violet-700 ring-1 ring-inset ring-violet-600/20">
                                    {{ $client->points_fidelite }} {{ __('pts') }}
                                </span>
                            </td>
                            <td class="whitespace-nowrap px-5 py-4 text-sm font-semibold text-slate-800 sm:px-6">
                                {{ number_format($client->credit, 2) }} DH
                            </td>
                            <td class="whitespace-nowrap px-5 py-4 text-sm text-slate-500 sm:px-6">
                                {{ $client->numero_carte_fidelite ?? '—' }}
                            </td>
                            <td class="whitespace-nowrap px-5 py-4 sm:px-6">
                                <span class="inline-flex items-center gap-1.5 rounded-full px-2.5 py-1 text-xs font-semibold {{ $client->is_active ? 'bg-emerald-50 text-emerald-700' : 'bg-rose-50 text-rose-700' }}">
                                    <span class="h-1.5 w-1.5 rounded-full {{ $client->is_active ? 'bg-emerald-500' : 'bg-rose-500' }}"></span>
                                    {{ $client->is_active ? __('Actif') : __('Inactif') }}
                                </span>
                            </td>
                            <td class="whitespace-nowrap px-5 py-4 text-end text-sm font-medium sm:px-6">
                                <div class="flex items-center justify-end gap-1">
                                    <a href="{{ route('clients.show', $client) }}" aria-label="{{ __('Voir le client') }}" title="{{ __('Voir') }}" class="inline-flex h-9 w-9 items-center justify-center rounded-lg text-slate-500 transition hover:bg-slate-100 hover:text-slate-800">
                                        <svg aria-hidden="true" class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M2.25 12s3.5-6 9.75-6 9.75 6 9.75 6-3.5 6-9.75 6S2.25 12 2.25 12Z"/><circle cx="12" cy="12" r="2.5" stroke-width="2"/></svg>
                                    </a>
                                    <a href="{{ route('clients.edit', $client) }}" aria-label="{{ __('Modifier le client') }}" title="{{ __('Modifier') }}" class="inline-flex h-9 w-9 items-center justify-center rounded-lg text-slate-500 transition hover:bg-slate-100 hover:text-slate-800">
                                        <svg aria-hidden="true" class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="m16.862 4.487 2.651 2.651M4.5 19.5l4.3-.9L19.5 7.9a1.875 1.875 0 0 0-2.65-2.65L6.15 15.95l-.9 3.55Z"/></svg>
                                    </a>
                                    <form action="{{ route('clients.destroy', $client) }}" method="POST" class="inline">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" aria-label="{{ __('Supprimer le client') }}" title="{{ __('Supprimer') }}" class="inline-flex h-9 w-9 items-center justify-center rounded-lg text-rose-600 transition hover:bg-rose-50 hover:text-rose-800" onclick="return confirm(@json(__('Êtes-vous sûr de vouloir supprimer ce client?')))">
                                            <svg aria-hidden="true" class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M6 7h12m-10 0V5h8v2m-9 0 1 13h8l1-13M10 11v5m4-5v5"/></svg>
                                        </button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="px-6 py-16 text-center">
                                <span class="mx-auto mb-4 flex h-14 w-14 items-center justify-center rounded-2xl bg-slate-100 text-slate-400">
                                    <svg aria-hidden="true" class="h-7 w-7" viewBox="0 0 24 24" fill="none" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M16 21v-2a4 4 0 0 0-4-4H8a4 4 0 0 0-4 4v2m16 0v-2a4 4 0 0 0-3-3.87M15 3.13a4 4 0 0 1 0 7.75M12 7a4 4 0 1 1-8 0 4 4 0 0 1 8 0Z"/></svg>
                                </span>
                                <p class="text-sm font-semibold text-slate-800">{{ __('Aucun client trouvé') }}</p>
                                <p class="mt-1 text-sm text-slate-500">{{ __('Ajoutez votre premier client pour commencer.') }}</p>
                                <a href="{{ route('clients.create') }}" class="mt-4 inline-flex items-center justify-center gap-2 rounded-xl bg-blue-700 px-5 py-3 text-sm font-semibold text-white shadow-sm transition hover:bg-blue-800">
                                    {{ __('Ajouter le premier client') }}
                                </a>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        @if($clients->hasPages())
            <div class="flex flex-col gap-3 border-t border-slate-100 px-5 py-4 sm:flex-row sm:items-center sm:justify-between sm:px-6">
                <p class="text-sm text-slate-500">{{ $clients->total() }} client(s) — {{ $clients->firstItem() ?? 0 }} à {{ $clients->lastItem() ?? 0 }}</p>
                {{ $clients->links() }}
            </div>
        @endif
    </section>
</div>
@endsection
