<div>
    <label for="article-category" class="mb-2 block text-sm font-medium text-gray-700">{{ __('Catégorie') }}</label>
    <div class="flex gap-2">
        <select id="article-category" name="categorie" class="min-w-0 flex-1 rounded-lg border border-gray-300 px-4 py-2 focus:border-transparent focus:ring-2 focus:ring-blue-500">
            <option value="">{{ __('Sélectionner une catégorie') }}</option>
            @foreach($categories as $category)
                <option value="{{ $category->nom }}" @selected(old('categorie', $selectedCategory ?? '') === $category->nom)>{{ $category->nom }}</option>
            @endforeach
        </select>
        <button type="button" id="show-add-category" class="shrink-0 rounded-lg border border-blue-600 px-3 py-2 text-sm font-medium text-blue-700 hover:bg-blue-50">
            {{ __('Ajouter catégorie') }}
        </button>
    </div>
    @error('categorie')
        <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
    @enderror

    <div id="add-category-form" class="mt-3 hidden rounded-lg border border-gray-200 bg-gray-50 p-3">
        <label for="new-category-name" class="mb-2 block text-sm font-medium text-gray-700">{{ __('Nom de la nouvelle catégorie') }}</label>
        <div class="flex gap-2">
            <input id="new-category-name" type="text" maxlength="100" class="min-w-0 flex-1 rounded-lg border border-gray-300 px-3 py-2 focus:ring-2 focus:ring-blue-500">
            <button type="button" id="save-category" class="rounded-lg bg-blue-600 px-3 py-2 text-sm font-medium text-white hover:bg-blue-700">{{ __('Enregistrer') }}</button>
            <button type="button" id="cancel-add-category" class="rounded-lg border border-gray-300 px-3 py-2 text-sm text-gray-700 hover:bg-white">{{ __('Annuler') }}</button>
        </div>
        <p id="category-error" class="mt-2 hidden text-sm text-red-600"></p>
    </div>
</div>

@once
    @push('scripts')
        <script>
            document.addEventListener('DOMContentLoaded', () => {
                const categorySelect = document.getElementById('article-category');
                const addCategoryForm = document.getElementById('add-category-form');
                const categoryName = document.getElementById('new-category-name');
                const categoryError = document.getElementById('category-error');

                document.getElementById('show-add-category').addEventListener('click', () => {
                    addCategoryForm.classList.remove('hidden');
                    categoryName.focus();
                });

                document.getElementById('cancel-add-category').addEventListener('click', () => {
                    addCategoryForm.classList.add('hidden');
                    categoryName.value = '';
                    categoryError.classList.add('hidden');
                });

                document.getElementById('save-category').addEventListener('click', async () => {
                    const name = categoryName.value.trim();
                    categoryError.classList.add('hidden');

                    if (!name) {
                        categoryError.textContent = @json(__('Saisissez le nom de la catégorie.'));
                        categoryError.classList.remove('hidden');
                        return;
                    }

                    try {
                        const response = await fetch(@json(route('categories.store')), {
                            method: 'POST',
                            headers: {
                                'Content-Type': 'application/json',
                                'Accept': 'application/json',
                                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content,
                            },
                            body: JSON.stringify({ nom: name }),
                        });
                        const result = await response.json();

                        if (!response.ok) {
                            throw new Error(result.errors?.nom?.[0] || result.message || @json(__("Impossible d’ajouter cette catégorie.")));
                        }

                        const option = new Option(result.nom, result.nom, true, true);
                        categorySelect.add(option);
                        categoryName.value = '';
                        addCategoryForm.classList.add('hidden');
                    } catch (error) {
                        categoryError.textContent = error.message;
                        categoryError.classList.remove('hidden');
                    }
                });
            });
        </script>
    @endpush
@endonce
