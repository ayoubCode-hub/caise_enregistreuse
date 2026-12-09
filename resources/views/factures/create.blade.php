@extends('layouts.app')

@section('title', __('Create invoice'))

@section('content')
<div class="max-w-4xl mx-auto">
    <div class="bg-white rounded-xl shadow-md overflow-hidden">
        <div class="bg-gradient-to-r from-blue-600 to-indigo-700 px-6 py-4">
            <h2 class="text-xl font-bold text-white">{{ __('Créer une nouvelle Facture') }}</h2>
        </div>
        <div class="p-6">
            <form action="{{ route('factures.store') }}" method="POST" id="factureForm">
                @csrf

                <div class="grid grid-cols-1 md:grid-cols-3 gap-4 mb-6">
                    <div>
                        <label for="client_id" class="block text-sm font-medium text-gray-700 mb-1">{{ __('Client enregistré') }}</label>
                        <select id="client_id" name="client_id" class="w-full px-4 py-2 border border-gray-300 rounded-lg">
                            <option value="">{{ __('Aucun client lié') }}</option>
                            @foreach($clients as $client)
                                <option value="{{ $client->id }}" {{ old('client_id') == $client->id ? 'selected' : '' }}>{{ $client->nom }}{{ $client->email ? ' — '.$client->email : '' }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div>
                        <label for="client_nom" class="block text-sm font-medium text-gray-700 mb-1">{{ __('Nom du Client') }}</label>
                        <input type="text" id="client_nom" name="client_nom" value="{{ old('client_nom') }}"
                            class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent @error('client_nom') border-red-500 @enderror">
                        @error('client_nom')
                            <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                        @enderror
                    </div>
                    <div>
                        <label for="client_email" class="block text-sm font-medium text-gray-700 mb-1">{{ __('Email') }}</label>
                        <input type="email" id="client_email" name="client_email" value="{{ old('client_email') }}"
                            class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent @error('client_email') border-red-500 @enderror">
                        @error('client_email')
                            <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                        @enderror
                    </div>
                    <div>
                        <label for="client_telephone" class="block text-sm font-medium text-gray-700 mb-1">{{ __('Téléphone') }}</label>
                        <input type="text" id="client_telephone" name="client_telephone" value="{{ old('client_telephone') }}"
                            class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent @error('client_telephone') border-red-500 @enderror">
                        @error('client_telephone')
                            <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                        @enderror
                    </div>
                </div>

                <div class="mb-6">
                    <label for="notes" class="block text-sm font-medium text-gray-700 mb-1">{{ __('Notes') }}</label>
                    <textarea id="notes" name="notes" rows="2"
                        class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent @error('notes') border-red-500 @enderror">{{ old('notes') }}</textarea>
                    @error('notes')
                        <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                    @enderror
                </div>

                <hr class="my-6">

                <h3 class="text-lg font-semibold text-gray-800 mb-4">{{ __('Articles') }}</h3>
                <div id="articles-container" class="space-y-4">
                    <div class="grid grid-cols-1 md:grid-cols-4 gap-4 article-row">
                        <div class="md:col-span-2">
                            <label class="block text-sm font-medium text-gray-700 mb-1">{{ __('Article') }}</label>
                            <select class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent article-select" name="articles[0][id]" required>
                                <option value="">{{ __('Sélectionner un article') }}</option>
                                @foreach($articles as $article)
                                    <option value="{{ $article->id }}" data-prix="{{ $article->prix }}" data-stock="{{ $article->quantite_stock }}">
                                        {{ $article->nom }} - {{ number_format($article->prix, 2) }} DH (Stock: {{ $article->quantite_stock }})
                                    </option>
                                @endforeach
                            </select>
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-1">{{ __('Quantité') }}</label>
                            <input type="number" class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent quantite-input" name="articles[0][quantite]" min="1" value="1" required>
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-1">{{ __('Prix Total') }}</label>
                            <input type="text" class="w-full px-4 py-2 border border-gray-300 rounded-lg bg-gray-100" id="prix-total-0" readonly>
                        </div>
                    </div>
                </div>

                <button type="button" class="mt-4 px-4 py-2 border border-gray-300 rounded-lg text-gray-700 hover:bg-gray-50 transition-colors" id="add-article">
                    +{{ __('Ajouter un article') }}
                </button>

                <div class="mt-6">
                    <div class="bg-gray-50 rounded-lg p-4 max-w-md ml-auto">
                        <h4 class="text-lg font-semibold text-gray-800">{{ __('Total:') }} <span id="grand-total">0.00</span> DH</h4>
                    </div>
                </div>

                <div class="flex justify-between mt-6">
                    <a href="{{ route('factures.index') }}" class="px-4 py-2 border border-gray-300 rounded-lg text-gray-700 hover:bg-gray-50 transition-colors">
                        {{ __('Annuler') }}
                    </a>
                    <button type="submit" class="px-6 py-2 bg-blue-600 text-white rounded-lg hover:bg-blue-700 transition-colors font-medium">
                        {{ __('Créer la Facture') }}
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

@push('scripts')
<script>
let articleCount = 1;

document.addEventListener('DOMContentLoaded', function() {
    function calculateTotal() {
        let grandTotal = 0;
        const articleRows = document.querySelectorAll('.article-row');

        articleRows.forEach(function(row) {
            const select = row.querySelector('.article-select');
            const quantiteInput = row.querySelector('.quantite-input');
            const prixTotalInput = row.querySelector('[id^="prix-total"]');

            const selectedOption = select.options[select.selectedIndex];
            const prix = parseFloat(selectedOption?.dataset?.prix) || 0;
            const stock = parseInt(selectedOption?.dataset?.stock) || 0;
            const quantite = parseInt(quantiteInput.value) || 0;

            const prixTotal = prix * quantite;
            prixTotalInput.value = prixTotal.toFixed(2);
            grandTotal += prixTotal;

            // Update max quantity based on stock
            quantiteInput.max = stock;
        });

        document.getElementById('grand-total').textContent = grandTotal.toFixed(2);
    }

    // Event delegation for dynamic elements
    document.addEventListener('change', function(e) {
        if (e.target.classList.contains('article-select')) {
            calculateTotal();
        }
    });

    document.addEventListener('input', function(e) {
        if (e.target.classList.contains('quantite-input')) {
            calculateTotal();
        }
    });

    document.getElementById('add-article').addEventListener('click', function() {
        const articlesContainer = document.getElementById('articles-container');
        const newRow = document.createElement('div');
        newRow.className = 'grid grid-cols-1 md:grid-cols-4 gap-4 article-row';
        newRow.innerHTML = `
            <div class="md:col-span-2">
                <label class="block text-sm font-medium text-gray-700 mb-1">Article</label>
                <select class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent article-select" name="articles[${articleCount}][id]" required>
                    <option value="">Sélectionner un article</option>
                    @foreach($articles as $article)
                        <option value="{{ $article->id }}" data-prix="{{ $article->prix }}" data-stock="{{ $article->quantite_stock }}">
                            {{ $article->nom }} - {{ number_format($article->prix, 2) }} DH (Stock: {{ $article->quantite_stock }})
                        </option>
                    @endforeach
                </select>
            </div>
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Quantité</label>
                <input type="number" class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent quantite-input" name="articles[${articleCount}][quantite]" min="1" value="1" required>
            </div>
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Prix Total</label>
                <input type="text" class="w-full px-4 py-2 border border-gray-300 rounded-lg bg-gray-100" id="prix-total-${articleCount}" readonly>
            </div>
        `;
        articlesContainer.appendChild(newRow);
        articleCount++;
    });

    // Initial calculation
    calculateTotal();
});
</script>
@endpush
@endsection