@extends('layouts.app')

@section('title', __('Inventaires'))
@section('page-title', __('Inventaires physiques'))
@section('page-description', __('Comptage physique du stock et ajustements.'))

@section('content')
    <div class="space-y-6">
        <div class="bg-white rounded-xl shadow-sm border border-gray-200 p-6">
            <form method="POST" action="{{ route('inventaires.store') }}" class="flex flex-wrap items-end gap-3">
                @csrf
                <div class="flex-1 min-w-64">
                    <label for="notes" class="block text-sm font-medium text-gray-700 mb-1">{{ __('Notes (optionnel)') }}</label>
                    <input type="text" id="notes" name="notes" maxlength="1000" class="w-full rounded-lg border border-gray-300 px-3 py-2 text-sm" placeholder="{{ __('Ex : inventaire de fin de mois') }}">
                </div>
                <button type="submit" class="bg-blue-600 hover:bg-blue-700 text-white px-4 py-2 rounded-lg text-sm font-medium">
                    {{ __('Nouvel inventaire') }}
                </button>
            </form>
            <p class="mt-2 text-xs text-gray-500">{{ __('Un inventaire capture le stock théorique actuel de tous les articles. Vous pourrez ensuite saisir les quantités comptées et valider les ajustements.') }}</p>
        </div>

        <div class="bg-white rounded-xl shadow-sm border border-gray-200 overflow-hidden">
            <table class="min-w-full divide-y divide-gray-200">
                <thead class="bg-gray-50">
                    <tr>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">{{ __('Numéro') }}</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">{{ __('Date') }}</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">{{ __('Créé par') }}</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">{{ __('Statut') }}</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">{{ __('Validé le') }}</th>
                        <th class="px-6 py-3 text-right text-xs font-medium text-gray-500 uppercase">{{ __('Actions') }}</th>
                    </tr>
                </thead>
                <tbody class="bg-white divide-y divide-gray-200">
                    @forelse($inventaires as $inventaire)
                        <tr>
                            <td class="px-6 py-4 text-sm font-medium text-gray-900">{{ $inventaire->numero }}</td>
                            <td class="px-6 py-4 text-sm text-gray-900">{{ $inventaire->created_at->format('d/m/Y H:i') }}</td>
                            <td class="px-6 py-4 text-sm text-gray-900">{{ $inventaire->user?->name ?? '—' }}</td>
                            <td class="px-6 py-4">
                                @if($inventaire->estValide())
                                    <span class="inline-flex items-center px-2.5 py-1 rounded-full text-xs font-semibold bg-green-100 text-green-800">{{ __('Validé') }}</span>
                                @else
                                    <span class="inline-flex items-center px-2.5 py-1 rounded-full text-xs font-semibold bg-yellow-100 text-yellow-800">{{ __('Brouillon') }}</span>
                                @endif
                            </td>
                            <td class="px-6 py-4 text-sm text-gray-900">{{ $inventaire->validated_at?->format('d/m/Y H:i') ?? '—' }}</td>
                            <td class="px-6 py-4 text-right">
                                <a href="{{ route('inventaires.show', $inventaire) }}" class="text-blue-600 hover:text-blue-800 text-sm font-medium">{{ __('Ouvrir') }}</a>
                            </td>
                        </tr>
                    @empty
                        <tr><td colspan="6" class="px-6 py-10 text-center text-sm text-gray-500">{{ __('Aucun inventaire. Créez le premier pour comparer le stock théorique au stock compté.') }}</td></tr>
                    @endforelse
                </tbody>
            </table>
            <div class="px-6 py-4 border-t border-gray-200">{{ $inventaires->links() }}</div>
        </div>
    </div>
@endsection
