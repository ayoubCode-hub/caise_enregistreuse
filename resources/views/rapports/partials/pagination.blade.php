<div class="mt-6 flex flex-col gap-4 border-t border-gray-200 pt-4 sm:flex-row sm:items-center sm:justify-between">
    <p class="text-sm text-gray-600">
        {{ $items->total() }} {{ __('résultat(s)') }} — {{ $items->firstItem() ?? 0 }} {{ __('à') }} {{ $items->lastItem() ?? 0 }}
    </p>
    <div class="flex flex-col gap-3 sm:flex-row sm:items-center">
        <form method="GET" action="{{ request()->url() }}" class="flex items-center gap-2">
            @foreach(request()->except(['page', 'per_page']) as $name => $value)
                <input type="hidden" name="{{ $name }}" value="{{ $value }}">
            @endforeach
            <label for="report-per-page" class="text-sm text-gray-600">{{ __('Résultats par page') }}</label>
            <select id="report-per-page" name="per_page" onchange="this.form.submit()" class="rounded-lg border border-gray-300 px-3 py-2 text-sm">
                @foreach([10, 25, 50, 100] as $pageSize)
                    <option value="{{ $pageSize }}" @selected((int) request('per_page', 10) === $pageSize)>{{ $pageSize }}</option>
                @endforeach
            </select>
        </form>
        {{ $items->links() }}
    </div>
</div>
