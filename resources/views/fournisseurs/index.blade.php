@extends('layouts.app')

@section('title', __('Supplier management'))

@section('page-title', __('Supplier management'))
@section('page-description', __('Manage your suppliers and their orders'))

@section('content')
<div class="bg-white rounded-xl shadow-sm">
    <div class="p-6 border-b border-gray-200">
        <div class="flex flex-col gap-3 sm:flex-row sm:items-center sm:justify-between">
            <form method="GET" action="{{ route('fournisseurs.index') }}" class="flex w-full flex-col gap-2 sm:w-auto sm:flex-row">
                <label for="supplier-list-search" class="sr-only">{{ __('Rechercher par nom, contact, téléphone ou email') }}</label>
                <input id="supplier-list-search" type="search" name="q" value="{{ request('q') }}" placeholder="{{ __('Nom, contact, téléphone, email...') }}" class="w-full rounded-lg border border-gray-300 px-4 py-2 focus:border-transparent focus:ring-2 focus:ring-blue-500 sm:w-72">
                <label for="supplier-per-page" class="sr-only">{{ __('Fournisseurs par page') }}</label>
                <select id="supplier-per-page" name="per_page" class="rounded-lg border border-gray-300 px-3 py-2 focus:ring-2 focus:ring-blue-500">
                    @foreach([10, 25, 50, 100] as $pageSize)
                        <option value="{{ $pageSize }}" @selected((int) request('per_page', 10) === $pageSize)>{{ $pageSize }} {{ __('/ page') }}</option>
                    @endforeach
                </select>
                <button type="submit" class="rounded-lg bg-blue-600 px-4 py-2 font-medium text-white hover:bg-blue-700">{{ __('Rechercher') }}</button>
            </form>
            <a href="{{ route('fournisseurs.create') }}" class="flex items-center space-x-2 self-start rounded-lg bg-blue-600 px-4 py-2 font-medium text-white transition-colors hover:bg-blue-700 sm:self-auto">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6v6m0 0v6m0-6h6m-6 0H6"></path>
                </svg>
                <span>{{ __('Ajouter un fournisseur') }}</span>
            </a>
        </div>
    </div>

    <div class="overflow-x-auto">
        <table class="w-full">
            <thead class="bg-gray-50">
                <tr>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">{{ __('Fournisseur') }}</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">{{ __('Contact') }}</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">{{ __('Téléphone') }}</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">{{ __('Email') }}</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">{{ __('Articles') }}</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">{{ __('Statut') }}</th>
                    <th class="px-6 py-3 text-right text-xs font-medium text-gray-500 uppercase tracking-wider">{{ __('Actions') }}</th>
                </tr>
            </thead>
            <tbody class="bg-white divide-y divide-gray-200">
                @foreach($fournisseurs as $fournisseur)
                    <tr class="hover:bg-gray-50">
                        <td class="px-6 py-4 whitespace-nowrap">
                            <div class="flex items-center">
                                <div class="w-10 h-10 bg-orange-100 rounded-full flex items-center justify-center mr-3">
                                    <svg class="w-6 h-6 text-orange-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4"></path>
                                    </svg>
                                </div>
                                <div>
                                    <div class="text-sm font-medium text-gray-900">{{ $fournisseur->nom }}</div>
                                    <div class="text-sm text-gray-500">{{ $fournisseur->contact ?? 'Contact non renseigné' }}</div>
                                </div>
                            </div>
                        </td>
                        <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">
                            {{ $fournisseur->contact ?? '-' }}
                        </td>
                        <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">
                            {{ $fournisseur->telephone ?? '-' }}
                        </td>
                        <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">
                            {{ $fournisseur->email ?? '-' }}
                        </td>
                        <td class="px-6 py-4 whitespace-nowrap">
                            <span class="px-2 py-1 inline-flex text-xs leading-5 font-semibold rounded-full bg-blue-100 text-blue-800">
                                {{ $fournisseur->articles_count }} {{ __('articles') }}
                            </span>
                        </td>
                        <td class="px-6 py-4 whitespace-nowrap">
                            @if($fournisseur->is_actif)
                                <span class="px-2 py-1 inline-flex text-xs leading-5 font-semibold rounded-full bg-green-100 text-green-800">
                                    {{ __('Actif') }}
                                </span>
                            @else
                                <span class="px-2 py-1 inline-flex text-xs leading-5 font-semibold rounded-full bg-red-100 text-red-800">
                                    {{ __('Inactif') }}
                                </span>
                            @endif
                        </td>
                        <td class="px-6 py-4 whitespace-nowrap text-right text-sm font-medium">
                            <div class="flex items-center justify-end gap-1">
                                <a href="{{ route('fournisseurs.show', $fournisseur) }}" aria-label="{{ __('Voir le fournisseur') }}" title="{{ __('Voir') }}" class="inline-flex h-9 w-9 items-center justify-center rounded text-blue-600 hover:bg-blue-50 hover:text-blue-900">
                                    <svg aria-hidden="true" class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.25 12s3.5-6 9.75-6 9.75 6 9.75 6-3.5 6-9.75 6S2.25 12 2.25 12Z"></path><circle cx="12" cy="12" r="2.5" stroke-width="2"></circle></svg>
                                </a>
                                <a href="{{ route('fournisseurs.edit', $fournisseur) }}" aria-label="{{ __('Modifier le fournisseur') }}" title="{{ __('Modifier') }}" class="inline-flex h-9 w-9 items-center justify-center rounded text-indigo-600 hover:bg-indigo-50 hover:text-indigo-900">
                                    <svg aria-hidden="true" class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="m16.862 4.487 2.651 2.651M4.5 19.5l4.3-.9L19.5 7.9a1.875 1.875 0 0 0-2.65-2.65L6.15 15.95l-.9 3.55Z"></path></svg>
                                </a>
                                <form action="{{ route('fournisseurs.destroy', $fournisseur) }}" method="POST" class="inline">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" aria-label="{{ __('Supprimer le fournisseur') }}" title="{{ __('Supprimer') }}" class="inline-flex h-9 w-9 items-center justify-center rounded text-red-600 hover:bg-red-50 hover:text-red-900" onclick="return confirm('Êtes-vous sûr de vouloir supprimer ce fournisseur?')">
                                        <svg aria-hidden="true" class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 7h12m-10 0V5h8v2m-9 0 1 13h8l1-13M10 11v5m4-5v5"></path></svg>
                                    </button>
                                </form>
                            </div>
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>

    <div class="flex flex-col gap-3 border-t border-gray-200 px-6 py-3 sm:flex-row sm:items-center sm:justify-between">
        <p class="text-sm text-gray-600">{{ $fournisseurs->total() }} fournisseur(s) — {{ $fournisseurs->firstItem() ?? 0 }} à {{ $fournisseurs->lastItem() ?? 0 }}</p>
        {{ $fournisseurs->links() }}
    </div>

    @if($fournisseurs->total() === 0)
        <div class="p-12 text-center">
            <svg class="w-16 h-16 mx-auto text-gray-300 mb-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4"></path>
            </svg>
            <p class="text-gray-500">{{ __('Aucun fournisseur trouvé') }}</p>
            <a href="{{ route('fournisseurs.create') }}" class="mt-4 inline-block bg-blue-600 hover:bg-blue-700 text-white px-4 py-2 rounded-lg font-medium">
                {{ __('Ajouter le premier fournisseur') }}
            </a>
        </div>
    @endif
</div>
@endsection