@extends('layouts.app')

@section('title', 'Modifier Commande')

@section('page-title', 'Modifier Commande')
@section('page-description', 'Modifiez les informations de la commande')

@section('content')
<div class="max-w-4xl mx-auto">
    <div class="bg-white rounded-xl shadow-sm">
        <div class="p-6 border-b border-gray-200">
            <h2 class="text-lg font-semibold text-gray-800">Modifier la commande #{{ $commande->numero_commande }}</h2>
        </div>

        <form method="POST" action="{{ route('commandes.update', $commande) }}" class="p-6">
            @csrf
            @method('PUT')

            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-2">Fournisseur</label>
                    <select name="fournisseur_id" required class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent">
                        <option value="">Sélectionnez un fournisseur</option>
                        @foreach($fournisseurs as $fournisseur)
                            <option value="{{ $fournisseur->id }}" {{ $commande->fournisseur_id == $fournisseur->id ? 'selected' : '' }}>{{ $fournisseur->nom }}</option>
                        @endforeach
                    </select>
                    @error('fournisseur_id')
                        <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-2">Date de réception prévue</label>
                    <input type="date" name="date_reception_prevue" value="{{ $commande->date_reception_prevue ? $commande->date_reception_prevue->format('Y-m-d') : '' }}" class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent">
                    @error('date_reception_prevue')
                        <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                    @enderror
                </div>
            </div>

            <div class="mt-8">
                <div class="flex items-center justify-between mb-4">
                    <h3 class="text-lg font-semibold text-gray-800">Articles de la commande</h3>
                    <button type="button" id="add-article-row" class="bg-green-600 hover:bg-green-700 text-white px-4 py-2 rounded-lg text-sm font-medium">
                        + Ajouter un article
                    </button>
                </div>

                <div id="article-rows" class="space-y-4"></div>

                @error('articles')
                    <p class="mt-2 text-sm text-red-600">{{ $message }}</p>
                @enderror
            </div>

            <div class="mt-6">
                <label class="block text-sm font-medium text-gray-700 mb-2">Notes</label>
                <textarea name="notes" rows="3" class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent" placeholder="Notes sur la commande...">{{ $commande->notes }}</textarea>
                @error('notes')
                    <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                @enderror
            </div>

            <div class="mt-6 flex items-center justify-end space-x-4">
                <a href="{{ route('commandes.show', $commande) }}" class="px-4 py-2 border border-gray-300 rounded-lg text-gray-700 hover:bg-gray-50">
                    Annuler
                </a>
                <button type="submit" class="bg-blue-600 hover:bg-blue-700 text-white px-6 py-2 rounded-lg font-medium">
                    Mettre à jour
                </button>
            </div>
        </form>
    </div>
</div>

@php
    $articleArray = $articles->map(function ($article) {
        return [
            'id' => $article->id,
            'nom' => $article->nom,
            'prix' => (float) $article->prix,
        ];
    });
    
    $existingArticlesArray = $commande->commandeArticles->map(function ($ligne) {
        return [
            'article_id' => $ligne->article_id,
            'quantite' => (int) $ligne->quantite_commandee,
        ];
    });
@endphp
<script>
    const articleOptions = @json($articleArray);

    const existingArticles = @json($existingArticlesArray);

    const articleRows = document.getElementById('article-rows');
    const addArticleBtn = document.getElementById('add-article-row');
    let articleIndex = 0;

    function buildArticleOptions(selectedId = '') {
        return articleOptions.map(option => `
            <option value="${option.id}" data-prix="${option.prix}" ${selectedId == option.id ? 'selected' : ''}>
                ${option.nom} - ${Number(option.prix).toFixed(2)} €
            </option>
        `).join('');
    }

    function updateMontantTotal() {
        const total = [...document.querySelectorAll('.article-row')].reduce((sum, row) => {
            const select = row.querySelector('.article-select');
            const qty = parseInt(row.querySelector('.quantite-input').value || 0, 10);
            const price = parseFloat(select.selectedOptions[0]?.dataset.prix || 0);
            return sum + (qty * price);
        }, 0);

        document.querySelector('input[name="montant_total"]').value = total.toFixed(2);
    }

    function addArticleRow(selectedId = '', quantity = 1) {
        const row = document.createElement('div');
        row.className = 'article-row grid grid-cols-1 md:grid-cols-[2fr_1fr_120px_40px] gap-3 items-end p-4 border border-gray-200 rounded-lg bg-gray-50';
        row.innerHTML = `
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-2">Article</label>
                <select name="articles[${articleIndex}][article_id]" class="article-select w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent" required>
                    <option value="">Sélectionnez un article</option>
                    ${buildArticleOptions(selectedId)}
                </select>
            </div>
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-2">Quantité</label>
                <input type="number" name="articles[${articleIndex}][quantite]" class="quantite-input w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent" min="1" value="${quantity}" required>
            </div>
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-2">Prix unitaire</label>
                <input type="text" class="unit-price-input w-full px-4 py-2 border border-gray-300 rounded-lg bg-gray-100" readonly value="0.00 €">
            </div>
            <div class="pb-2">
                <button type="button" class="remove-article-row w-10 h-10 rounded-lg border border-red-200 text-red-600 hover:bg-red-50" title="Supprimer">×</button>
            </div>
        `;

        const select = row.querySelector('.article-select');
        const quantityInput = row.querySelector('.quantite-input');
        const unitPriceInput = row.querySelector('.unit-price-input');

        select.addEventListener('change', function() {
            const selected = this.selectedOptions[0];
            const price = parseFloat(selected?.dataset.prix || 0);
            unitPriceInput.value = Number(price).toFixed(2) + ' €';
            updateMontantTotal();
        });

        quantityInput.addEventListener('input', updateMontantTotal);
        row.querySelector('.remove-article-row').addEventListener('click', function() {
            row.remove();
            updateMontantTotal();
        });

        articleRows.appendChild(row);
        articleIndex++;

        if (selectedId) {
            select.dispatchEvent(new Event('change'));
        } else {
            unitPriceInput.value = '0.00 €';
        }
    }

    existingArticles.forEach(item => addArticleRow(item.article_id, item.quantite));
    addArticleBtn.addEventListener('click', () => addArticleRow());
</script>
@endsection