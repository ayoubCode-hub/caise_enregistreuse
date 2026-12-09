@extends('layouts.app')

@section('title', __('Supplier details'))

@section('page-title', __('Supplier details'))
@section('page-description', __('Complete supplier information'))

@section('content')
<div class="max-w-4xl mx-auto">
    <div class="bg-white rounded-xl shadow-sm">
        <div class="p-6 border-b border-gray-200">
            <div class="flex items-center justify-between">
                <h1 class="text-2xl font-bold text-gray-800">{{ $fournisseur->nom }}</h1>
                <div class="flex space-x-2">
                    <a href="{{ route('fournisseurs.edit', $fournisseur) }}" class="bg-blue-600 hover:bg-blue-700 text-white px-4 py-2 rounded-lg font-medium flex items-center space-x-2 transition-colors">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"></path>
                        </svg>
                        <span>{{ __('Modifier') }}</span>
                    </a>
                    <a href="{{ route('fournisseurs.index') }}" class="bg-gray-200 hover:bg-gray-300 text-gray-800 px-4 py-2 rounded-lg font-medium transition-colors">
                        {{ __('Retour') }}
                    </a>
                </div>
            </div>
        </div>

        <div class="p-6">
            <div class="grid grid-cols-1 md:grid-cols-2 gap-8">
                <!-- Informations contact -->
                <div class="space-y-4">
                    <div>
                        <p class="text-sm text-gray-500">{{ __('Personne de contact') }}</p>
                        <p class="text-gray-800">{{ $fournisseur->contact ?? 'Non renseigné' }}</p>
                    </div>

                    <div>
                        <p class="text-sm text-gray-500">{{ __('Téléphone') }}</p>
                        <p class="text-gray-800">{{ $fournisseur->telephone ?? 'Non renseigné' }}</p>
                    </div>

                    <div>
                        <p class="text-sm text-gray-500">{{ __('Email') }}</p>
                        <p class="text-gray-800">{{ $fournisseur->email ?? 'Non renseigné' }}</p>
                    </div>

                    <div>
                        <p class="text-sm text-gray-500">{{ __('Adresse') }}</p>
                        <p class="text-gray-800">{{ $fournisseur->adresse ?? 'Non renseignée' }}</p>
                    </div>

                    @if($fournisseur->notes)
                        <div>
                            <p class="text-sm text-gray-500">{{ __('Notes') }}</p>
                            <p class="text-gray-800">{{ $fournisseur->notes }}</p>
                        </div>
                    @endif

                    <div>
                        <p class="text-sm text-gray-500">{{ __('Statut') }}</p>
                        @if($fournisseur->is_actif)
                            <span class="px-3 py-1 inline-flex text-sm leading-5 font-semibold rounded-full bg-green-100 text-green-800">
                                {{ __('Actif') }}
                            </span>
                        @else
                            <span class="px-3 py-1 inline-flex text-sm leading-5 font-semibold rounded-full bg-red-100 text-red-800">
                                {{ __('Inactif') }}
                            </span>
                        @endif
                    </div>
                </div>

                <!-- Statistiques -->
                <div class="bg-orange-50 rounded-lg p-6">
                    <h3 class="text-lg font-semibold text-orange-800 mb-4">{{ __('Statistiques') }}</h3>
                    <div class="space-y-4">
                        <div>
                            <p class="text-sm text-orange-600">{{ __('Articles fournis') }}</p>
                            <p class="text-3xl font-bold text-orange-900">{{ $fournisseur->articles->count() }}</p>
                        </div>
                        <div>
                            <p class="text-sm text-orange-600">{{ __('Commandes') }}</p>
                            <p class="text-2xl font-bold text-orange-900">{{ $fournisseur->commandes->count() }}</p>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Articles fournis -->
            <div class="mt-8 pt-6 border-t border-gray-200">
                <h3 class="text-lg font-semibold text-gray-800 mb-4">{{ __('Articles fournis') }}</h3>
                @if($fournisseur->articles->count() > 0)
                    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-4">
                        @foreach($fournisseur->articles as $article)
                            <div class="bg-gray-50 p-4 rounded-lg">
                                <div class="flex items-center space-x-3">
                                    @if($article->image_url)
                                        <img src="{{ $article->image_url }}" alt="{{ $article->nom }}" referrerpolicy="no-referrer" class="w-12 h-12 rounded-lg object-cover">
                                    @else
                                        <div class="w-12 h-12 bg-gray-200 rounded-lg flex items-center justify-center">
                                            <svg class="w-6 h-6 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4"></path>
                                            </svg>
                                        </div>
                                    @endif
                                    <div>
                                        <p class="font-medium text-gray-800">{{ $article->nom }}</p>
                                        <p class="text-sm text-gray-500">{{ number_format($article->prix, 2) }} DH</p>
                                    </div>
                                </div>
                            </div>
                        @endforeach
                    </div>
                @else
                    <p class="text-gray-500 text-center py-4">{{ __('Aucun article fourni') }}</p>
                @endif
            </div>

            <!-- Commandes -->
            <div class="mt-8 pt-6 border-t border-gray-200">
                <h3 class="text-lg font-semibold text-gray-800 mb-4">{{ __('Commandes récentes') }}</h3>
                @if($fournisseur->commandes->count() > 0)
                    <div class="space-y-3">
                        @foreach($fournisseur->commandes->take(5) as $commande)
                            <div class="flex items-center justify-between p-3 bg-gray-50 rounded-lg">
                                <div>
                                    <p class="font-medium text-gray-800">{{ $commande->numero_commande }}</p>
                                    <p class="text-sm text-gray-500">{{ $commande->created_at->format('d/m/Y') }}</p>
                                </div>
                                <div class="text-right">
                                    <p class="font-bold text-blue-600">{{ number_format($commande->montant_total, 2) }} DH</p>
                                    <span class="px-2 py-1 inline-flex text-xs leading-5 font-semibold rounded-full {{ $commande->statut === 'recue' ? 'bg-green-100 text-green-800' : ($commande->statut === 'confirmee' ? 'bg-blue-100 text-blue-800' : 'bg-yellow-100 text-yellow-800') }}">
                                        {{ $commande->statut }}
                                    </span>
                                </div>
                            </div>
                        @endforeach
                    </div>
                @else
                    <p class="text-gray-500 text-center py-4">{{ __('Aucune commande') }}</p>
                @endif
            </div>
        </div>
    </div>
</div>
@endsection