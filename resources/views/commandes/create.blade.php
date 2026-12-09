@extends('layouts.app')

@section('title', __('New supplier order'))

@section('page-title', __('New supplier order'))
@section('page-description', __('Create a new supplier order'))

@section('content')
<div class="max-w-4xl mx-auto">
    <div class="bg-white rounded-xl shadow-sm">
        <div class="p-6 border-b border-gray-200">
            <h2 class="text-lg font-semibold text-gray-800">{{ __('Créer une commande') }}</h2>
        </div>

        <form method="POST" action="{{ route('commandes.store') }}" class="p-6">
            @csrf

            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-2">{{ __('Fournisseur') }}</label>
                    <select name="fournisseur_id" required class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent">
                        <option value="">{{ __('Sélectionnez un fournisseur') }}</option>
                        @foreach($fournisseurs as $fournisseur)
                            <option value="{{ $fournisseur->id }}">{{ $fournisseur->nom }}</option>
                        @endforeach
                    </select>
                    @error('fournisseur_id')
                        <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-2">{{ __('Date de commande') }}</label>
                    <input type="date" name="date_commande" value="{{ today()->format('Y-m-d') }}" required class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent">
                    @error('date_commande')
                        <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-2">{{ __('Date de réception prévue') }}</label>
                    <input type="date" name="date_reception_prevue" class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent">
                    @error('date_reception_prevue')
                        <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                    @enderror
                </div>

            </div>

            <div class="mt-8">
                <div class="flex items-center justify-between mb-4">
                    <h3 class="text-lg font-semibold text-gray-800">{{ __('Articles à commander') }}</h3>
                    <button type="button" id="add-article-row" class="bg-green-600 hover:bg-green-700 text-white px-4 py-2 rounded-lg text-sm font-medium">
                        +{{ __('Ajouter un article') }}
                    </button>
                </div>

                <div id="article-rows" class="space-y-4"></div>
                <p class="mt-4 text-right font-semibold text-gray-800">{{ __('Total calculé :') }} <span id="commande-total">0.00</span> DH</p>

                @error('articles')
                    <p class="mt-2 text-sm text-red-600">{{ $message }}</p>
                @enderror
                @error('articles.*.article_id')
                    <p class="mt-2 text-sm text-red-600">{{ $message }}</p>
                @enderror
                @error('articles.*.quantite')
                    <p class="mt-2 text-sm text-red-600">{{ $message }}</p>
                @enderror
            </div>

            <div class="mt-6">
                <label class="block text-sm font-medium text-gray-700 mb-2">{{ __('Notes') }}</label>
                <textarea name="notes" rows="3" class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent" placeholder="{{ __('Notes sur la commande...') }}"></textarea>
                @error('notes')
                    <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                @enderror
            </div>

            <div class="mt-6 flex items-center justify-end space-x-4">
                <a href="{{ route('commandes.index') }}" class="px-4 py-2 border border-gray-300 rounded-lg text-gray-700 hover:bg-gray-50">
                    {{ __('Annuler') }}
                </a>
                <button type="submit" class="bg-blue-600 hover:bg-blue-700 text-white px-6 py-2 rounded-lg font-medium">
                    {{ __('Créer la commande') }}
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
            'prix_achat' => (float) ($article->prix_achat ?? 0),
        ];
    });
@endphp
<script>
    const articleOptions = @json($articleArray);

    const articleRows = document.getElementById('article-rows');
    const addArticleBtn = document.getElementById('add-article-row');
    let articleIndex = 0;

    function buildArticleOptions(select, selectedId = '') {
        const placeholder = document.createElement('option');
        placeholder.value = '';
        placeholder.textContent = 'Sélectionnez un article';
        select.appendChild(placeholder);

        articleOptions.forEach(option => {
            const articleOption = document.createElement('option');
            articleOption.value = String(option.id);
            articleOption.dataset.prix = String(option.prix_achat);
            articleOption.textContent = `${option.nom} - Achat : ${Number(option.prix_achat).toFixed(2)} DH`;
            articleOption.selected = String(selectedId) === String(option.id);
            select.appendChild(articleOption);
        });
    }

    function updateMontantTotal() {
        const total = [...document.querySelectorAll('.article-row')].reduce((sum, row) => {
            const select = row.querySelector('.article-select');
            const qty = parseInt(row.querySelector('.quantite-input').value || 0, 10);
            const price = parseFloat(select.selectedOptions[0]?.dataset.prix || 0);
            return sum + (qty * price);
        }, 0);

        document.getElementById('commande-total').textContent = total.toFixed(2);
    }

    function addArticleRow(selectedId = '') {
        const row = document.createElement('div');
        row.className = 'article-row grid grid-cols-1 md:grid-cols-[2fr_1fr_160px_40px] gap-3 items-end p-4 border border-gray-200 rounded-lg bg-gray-50';
        const index = articleIndex++;

        const articleField = document.createElement('div');
        const articleLabel = document.createElement('label');
        articleLabel.className = 'block text-sm font-medium text-gray-700 mb-2';
        articleLabel.htmlFor = `article-select-${index}`;
        articleLabel.textContent = 'Article';
        const select = document.createElement('select');
        select.id = articleLabel.htmlFor;
        select.name = `articles[${index}][article_id]`;
        select.className = 'article-select w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent';
        select.required = true;
        buildArticleOptions(select, selectedId);
        articleField.append(articleLabel, select);

        const quantityField = document.createElement('div');
        const quantityLabel = document.createElement('label');
        quantityLabel.className = 'block text-sm font-medium text-gray-700 mb-2';
        quantityLabel.htmlFor = `article-quantity-${index}`;
        quantityLabel.textContent = 'Quantité';
        const quantityInput = document.createElement('input');
        quantityInput.id = quantityLabel.htmlFor;
        quantityInput.type = 'number';
        quantityInput.name = `articles[${index}][quantite]`;
        quantityInput.className = 'quantite-input w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent';
        quantityInput.min = '1';
        quantityInput.value = '1';
        quantityInput.required = true;
        quantityField.append(quantityLabel, quantityInput);

        const priceField = document.createElement('div');
        const priceLabel = document.createElement('label');
        priceLabel.className = 'block text-sm font-medium text-gray-700 mb-2';
        priceLabel.htmlFor = `article-price-${index}`;
        priceLabel.textContent = 'Prix unitaire';
        const unitPriceInput = document.createElement('input');
        unitPriceInput.id = priceLabel.htmlFor;
        unitPriceInput.type = 'number';
        unitPriceInput.name = `articles[${index}][prix_unitaire]`;
        unitPriceInput.min = '0';
        unitPriceInput.step = '0.01';
        unitPriceInput.className = 'unit-price-input w-full px-4 py-2 border border-gray-300 rounded-lg';
        unitPriceInput.value = '0.00';
        unitPriceInput.required = true;
        priceField.append(priceLabel, unitPriceInput);

        const removeField = document.createElement('div');
        removeField.className = 'pb-2';
        const removeButton = document.createElement('button');
        removeButton.type = 'button';
        removeButton.className = 'remove-article-row w-10 h-10 rounded-lg border border-red-200 text-red-600 hover:bg-red-50';
        removeButton.title = 'Supprimer';
        removeButton.textContent = '×';
        removeField.appendChild(removeButton);

        row.append(articleField, quantityField, priceField, removeField);

        select.addEventListener('change', function() {
            const selected = this.selectedOptions[0];
            const price = parseFloat(selected?.dataset.prix || 0);
            unitPriceInput.value = Number(price).toFixed(2);
            updateMontantTotal();
        });

        quantityInput.addEventListener('input', updateMontantTotal);
        removeButton.addEventListener('click', function() {
            row.remove();
            updateMontantTotal();
        });

        articleRows.appendChild(row);

        if (selectedId) {
            select.dispatchEvent(new Event('change'));
        }
    }

    addArticleBtn.addEventListener('click', () => addArticleRow());
    addArticleRow();
</script>
@endsection