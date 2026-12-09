@extends('layouts.app')

@section('title', __('Invoice list'))

@section('content')
<div class="mb-6 flex flex-col gap-3 sm:flex-row sm:items-center sm:justify-between">
    <h1 class="text-2xl font-bold text-gray-800 sm:text-3xl">{{ __('Liste des Factures') }}</h1>
    <form method="GET" action="{{ route('factures.index') }}" class="flex flex-col gap-2 sm:flex-row">
        <label for="invoice-search" class="sr-only">{{ __('Rechercher par numéro, client ou statut') }}</label>
        <input id="invoice-search" type="search" name="q" value="{{ request('q') }}" placeholder="{{ __('N° facture, client, email, statut...') }}" class="w-full rounded-lg border border-gray-300 px-4 py-2 sm:w-72">
        <label for="invoice-per-page" class="sr-only">{{ __('Factures par page') }}</label>
        <select id="invoice-per-page" name="per_page" class="rounded-lg border border-gray-300 px-3 py-2">
            @foreach([10, 25, 50, 100] as $pageSize)
                <option value="{{ $pageSize }}" @selected((int) request('per_page', 10) === $pageSize)>{{ $pageSize }} {{ __('/ page') }}</option>
            @endforeach
        </select>
        <button type="submit" class="rounded-lg bg-blue-600 px-4 py-2 font-medium text-white hover:bg-blue-700">{{ __('Rechercher') }}</button>
    </form>
    @if(auth()->user()->isGerant() || auth()->user()->isAdministrateur())
    <a href="{{ route('factures.create') }}" class="flex items-center gap-2 self-start rounded-lg bg-blue-600 px-4 py-2 font-medium text-white transition-colors hover:bg-blue-700 sm:self-auto">
        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"></path>
        </svg>
        {{ __('Nouvelle Facture') }}
    </a>
    @endif
</div>

<div class="bg-white rounded-xl shadow-md overflow-hidden">
    <div class="overflow-x-auto">
        <table class="min-w-full divide-y divide-gray-200">
            <thead class="bg-gray-50">
                <tr>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">{{ __('Numéro') }}</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">{{ __('Client') }}</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">{{ __('Date') }}</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">{{ __('Montant Total') }}</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">{{ __('Statut') }}</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">{{ __('Actions') }}</th>
                </tr>
            </thead>
            <tbody class="bg-white divide-y divide-gray-200">
                @forelse($factures as $facture)
                    <tr class="hover:bg-gray-50 transition-colors">
                        <td class="px-6 py-4 whitespace-nowrap">
                            <div class="text-sm font-medium text-gray-900">{{ $facture->numero_facture }}</div>
                        </td>
                        <td class="px-6 py-4 whitespace-nowrap">
                            <div class="text-sm text-gray-500">{{ $facture->client_nom ?? 'Client anonyme' }}</div>
                        </td>
                        <td class="px-6 py-4 whitespace-nowrap">
                            <div class="text-sm text-gray-500">{{ $facture->created_at->format('d/m/Y H:i') }}</div>
                        </td>
                        <td class="px-6 py-4 whitespace-nowrap">
                            <div class="text-sm font-semibold text-blue-600">{{ number_format($facture->montant_total, 2) }} DH</div>
                        </td>
                        <td class="px-6 py-4 whitespace-nowrap">
                            <span class="px-2 py-1 inline-flex text-xs leading-5 font-semibold rounded-full bg-{{ $facture->statut === 'payee' ? 'green' : ($facture->statut === 'annulee' ? 'red' : 'yellow') }}-100 text-{{ $facture->statut === 'payee' ? 'green' : ($facture->statut === 'annulee' ? 'red' : 'yellow') }}-800">
                                {{ ucfirst($facture->statut) }}
                            </span>
                        </td>
                        <td class="px-6 py-4 whitespace-nowrap text-sm font-medium">
                            <div class="flex items-center gap-1">
                            <a href="{{ route('factures.show', $facture->id) }}" aria-label="{{ __('Voir la facture') }}" title="{{ __('Voir') }}" class="inline-flex h-9 w-9 items-center justify-center rounded text-blue-600 hover:bg-blue-50 hover:text-blue-900 transition-colors">
                                <svg aria-hidden="true" class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.25 12s3.5-6 9.75-6 9.75 6 9.75 6-3.5 6-9.75 6S2.25 12 2.25 12Z"></path><circle cx="12" cy="12" r="2.5" stroke-width="2"></circle></svg>
                            </a>
                            @if((auth()->user()->isGerant() || auth()->user()->isAdministrateur()) && $facture->statut !== 'annulee')
                            <a href="{{ route('factures.edit', $facture->id) }}" aria-label="{{ __('Modifier la facture') }}" title="{{ __('Modifier') }}" class="inline-flex h-9 w-9 items-center justify-center rounded text-yellow-600 hover:bg-yellow-50 hover:text-yellow-900 transition-colors">
                                <svg aria-hidden="true" class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="m16.862 4.487 2.651 2.651M4.5 19.5l4.3-.9L19.5 7.9a1.875 1.875 0 0 0-2.65-2.65L6.15 15.95l-.9 3.55Z"></path></svg>
                            </a>
                            @endif
                            @if((auth()->user()->isGerant() || auth()->user()->isAdministrateur()) && $facture->statut === 'en_attente')
                            <form action="{{ route('factures.destroy', $facture->id) }}" method="POST" class="inline">
                                @csrf
                                @method('DELETE')
                                <button type="submit" aria-label="{{ __('Supprimer la facture') }}" title="{{ __('Supprimer') }}" class="inline-flex h-9 w-9 items-center justify-center rounded text-red-600 hover:bg-red-50 hover:text-red-900 transition-colors" onclick="return confirm('Êtes-vous sûr?')">
                                    <svg aria-hidden="true" class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 7h12m-10 0V5h8v2m-9 0 1 13h8l1-13M10 11v5m4-5v5"></path></svg>
                                </button>
                            </form>
                            @endif
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="6" class="px-6 py-4 text-center text-gray-500">{{ __('Aucune facture trouvée') }}</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
    <div class="flex flex-col gap-3 border-t border-gray-200 px-6 py-3 sm:flex-row sm:items-center sm:justify-between">
        <p class="text-sm text-gray-600">{{ $factures->total() }} facture(s) — {{ $factures->firstItem() ?? 0 }} à {{ $factures->lastItem() ?? 0 }}</p>
        {{ $factures->links() }}
    </div>
</div>
@endsection