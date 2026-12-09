@extends('layouts.app')

@section('title', __('Supplier orders'))

@section('page-title', __('Supplier orders'))
@section('page-description', __('Manage your supplier orders'))

@section('content')
<div class="bg-white rounded-xl shadow-sm">
    <div class="p-6 border-b border-gray-200">
        <div class="flex items-center justify-between">
            <div class="flex flex-col gap-3 sm:flex-row sm:items-center sm:gap-4">
                <h2 class="text-lg font-semibold text-gray-800">{{ __('Liste des commandes') }}</h2>
                <form method="GET" action="{{ route('commandes.index') }}" class="flex flex-col gap-2 sm:flex-row">
                    <label for="order-search" class="sr-only">{{ __('Rechercher par numéro, fournisseur ou statut') }}</label>
                    <input id="order-search" type="search" name="q" value="{{ request('q') }}" placeholder="{{ __('N° commande, fournisseur, statut...') }}" class="w-full rounded-lg border border-gray-300 px-4 py-2 sm:w-64">
                    <label for="order-per-page" class="sr-only">{{ __('Commandes par page') }}</label>
                    <select id="order-per-page" name="per_page" class="rounded-lg border border-gray-300 px-3 py-2">
                        @foreach([10, 25, 50, 100] as $pageSize)
                            <option value="{{ $pageSize }}" @selected((int) request('per_page', 10) === $pageSize)>{{ $pageSize }} {{ __('/ page') }}</option>
                        @endforeach
                    </select>
                    <button type="submit" class="rounded-lg bg-blue-600 px-4 py-2 font-medium text-white hover:bg-blue-700">{{ __('Rechercher') }}</button>
                </form>
            </div>
            <a href="{{ route('commandes.create') }}" class="bg-green-600 hover:bg-green-700 text-white px-4 py-2 rounded-lg font-medium flex items-center space-x-2 transition-colors">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6v6m0 0v6m0-6h6m-6 0H6"></path>
                </svg>
                <span>{{ __('Nouvelle commande') }}</span>
            </a>
        </div>
    </div>

    <div class="overflow-x-auto">
        <table class="w-full">
            <thead class="bg-gray-50">
                <tr>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">{{ __('N° Commande') }}</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">{{ __('Fournisseur') }}</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">{{ __('Date') }}</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">{{ __('Montant') }}</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">{{ __('Statut') }}</th>
                    <th class="px-6 py-3 text-right text-xs font-medium text-gray-500 uppercase tracking-wider">{{ __('Actions') }}</th>
                </tr>
            </thead>
            <tbody class="bg-white divide-y divide-gray-200">
                @foreach($commandes as $commande)
                    <tr class="hover:bg-gray-50">
                        <td class="px-6 py-4 whitespace-nowrap text-sm font-medium text-gray-900">
                            {{ $commande->numero_commande }}
                        </td>
                        <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">
                            {{ $commande->fournisseur->nom }}
                        </td>
                        <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">
                            {{ $commande->date_commande ? $commande->date_commande->format('d/m/Y') : '-' }}
                        </td>
                        <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">
                            {{ number_format($commande->montant_total, 2) }} DH
                        </td>
                        <td class="px-6 py-4 whitespace-nowrap">
                            @switch($commande->statut)
                                @case('en_attente')
                                    <span class="px-2 py-1 inline-flex text-xs leading-5 font-semibold rounded-full bg-yellow-100 text-yellow-800">
                                        {{ __('En attente') }}
                                    </span>
                                    @break
                                @case('confirmee')
                                    <span class="px-2 py-1 inline-flex text-xs leading-5 font-semibold rounded-full bg-blue-100 text-blue-800">
                                        {{ __('Confirmée') }}
                                    </span>
                                    @break
                                @case('recue')
                                    <span class="px-2 py-1 inline-flex text-xs leading-5 font-semibold rounded-full bg-green-100 text-green-800">
                                        {{ __('Reçue') }}
                                    </span>
                                    @break
                                @case('annulee')
                                    <span class="px-2 py-1 inline-flex text-xs leading-5 font-semibold rounded-full bg-red-100 text-red-800">
                                        {{ __('Annulée') }}
                                    </span>
                                    @break
                            @endswitch
                        </td>
                        <td class="px-6 py-4 whitespace-nowrap text-right text-sm font-medium">
                            <div class="flex items-center justify-end space-x-2">
                                <a href="{{ route('commandes.show', $commande) }}" aria-label="{{ __('Voir la commande') }}" title="{{ __('Voir') }}" class="inline-flex h-9 w-9 items-center justify-center rounded text-blue-600 hover:bg-blue-50 hover:text-blue-900">
                                    <svg aria-hidden="true" class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.25 12s3.5-6 9.75-6 9.75 6 9.75 6-3.5 6-9.75 6S2.25 12 2.25 12Z"></path><circle cx="12" cy="12" r="2.5" stroke-width="2"></circle></svg>
                                </a>
                                @if($commande->statut === 'en_attente')
                                    <form method="POST" action="{{ route('commandes.confirmer', $commande) }}" class="inline">
                                        @csrf
                                        <button type="submit" class="text-green-600 hover:text-green-900">{{ __('Confirmer') }}</button>
                                    </form>
                                @endif
                                @if($commande->statut === 'confirmee')
                                    <form method="POST" action="{{ route('commandes.recevoir', $commande) }}" class="inline">
                                        @csrf
                                        <button type="submit" class="text-blue-600 hover:text-blue-900">{{ __('Recevoir') }}</button>
                                    </form>
                                @endif
                                @if(in_array($commande->statut, ['en_attente', 'confirmee']))
                                    <form method="POST" action="{{ route('commandes.annuler', $commande) }}" class="inline">
                                        @csrf
                                        <button type="submit" class="text-red-600 hover:text-red-900">{{ __('Annuler') }}</button>
                                    </form>
                                @endif
                            </div>
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>

    <div class="flex flex-col gap-3 border-t border-gray-200 px-6 py-3 sm:flex-row sm:items-center sm:justify-between">
        <p class="text-sm text-gray-600">{{ $commandes->total() }} commande(s) — {{ $commandes->firstItem() ?? 0 }} à {{ $commandes->lastItem() ?? 0 }}</p>
        {{ $commandes->links() }}
    </div>

    @if($commandes->total() === 0)
        <div class="p-12 text-center">
            <svg class="w-16 h-16 mx-auto text-gray-300 mb-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2"></path>
            </svg>
            <p class="text-gray-500">{{ __('Aucune commande') }}</p>
            <a href="{{ route('commandes.create') }}" class="mt-4 inline-block bg-green-600 hover:bg-green-700 text-white px-4 py-2 rounded-lg font-medium">
                {{ __('Créer la première commande') }}
            </a>
        </div>
    @endif
</div>
@endsection