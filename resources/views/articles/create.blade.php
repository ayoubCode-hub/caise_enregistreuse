@extends('layouts.app')

@section('title', __('Add product'))

@section('page-title', __('Add product'))
@section('page-description', __('Add a new product to your catalog'))

@section('content')
<div class="max-w-2xl mx-auto">
    <div class="bg-white rounded-xl shadow-sm p-6">
        <form action="{{ route('articles.store') }}" method="POST" enctype="multipart/form-data">
            @csrf

            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                <!-- Nom -->
                <div class="md:col-span-2">
                    <label class="block text-sm font-medium text-gray-700 mb-2">{{ __('Nom de l\'article') }} *</label>
                    <input type="text" name="nom" required class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent">
                </div>

                <!-- Description -->
                <div class="md:col-span-2">
                    <label class="block text-sm font-medium text-gray-700 mb-2">{{ __('Description') }}</label>
                    <textarea name="description" rows="3" class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent"></textarea>
                </div>

                <!-- Catégorie -->
                @include('articles.partials.category-field')

                <!-- Fournisseur -->
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-2">{{ __('Fournisseur') }}</label>
                    <select name="fournisseur_id" class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent">
                        <option value="">{{ __('Sélectionner un fournisseur') }}</option>
                        @foreach($fournisseurs as $fournisseur)
                            <option value="{{ $fournisseur->id }}">{{ $fournisseur->nom }}</option>
                        @endforeach
                    </select>
                </div>

                <!-- Prix de vente -->
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-2">Prix de vente ( DH) *</label>
                    <input type="number" name="prix" step="0.01" min="0" required class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent">
                </div>

                <!-- Prix d'achat -->
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-2">Prix d'achat ( DH)</label>
                    <input type="number" name="prix_achat" step="0.01" min="0" class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent">
                </div>

                <!-- TVA -->
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-2">Taux TVA (%) *</label>
                    <input type="number" name="taux_tva" step="0.01" min="0" max="100" value="20.00" required class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent">
                </div>

                <!-- Stock -->
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-2">{{ __('Quantité en stock') }} *</label>
                    <input type="number" name="quantite_stock" min="0" required class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent">
                </div>

                <!-- Stock minimum -->
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-2">{{ __('Stock minimum') }} *</label>
                    <input type="number" name="stock_minimum" min="0" value="5" required class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent">
                </div>

                <!-- Code-barres -->
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-2">{{ __('Code-barres') }} *</label>
                    <input type="text" name="code_barre" value="{{ old('code_barre') }}" required maxlength="50" class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent">
                    @error('code_barre')
                        <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                    @enderror
                </div>

                <!-- Image -->
                <div class="md:col-span-2">
                    <label class="block text-sm font-medium text-gray-700 mb-2">{{ __('Image') }}</label>
                    <p class="mb-2 text-sm text-gray-500">Choisissez une image depuis votre appareil ou indiquez une URL publique HTTP/HTTPS. Un chemin local saisi en texte (par exemple C:\images\photo.jpg) n’est pas accessible par le navigateur.</p>
                    <label for="image" class="mb-1 block text-sm font-medium text-gray-700">{{ __('Fichier depuis cet appareil') }}</label>
                    <input id="image" type="file" name="image" accept="image/*" class="w-full rounded-lg border border-gray-300 px-4 py-2 focus:border-transparent focus:ring-2 focus:ring-blue-500">
                    @error('image')<p class="mt-1 text-sm text-red-600">{{ $message }}</p>@enderror
                    <label for="image_url" class="mb-1 mt-4 block text-sm font-medium text-gray-700">{{ __('Ou lien d’image distant') }}</label>
                    <input id="image_url" type="url" name="image_url" value="{{ old('image_url') }}" placeholder="https://exemple.com/image.jpg" class="w-full rounded-lg border border-gray-300 px-4 py-2 focus:border-transparent focus:ring-2 focus:ring-blue-500">
                    @error('image_url')<p class="mt-1 text-sm text-red-600">{{ $message }}</p>@enderror
                </div>

                <!-- Statut -->
                <div class="md:col-span-2">
                    <label class="flex items-center space-x-2">
                        <input type="checkbox" name="is_actif" value="1" checked class="w-4 h-4 text-blue-600 border-gray-300 rounded focus:ring-blue-500">
                        <span class="text-sm font-medium text-gray-700">{{ __('Article actif') }}</span>
                    </label>
                </div>
            </div>

            <div class="mt-6 flex items-center justify-end space-x-4">
                <a href="{{ route('articles.index') }}" class="px-4 py-2 border border-gray-300 rounded-lg text-gray-700 hover:bg-gray-50 transition-colors">
                    {{ __('Annuler') }}
                </a>
                <button type="submit" class="px-6 py-2 bg-blue-600 hover:bg-blue-700 text-white rounded-lg font-medium transition-colors">
                    {{ __('Enregistrer l\'article') }}
                </button>
            </div>
        </form>
    </div>
</div>
@endsection