@extends('layouts.app')

@section('title', __('Register session'))
@section('page-title', __('Register session details'))
@section('page-description', __('Track the opening float, sales, and cash difference'))

@section('content')
<div class="space-y-6">
    <div class="bg-white rounded-xl shadow-sm border border-gray-200 p-6">
        <div class="flex flex-col md:flex-row md:items-center md:justify-between gap-4">
            <div>
                <p class="text-sm font-medium text-blue-600">{{ __('Session #') }}{{ $session->id }}</p>
                <h2 class="text-2xl font-bold text-gray-900 mt-1">
                    {{ $session->user?->name ?? 'Utilisateur non rattaché' }}
                </h2>
            </div>

            <div class="flex items-center gap-2">
                @if($session->statut === 'ouverte')
                    <span class="inline-flex items-center px-3 py-1 rounded-full text-sm font-semibold bg-green-100 text-green-800">
                        {{ __('Ouverte') }}
                    </span>
                @else
                    <span class="inline-flex items-center px-3 py-1 rounded-full text-sm font-semibold bg-gray-100 text-gray-800">
                        {{ __('Fermée') }}
                    </span>
                @endif

                @if($session->statut === 'ouverte')
                    <div class="flex items-center gap-3">
                        <form method="POST" action="{{ route('caisse-sessions.fermer', $session) }}" class="flex items-center gap-2">
                            @csrf
                            <div class="relative">
                                <input type="number" name="fond_final" step="0.01" min="0" required
                                       placeholder="{{ __('Fond final') }}"
                                       class="w-40 px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-red-500 focus:border-red-400 text-sm">
                            </div>
                            <input type="text" name="motif_ecart" maxlength="500" placeholder="{{ __('Motif écart (obligatoire si écart)') }}"
                                   class="w-56 px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-red-500 focus:border-red-400 text-sm">
                            <textarea name="notes" rows="1" placeholder="Notes (optionnel)"
                                      class="w-52 px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-red-500 focus:border-red-400 text-sm resize-none"></textarea>
                            <button type="submit" class="bg-red-600 hover:bg-red-700 text-white px-4 py-2 rounded-lg text-sm font-medium">
                                {{ __('Fermer la caisse') }}
                            </button>
                        </form>
                    </div>
                @endif
            </div>
        </div>
    </div>

    <div class="grid grid-cols-1 md:grid-cols-2 xl:grid-cols-4 gap-4">
        <div class="bg-white rounded-xl shadow-sm border border-gray-200 p-5">
            <p class="text-sm text-gray-500">{{ __('Ouverture') }}</p>
            <p class="mt-2 text-xl font-bold text-gray-900">
                {{ $session->ouverture_at ? $session->ouverture_at->format('d/m/Y H:i') : '-' }}
            </p>
        </div>

        <div class="bg-white rounded-xl shadow-sm border border-gray-200 p-5">
            <p class="text-sm text-gray-500">{{ __('Fermeture') }}</p>
            <p class="mt-2 text-xl font-bold text-gray-900">
                {{ $session->fermeture_at ? $session->fermeture_at->format('d/m/Y H:i') : '-' }}
            </p>
        </div>

        <div class="bg-white rounded-xl shadow-sm border border-gray-200 p-5">
            <p class="text-sm text-gray-500">{{ __('Fond initial') }}</p>
            <p class="mt-2 text-xl font-bold text-gray-900">{{ number_format($session->fond_initial, 2) }} DH</p>
        </div>

        <div class="bg-white rounded-xl shadow-sm border border-gray-200 p-5">
            <p class="text-sm text-gray-500">{{ __('Écart') }}</p>
            <p class="mt-2 text-xl font-bold {{ $session->ecart !== null && $session->ecart != 0 ? 'text-red-600' : 'text-green-600' }}">
                {{ $session->ecart !== null ? number_format($session->ecart, 2) . ' DH' : '-' }}
            </p>
        </div>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
        <div class="bg-white rounded-xl shadow-sm border border-gray-200 p-6">
            <h3 class="text-lg font-semibold text-gray-900 mb-4">{{ __('Résumé financier') }}</h3>
            <div class="space-y-3">
                <div class="flex justify-between text-gray-600">
                    <span>{{ __('Total ventes') }}</span>
                    <span class="font-medium">{{ number_format($session->total_ventes, 2) }} DH</span>
                </div>
                <div class="flex justify-between text-gray-600">
                    <span>{{ __('Espèces') }}</span>
                    <span class="font-medium">{{ number_format($session->total_especes, 2) }} DH</span>
                </div>
                <div class="flex justify-between text-gray-600">
                    <span>{{ __('Carte') }}</span>
                    <span class="font-medium">{{ number_format($session->total_carte, 2) }} DH</span>
                </div>
                <div class="flex justify-between text-gray-600">
                    <span>{{ __('Chèque') }}</span>
                    <span class="font-medium">{{ number_format($session->total_cheque, 2) }} DH</span>
                </div>
                <div class="border-t pt-3 flex justify-between text-gray-900 font-bold">
                    <span>{{ __('Fond final') }}</span>
                    <span>{{ number_format((float) ($session->fond_initial + $session->total_ventes), 2) }} DH</span>
                </div>
            </div>
        </div>

        <div class="bg-white rounded-xl shadow-sm border border-gray-200 p-6">
            <h3 class="text-lg font-semibold text-gray-900 mb-4">{{ __('Notes') }}</h3>
            <div class="rounded-lg bg-gray-50 p-4 text-gray-700 min-h-32">
                {{ $session->notes ?: 'Aucune note pour cette session.' }}
            </div>
        </div>
    </div>

    <div class="bg-white rounded-xl shadow-sm border border-gray-200 p-6">
        <div class="flex items-center justify-between mb-4">
            <h3 class="text-lg font-semibold text-gray-900">{{ __('Factures associées') }}</h3>
            <a href="{{ route('caisse-sessions.index') }}" class="text-sm text-blue-600 hover:text-blue-800">{{ __('Retour à la liste') }}</a>
        </div>

        @if($session->factures && $session->factures->isNotEmpty())
            <div class="overflow-x-auto">
                <table class="min-w-full divide-y divide-gray-200">
                    <thead class="bg-gray-50">
                        <tr>
                            <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase">#</th>
                            <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase">{{ __('Client') }}</th>
                            <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase">{{ __('Montant') }}</th>
                            <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase">{{ __('Statut') }}</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-200">
                        @foreach($session->factures as $facture)
                            <tr>
                                <td class="px-4 py-3 text-sm text-gray-900">{{ $facture->numero_facture }}</td>
                                <td class="px-4 py-3 text-sm text-gray-900">{{ $facture->client?->nom ?? $facture->client_nom ?? 'Client non renseigné' }}</td>
                                <td class="px-4 py-3 text-sm text-gray-900">{{ number_format($facture->montant_net, 2) }} DH</td>
                                <td class="px-4 py-3 text-sm">
                                    <span class="inline-flex px-2 py-1 rounded-full text-xs font-semibold {{ $facture->statut === 'payee' ? 'bg-green-100 text-green-800' : 'bg-yellow-100 text-yellow-800' }}">
                                        {{ $facture->statut }}
                                    </span>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        @else
            <div class="text-center py-8 text-gray-500">
                {{ __('Aucune facture associée à cette session.') }}
            </div>
        @endif
    </div>
</div>
@endsection
