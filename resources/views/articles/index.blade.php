@extends('layouts.app')

@section('title', __('Product management'))

@section('page-title', __('Product management'))
@section('page-description', __('Manage your product catalog'))

@section('content')
<div class="bg-white rounded-xl shadow-sm">
    <div class="p-6 border-b border-gray-200">
        <div class="flex flex-col gap-3 sm:flex-row sm:items-center sm:justify-between">
            <form method="GET" action="{{ route('articles.index') }}" class="flex w-full flex-col gap-2 sm:w-auto sm:flex-row">
                <label for="article-search" class="sr-only">{{ __('Rechercher par nom, catégorie, description ou code-barres') }}</label>
                <input id="article-search" type="search" name="q" value="{{ request('q') }}" placeholder="{{ __('Nom, catégorie, description, code-barres...') }}" class="w-full rounded-lg border border-gray-300 px-4 py-2 focus:border-transparent focus:ring-2 focus:ring-blue-500 sm:w-72">
                <label for="article-per-page" class="sr-only">{{ __('Articles par page') }}</label>
                <select id="article-per-page" name="per_page" class="rounded-lg border border-gray-300 px-3 py-2 focus:ring-2 focus:ring-blue-500">
                    @foreach([10, 25, 50, 100] as $pageSize)
                        <option value="{{ $pageSize }}" @selected((int) request('per_page', 10) === $pageSize)>{{ $pageSize }} {{ __('/ page') }}</option>
                    @endforeach
                </select>
                <button type="submit" class="rounded-lg bg-blue-600 px-4 py-2 font-medium text-white hover:bg-blue-700">{{ __('Rechercher') }}</button>
            </form>
            <a href="{{ route('articles.create') }}" class="flex items-center space-x-2 self-start rounded-lg bg-blue-600 px-4 py-2 font-medium text-white transition-colors hover:bg-blue-700 sm:self-auto">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6v6m0 0v6m0-6h6m-6 0H6"></path>
                </svg>
                <span>{{ __('Ajouter un article') }}</span>
            </a>
        </div>
    </div>

    <div class="overflow-x-auto">
        <table class="w-full">
            <thead class="bg-gray-50">
                <tr>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">{{ __('Article') }}</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">{{ __('Catégorie') }}</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">{{ __('Prix vente') }}</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">{{ __('Stock') }}</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">{{ __('Code-barres') }}</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">{{ __('Statut') }}</th>
                    <th class="px-6 py-3 text-right text-xs font-medium text-gray-500 uppercase tracking-wider">{{ __('Actions') }}</th>
                </tr>
            </thead>
            <tbody class="bg-white divide-y divide-gray-200">
                @foreach($articles as $article)
                    <tr class="hover:bg-gray-50">
                        <td class="px-6 py-4 whitespace-nowrap">
                            <div class="flex items-center">
                                @if($article->image_url)
                                    <img src="{{ $article->image_url }}" alt="{{ $article->nom }}" referrerpolicy="no-referrer" class="w-10 h-10 rounded-lg object-cover mr-3">
                                @else
                                    <div class="w-10 h-10 bg-gray-200 rounded-lg flex items-center justify-center mr-3">
                                        <svg class="w-6 h-6 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4"></path>
                                        </svg>
                                    </div>
                                @endif
                                <div>
                                    <div class="text-sm font-medium text-gray-900">{{ $article->nom }}</div>
                                    <div class="text-sm text-gray-500">{{ $article->description }}</div>
                                </div>
                            </div>
                        </td>
                        <td class="px-6 py-4 whitespace-nowrap">
                            <span class="px-2 py-1 inline-flex text-xs leading-5 font-semibold rounded-full bg-blue-100 text-blue-800">
                                {{ $article->categorie ?? 'Non défini' }}
                            </span>
                        </td>
                        <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">
                            {{ number_format($article->prix, 2) }} DH
                        </td>
                        <td class="px-6 py-4 whitespace-nowrap">
                            <span class="px-2 py-1 inline-flex text-xs leading-5 font-semibold rounded-full {{ $article->quantite_stock > $article->stock_minimum ? 'bg-green-100 text-green-800' : ($article->quantite_stock > 0 ? 'bg-yellow-100 text-yellow-800' : 'bg-red-100 text-red-800') }}">
                                {{ $article->quantite_stock }}
                            </span>
                        </td>
                        <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">
                            {{ $article->code_barre ?? '-' }}
                        </td>
                        <td class="px-6 py-4 whitespace-nowrap">
                            @if($article->is_actif)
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
                                <a href="{{ route('articles.show', $article) }}" aria-label="{{ __('Voir l’article') }}" title="{{ __('Voir') }}" class="inline-flex h-9 w-9 items-center justify-center rounded text-blue-600 hover:bg-blue-50 hover:text-blue-900">
                                    <svg aria-hidden="true" class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.25 12s3.5-6 9.75-6 9.75 6 9.75 6-3.5 6-9.75 6S2.25 12 2.25 12Z"></path><circle cx="12" cy="12" r="2.5" stroke-width="2"></circle></svg>
                                </a>
                                <a href="{{ route('articles.edit', $article) }}" aria-label="{{ __('Modifier l’article') }}" title="{{ __('Modifier') }}" class="inline-flex h-9 w-9 items-center justify-center rounded text-indigo-600 hover:bg-indigo-50 hover:text-indigo-900">
                                    <svg aria-hidden="true" class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="m16.862 4.487 2.651 2.651M4.5 19.5l4.3-.9L19.5 7.9a1.875 1.875 0 0 0-2.65-2.65L6.15 15.95l-.9 3.55Z"></path></svg>
                                </a>
                                <form action="{{ route('articles.destroy', $article) }}" method="POST" class="inline">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" aria-label="{{ __('Supprimer l’article') }}" title="{{ __('Supprimer') }}" class="inline-flex h-9 w-9 items-center justify-center rounded text-red-600 hover:bg-red-50 hover:text-red-900" onclick="return confirm('Êtes-vous sûr de vouloir supprimer cet article?')">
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
        <p class="text-sm text-gray-600">{{ $articles->total() }} article(s) — {{ $articles->firstItem() ?? 0 }} à {{ $articles->lastItem() ?? 0 }}</p>
        {{ $articles->links() }}
    </div>

    @if($articles->total() === 0)
        <div class="p-12 text-center">
            <svg class="w-16 h-16 mx-auto text-gray-300 mb-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4"></path>
            </svg>
            <p class="text-gray-500">{{ __('Aucun article trouvé') }}</p>
            <a href="{{ route('articles.create') }}" class="mt-4 inline-block bg-blue-600 hover:bg-blue-700 text-white px-4 py-2 rounded-lg font-medium">
                {{ __('Ajouter le premier article') }}
            </a>
        </div>
    @endif
</div>
@endsection