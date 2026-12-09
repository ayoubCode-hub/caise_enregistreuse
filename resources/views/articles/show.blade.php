@extends('layouts.app')

@section('title', __('Product details'))

@section('page-title', __('Product details'))
@section('page-description', __('Complete product information'))

@section('content')
<div class="max-w-4xl mx-auto">
    <div class="bg-white rounded-xl shadow-sm">
        <div class="p-6 border-b border-gray-200">
            <div class="flex items-center justify-between">
                <h1 class="text-2xl font-bold text-gray-800">{{ $article->nom }}</h1>
                <div class="flex space-x-2">
                    <a href="{{ route('articles.edit', $article) }}" class="bg-blue-600 hover:bg-blue-700 text-white px-4 py-2 rounded-lg font-medium flex items-center space-x-2 transition-colors">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"></path>
                        </svg>
                        <span>{{ __('Modifier') }}</span>
                    </a>
                    <a href="{{ route('articles.index') }}" class="bg-gray-200 hover:bg-gray-300 text-gray-800 px-4 py-2 rounded-lg font-medium transition-colors">
                        {{ __('Retour') }}
                    </a>
                </div>
            </div>
        </div>

        <div class="p-6">
            <div class="grid grid-cols-1 md:grid-cols-2 gap-8">
                <!-- Image -->
                <div>
                    @if($article->image_url)
                        <img src="{{ $article->image_url }}" alt="{{ $article->nom }}" referrerpolicy="no-referrer" class="w-full h-64 object-cover rounded-lg">
                    @else
                        <div class="w-full h-64 bg-gray-200 rounded-lg flex items-center justify-center">
                            <svg class="w-24 h-24 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4"></path>
                            </svg>
                        </div>
                    @endif
                </div>

                <!-- Informations -->
                <div class="space-y-4">
                    <div>
                        <p class="text-sm text-gray-500">{{ __('Description') }}</p>
                        <p class="text-gray-800">{{ $article->description ?? 'Non renseignée' }}</p>
                    </div>

                    <div class="grid grid-cols-2 gap-4">
                        <div>
                            <p class="text-sm text-gray-500">{{ __('Catégorie') }}</p>
                            <p class="text-gray-800 font-medium">{{ $article->categorie ?? 'Non définie' }}</p>
                        </div>
                        <div>
                            <p class="text-sm text-gray-500">{{ __('Code-barres') }}</p>
                            <p class="text-gray-800 font-medium">{{ $article->code_barre ?? 'Non défini' }}</p>
                        </div>
                    </div>

                    <div class="grid grid-cols-2 gap-4">
                        <div>
                            <p class="text-sm text-gray-500">{{ __('Prix de vente') }}</p>
                            <p class="text-2xl font-bold text-blue-600">{{ number_format($article->prix, 2) }} DH</p>
                        </div>
                        <div>
                            <p class="text-sm text-gray-500">{{ __('Prix d\'achat') }}</p>
                            <p class="text-gray-800 font-medium">{{ $article->prix_achat ? number_format($article->prix_achat, 2) . ' DH' : 'Non défini' }}</p>
                        </div>
                    </div>

                    <div class="grid grid-cols-2 gap-4">
                        <div>
                            <p class="text-sm text-gray-500">{{ __('Taux TVA') }}</p>
                            <p class="text-gray-800 font-medium">{{ $article->taux_tva }}%</p>
                        </div>
                        <div>
                            <p class="text-sm text-gray-500">{{ __('Marge') }}</p>
                            <p class="text-gray-800 font-medium">{{ number_format($article->marge, 2) }} DH ({{ number_format($article->taux_marge, 1) }}%)</p>
                        </div>
                    </div>

                    <div class="grid grid-cols-2 gap-4">
                        <div>
                            <p class="text-sm text-gray-500">{{ __('Stock actuel') }}</p>
                            <p class="text-2xl font-bold {{ $article->quantite_stock > $article->stock_minimum ? 'text-green-600' : ($article->quantite_stock > 0 ? 'text-yellow-600' : 'text-red-600') }}">
                                {{ $article->quantite_stock }}
                            </p>
                        </div>
                        <div>
                            <p class="text-sm text-gray-500">{{ __('Stock minimum') }}</p>
                            <p class="text-gray-800 font-medium">{{ $article->stock_minimum }}</p>
                        </div>
                    </div>

                    <div>
                        <p class="text-sm text-gray-500">{{ __('Statut') }}</p>
                        @if($article->is_actif)
                            <span class="px-3 py-1 inline-flex text-sm leading-5 font-semibold rounded-full bg-green-100 text-green-800">
                                {{ __('Actif') }}
                            </span>
                        @else
                            <span class="px-3 py-1 inline-flex text-sm leading-5 font-semibold rounded-full bg-red-100 text-red-800">
                                {{ __('Inactif') }}
                            </span>
                        @endif
                    </div>

                    @if($article->fournisseur)
                        <div>
                            <p class="text-sm text-gray-500">{{ __('Fournisseur') }}</p>
                            <p class="text-gray-800 font-medium">{{ $article->fournisseur->nom }}</p>
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </div>
</div>
@endsection