@extends('layouts.app')

@section('title', __('Inventaire :numero', ['numero' => $inventaire->numero]))
@section('page-title', $inventaire->numero)
@section('page-description', __('Inventaire physique'))

@section('content')
    <div class="space-y-6">
        <div class="bg-white rounded-xl shadow-sm border border-gray-200 p-6">
            <div class="flex flex-col md:flex-row md:items-center md:justify-between gap-4">
                <div>
                    <p class="text-sm font-medium text-blue-600">{{ __('Inventaire') }}</p>
                    <h2 class="text-2xl font-bold text-gray-900 mt-1">{{ $inventaire->numero }}</h2>
                    <p class="text-sm text-gray-500 mt-1">
                        {{ __('Créé le') }} {{ $inventaire->created_at->format('d/m/Y H:i') }}
                        {{ __('par') }} {{ $inventaire->user?->name ?? '—' }}
                        @if($inventaire->notes) — {{ $inventaire->notes }} @endif
                    </p>
                </div>
                <div>
                    @if($inventaire->estValide())
                        <span class="inline-flex items-center px-3 py-1 rounded-full text-sm font-semibold bg-green-100 text-green-800">{{ __('Validé le') }} {{ $inventaire->validated_at?->format('d/m/Y H:i') }}</span>
                    @else
                        <span class="inline-flex items-center px-3 py-1 rounded-full text-sm font-semibold bg-yellow-100 text-yellow-800">{{ __('Brouillon') }}</span>
                    @endif
                </div>
            </div>
        </div>

        @if(! $inventaire->estValide())
            <form method="POST" action="{{ route('inventaires.saisir', $inventaire) }}">
                @csrf
                <div class="bg-white rounded-xl shadow-sm border border-gray-200 overflow-hidden">
                    <div class="px-6 py-4 border-b border-gray-200 flex items-center justify-between">
                        <h3 class="text-lg font-semibold text-gray-900">{{ __('Quantités comptées') }}</h3>
                        <span class="text-xs text-gray-500">{{ __('Stock théorique capturé à la création') }}</span>
                    </div>
                    <div class="overflow-x-auto">
                        <table class="min-w-full divide-y divide-gray-200">
                            <thead class="bg-gray-50">
                                <tr>
                                    <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase">{{ __('Article') }}</th>
                                    <th class="px-4 py-3 text-right text-xs font-medium text-gray-500 uppercase">{{ __('Stock théorique') }}</th>
                                    <th class="px-4 py-3 text-right text-xs font-medium text-gray-500 uppercase">{{ __('Quantité comptée') }}</th>
                                    <th class="px-4 py-3 text-right text-xs font-medium text-gray-500 uppercase">{{ __('Écart') }}</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-gray-200">
                                @foreach($inventaire->lignes as $ligne)
                                    @php($ecart = $ligne->quantite_comptee === null ? null : $ligne->quantite_comptee - $ligne->quantite_theorique)
                                    <tr>
                                        <td class="px-4 py-3 text-sm font-medium text-gray-900">{{ $ligne->article?->nom ?? '—' }}</td>
                                        <td class="px-4 py-3 text-sm text-gray-900 text-right">{{ $ligne->quantite_theorique }}</td>
                                        <td class="px-4 py-3 text-right">
                                            <input type="number" name="quantites[{{ $ligne->id }}]" min="0" value="{{ $ligne->quantite_comptee ?? '' }}" placeholder="—" class="w-24 rounded-lg border border-gray-300 px-3 py-1.5 text-sm text-right">
                                        </td>
                                        <td class="px-4 py-3 text-sm text-right font-semibold {{ $ecart === null ? 'text-gray-400' : ($ecart === 0 ? 'text-green-600' : ($ecart > 0 ? 'text-blue-600' : 'text-red-600')) }}">
                                            {{ $ecart === null ? '—' : ($ecart > 0 ? '+' : '').$ecart }}
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                    <div class="px-6 py-4 border-t border-gray-200 flex gap-3">
                        <button type="submit" class="bg-slate-800 hover:bg-slate-900 text-white px-4 py-2 rounded-lg text-sm font-medium">{{ __('Enregistrer les comptages') }}</button>
                    </div>
                </div>
            </form>

            <form method="POST" action="{{ route('inventaires.valider', $inventaire) }}" onsubmit="return confirm('{{ __('Valider cet inventaire ? Le stock sera ajusté pour correspondre aux quantités comptées.') }}');">
                @csrf
                <div class="bg-white rounded-xl shadow-sm border border-amber-200 p-6 mt-6">
                    <h3 class="text-lg font-semibold text-gray-900 mb-2">{{ __('Validation et ajustement du stock') }}</h3>
                    <p class="text-sm text-gray-600 mb-4">{{ __('À la validation, chaque article dont la quantité comptée diffère du stock actuel sera ajusté. Chaque ajustement est tracé dans le journal des mouvements de stock.') }}</p>
                    <button type="submit" class="bg-amber-600 hover:bg-amber-700 text-white px-4 py-2 rounded-lg text-sm font-medium">{{ __('Valider l’inventaire') }}</button>
                </div>
            </form>
        @else
            <div class="bg-white rounded-xl shadow-sm border border-gray-200 overflow-hidden">
                <div class="px-6 py-4 border-b border-gray-200">
                    <h3 class="text-lg font-semibold text-gray-900">{{ __('Résultat de l’inventaire') }}</h3>
                </div>
                <div class="overflow-x-auto">
                    <table class="min-w-full divide-y divide-gray-200">
                        <thead class="bg-gray-50">
                            <tr>
                                <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase">{{ __('Article') }}</th>
                                <th class="px-4 py-3 text-right text-xs font-medium text-gray-500 uppercase">{{ __('Stock théorique') }}</th>
                                <th class="px-4 py-3 text-right text-xs font-medium text-gray-500 uppercase">{{ __('Quantité comptée') }}</th>
                                <th class="px-4 py-3 text-right text-xs font-medium text-gray-500 uppercase">{{ __('Écart') }}</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-gray-200">
                            @foreach($inventaire->lignes as $ligne)
                                @php($ecart = $ligne->ecart())
                                <tr>
                                    <td class="px-4 py-3 text-sm font-medium text-gray-900">{{ $ligne->article?->nom ?? '—' }}</td>
                                    <td class="px-4 py-3 text-sm text-gray-900 text-right">{{ $ligne->quantite_theorique }}</td>
                                    <td class="px-4 py-3 text-sm text-gray-900 text-right">{{ $ligne->quantite_comptee ?? '—' }}</td>
                                    <td class="px-4 py-3 text-sm text-right font-semibold {{ $ecart === null ? 'text-gray-400' : ($ecart === 0 ? 'text-green-600' : ($ecart > 0 ? 'text-blue-600' : 'text-red-600')) }}">
                                        {{ $ecart === null ? '—' : ($ecart > 0 ? '+' : '').$ecart }}
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>
        @endif

        <a href="{{ route('inventaires.index') }}" class="inline-block text-sm text-blue-600 hover:text-blue-800">{{ __('← Retour aux inventaires') }}</a>
    </div>
@endsection
