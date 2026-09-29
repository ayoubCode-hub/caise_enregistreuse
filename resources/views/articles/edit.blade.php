@extends('layouts.app')

@section('title', 'Modifier l\'Article')

@section('page-title', 'Modifier l\'Article')
@section('page-description', 'Mettre à jour les informations du produit')

@section('content')
<div class="max-w-2xl mx-auto">
    <div class="bg-white rounded-xl shadow-sm p-6">
        <form action="{{ route('articles.update', $article) }}" method="POST" enctype="multipart/form-data">
            @csrf
            @method('PUT')

            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                <!-- Nom -->
                <div class="md:col-span-2">
                    <label class="block text-sm font-medium text-gray-700 mb-2">Nom de l'article *</label>
                    <input type="text" name="nom" value="{{ $article->nom }}" required class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent">
                </div>

                <!-- Description -->
                <div class="md:col-span-2">
                    <label class="block text-sm font-medium text-gray-700 mb-2">Description</label>
                    <textarea name="description" rows="3" class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent">{{ $article->description }}</textarea>
                </div>

                <!-- Catégorie -->
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-2">Catégorie</label>
                    <select name="categorie" class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent">
                        <option value="">Sélectionner une catégorie</option>
                        <option value="alimentation" {{ $article->categorie === 'alimentation' ? 'selected' : '' }}>Alimentation</option>
                        <option value="boissons" {{ $article->categorie === 'boissons' ? 'selected' : '' }}>Boissons</option>
                        <option value="snacks" {{ $article->categorie === 'snacks' ? 'selected' : '' }}>Snacks</option>
                        <option value="electronique" {{ $article->categorie === 'electronique' ? 'selected' : '' }}>Électronique</option>
                        <option value="maison" {{ $article->categorie === 'maison' ? 'selected' : '' }}>Maison</option>
                        <option value="vetement" {{ $article->categorie === 'vetement' ? 'selected' : '' }}>Vêtement</option>
                    </select>
                </div>

                <!-- Fournisseur -->
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-2">Fournisseur</label>
                    <select name="fournisseur_id" class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent">
                        <option value="">Sélectionner un fournisseur</option>
                        @foreach($fournisseurs as $fournisseur)
                            <option value="{{ $fournisseur->id }}" {{ $article->fournisseur_id === $fournisseur->id ? 'selected' : '' }}>{{ $fournisseur->nom }}</option>
                        @endforeach
                    </select>
                </div>

                <!-- Prix de vente -->
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-2">Prix de vente (€) *</label>
                    <input type="number" name="prix" step="0.01" min="0" value="{{ $article->prix }}" required class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent">
                </div>

                <!-- Prix d'achat -->
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-2">Prix d'achat (€)</label>
                    <input type="number" name="prix_achat" step="0.01" min="0" value="{{ $article->prix_achat }}" class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent">
                </div>

                <!-- TVA -->
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-2">Taux TVA (%) *</label>
                    <input type="number" name="taux_tva" step="0.01" min="0" max="100" value="{{ $article->taux_tva }}" required class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent">
                </div>

                <!-- Stock -->
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-2">Quantité en stock *</label>
                    <input type="number" name="quantite_stock" min="0" value="{{ $article->quantite_stock }}" required class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent">
                </div>

                <!-- Stock minimum -->
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-2">Stock minimum *</label>
                    <input type="number" name="stock_minimum" min="0" value="{{ $article->stock_minimum }}" required class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent">
                </div>

                <!-- Code-barres -->
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-2">Code-barres</label>
                    <input type="text" name="code_barre" value="{{ $article->code_barre }}" class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent">
                </div>

                <!-- Image -->
                <div class="md:col-span-2">
                    <label class="block text-sm font-medium text-gray-700 mb-2">Image</label>
                    @if($article->image)
                        <div class="mb-2">
                            <img src="{{ asset('storage/' . $article->image) }}" alt="{{ $article->nom }}" class="w-32 h-32 object-cover rounded-lg">
                        </div>
                    @endif
                    <input type="file" name="image" accept="image/*" class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent">
                </div>

                <!-- Statut -->
                <div class="md:col-span-2">
                    <label class="flex items-center space-x-2">
                        <input type="checkbox" name="is_actif" value="1" {{ $article->is_actif ? 'checked' : '' }} class="w-4 h-4 text-blue-600 border-gray-300 rounded focus:ring-blue-500">
                        <span class="text-sm font-medium text-gray-700">Article actif</span>
                    </label>
                </div>
            </div>

            <div class="mt-6 flex items-center justify-end space-x-4">
                <a href="{{ route('articles.index') }}" class="px-4 py-2 border border-gray-300 rounded-lg text-gray-700 hover:bg-gray-50 transition-colors">
                    Annuler
                </a>
                <button type="submit" class="px-6 py-2 bg-blue-600 hover:bg-blue-700 text-white rounded-lg font-medium transition-colors">
                    Mettre à jour
                </button>
            </div>
        </form>
    </div>
</div>
@endsection