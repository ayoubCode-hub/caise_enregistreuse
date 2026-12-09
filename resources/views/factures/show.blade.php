@extends('layouts.app')

@section('title', __('Invoice details'))

@section('content')
<div class="max-w-4xl mx-auto">
    <div class="bg-white rounded-xl shadow-md overflow-hidden">
        <div class="bg-gradient-to-r from-blue-600 to-indigo-700 px-6 py-4 flex justify-between items-center">
            <h2 class="text-xl font-bold text-white">{{ __('Facture #') }}{{ $facture->numero_facture }}</h2>
            <span class="px-3 py-1 rounded-full text-sm font-semibold bg-{{ $facture->statut === 'payee' ? 'green' : ($facture->statut === 'annulee' ? 'red' : 'yellow') }}-100 text-{{ $facture->statut === 'payee' ? 'green' : ($facture->statut === 'annulee' ? 'red' : 'yellow') }}-800">
                {{ ucfirst($facture->statut) }}
            </span>
        </div>
        <div class="p-6">
            @if(session('success'))
                <div role="status" class="mb-6 rounded-lg border border-green-200 bg-green-50 px-4 py-3 text-green-800">
                    {{ session('success') }}
                </div>
            @endif
            @if($errors->any())
                <div role="alert" class="mb-6 rounded-lg border border-red-200 bg-red-50 px-4 py-3 text-red-800">
                    {{ $errors->first() }}
                </div>
            @endif

            <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mb-6">
                <div class="bg-gray-50 rounded-lg p-4">
                    <h3 class="text-lg font-semibold text-gray-800 mb-3">{{ __('Informations Client') }}</h3>
                    <div class="space-y-2">
                        <p><span class="text-gray-600">{{ __('Nom:') }}</span> <span class="font-medium">{{ $facture->client_nom ?? 'Client anonyme' }}</span></p>
                        <p><span class="text-gray-600">{{ __('Email:') }}</span> <span class="font-medium">{{ $facture->client_email ?? '-' }}</span></p>
                        <p><span class="text-gray-600">{{ __('Téléphone:') }}</span> <span class="font-medium">{{ $facture->client_telephone ?? '-' }}</span></p>
                    </div>
                </div>
                <div class="bg-gray-50 rounded-lg p-4">
                    <h3 class="text-lg font-semibold text-gray-800 mb-3">{{ __('Informations Facture') }}</h3>
                    <div class="space-y-2">
                        <p><span class="text-gray-600">{{ __('Date:') }}</span> <span class="font-medium">{{ $facture->created_at->format('d/m/Y H:i') }}</span></p>
                        <p><span class="text-gray-600">{{ __('Statut:') }}</span> <span class="font-medium">{{ ucfirst($facture->statut) }}</span></p>
                        <p><span class="text-gray-600">{{ __('Notes:') }}</span> <span class="font-medium">{{ $facture->notes ?? '-' }}</span></p>
                    </div>
                </div>
            </div>

            <h3 class="text-lg font-semibold text-gray-800 mb-3">{{ __('Articles') }}</h3>
            <div class="overflow-x-auto mb-6">
                <table class="min-w-full divide-y divide-gray-200">
                    <thead class="bg-gray-50">
                        <tr>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">{{ __('Produit') }}</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">{{ __('Référence') }}</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">{{ __('Prix Unitaire') }}</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">{{ __('Quantité') }}</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">{{ __('Prix Total') }}</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">{{ __('Retour / remboursement') }}</th>
                        </tr>
                    </thead>
                    <tbody class="bg-white divide-y divide-gray-200">
                        @foreach($facture->ligneFactures as $ligne)
                            <tr>
                                <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">{{ $ligne->article?->nom ?? 'Produit supprimé' }}</td>
                                <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">{{ $ligne->article?->code_barre ?? '-' }}</td>
                                <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">{{ number_format($ligne->prix_unitaire, 2) }} DH</td>
                                <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">{{ $ligne->quantite }}</td>
                                <td class="px-6 py-4 whitespace-nowrap text-sm font-semibold text-blue-600">{{ number_format($ligne->prix_total, 2) }} DH</td>
                                <td class="px-6 py-4 text-sm">
                                    @php($retournable = $ligne->quantiteRetournable())
                                    @if($retournable <= 0)
                                        <span class="font-medium text-gray-700">{{ __('Retourné') }}</span>
                                        <div class="text-gray-500">{{ __('Remboursé : DH') }}</div>
                                    @elseif($facture->statut === 'payee' && auth()->user()->peutAnnulerFacture())
                                        @if($ligne->quantite_retournee > 0)
                                            <div class="mb-2 text-xs font-medium text-amber-700">{{ __('Partiellement retourné (:retournees/:total)', ['retournees' => $ligne->quantite_retournee, 'total' => $ligne->quantite]) }}</div>
                                        @endif
                                        <form action="{{ route('caisse.return-item', [$facture, $ligne]) }}" method="POST" class="min-w-52 space-y-2" onsubmit="return confirm('Confirmer le retour et le remboursement ?');">
                                            @csrf
                                            <label for="quantite-retour-{{ $ligne->id }}" class="block text-xs font-medium text-gray-600">{{ __('Quantité à retourner') }} ({{ $retournable }} {{ __('disponible(s)') }})</label>
                                            <input
                                                id="quantite-retour-{{ $ligne->id }}"
                                                name="quantite"
                                                type="number"
                                                min="1"
                                                max="{{ $retournable }}"
                                                value="{{ $retournable }}"
                                                class="w-full rounded-lg border border-gray-300 px-3 py-2 text-sm"
                                            >
                                            <label for="motif-retour-{{ $ligne->id }}" class="sr-only">{{ __('Motif du retour') }}</label>
                                            <input
                                                id="motif-retour-{{ $ligne->id }}"
                                                name="motif"
                                                type="text"
                                                maxlength="1000"
                                                required
                                                placeholder="{{ __('Motif du retour') }}"
                                                class="w-full rounded-lg border border-gray-300 px-3 py-2 text-sm"
                                            >
                                            <button type="submit" class="w-full rounded-lg bg-red-600 px-3 py-2 text-sm font-medium text-white transition-colors hover:bg-red-700">
                                                {{ __('Retourner et rembourser') }}
                                            </button>
                                        </form>
                                    @else
                                        <span class="text-gray-400">—</span>
                                    @endif
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                    <tfoot class="bg-gray-50">
                        <tr>
                            <td colspan="5" class="px-6 py-3 text-right text-sm font-medium text-gray-900">{{ __('Total:') }}</td>
                            <td class="px-6 py-3 text-right text-sm font-bold text-gray-900">{{ number_format($facture->montant_total, 2) }} DH</td>
                        </tr>
                        <tr>
                            <td colspan="5" class="px-6 py-3 text-right text-sm font-medium text-gray-900">{{ __('Payé:') }}</td>
                            <td class="px-6 py-3 text-right text-sm font-bold text-green-600">{{ number_format($facture->montant_paye, 2) }} DH</td>
                        </tr>
                        <tr>
                            <td colspan="5" class="px-6 py-3 text-right text-sm font-medium text-gray-900">{{ __('Reste à payer:') }}</td>
                            <td class="px-6 py-3 text-right text-sm font-bold text-red-600">{{ number_format($facture->montant_restant, 2) }} DH</td>
                        </tr>
                    </tfoot>
                </table>
            </div>

            @if($facture->paiements->isNotEmpty())
                <div class="mt-6 border-t border-gray-200 pt-4">
                    <h3 class="text-sm font-semibold text-gray-700 mb-3">{{ __('Historique des paiements') }}</h3>
                    <table class="min-w-full divide-y divide-gray-200">
                        <thead class="bg-gray-50">
                            <tr>
                                <th class="px-4 py-2 text-left text-xs font-medium text-gray-500 uppercase">{{ __('Date') }}</th>
                                <th class="px-4 py-2 text-left text-xs font-medium text-gray-500 uppercase">{{ __('Mode') }}</th>
                                <th class="px-4 py-2 text-right text-xs font-medium text-gray-500 uppercase">{{ __('Montant') }}</th>
                                <th class="px-4 py-2 text-left text-xs font-medium text-gray-500 uppercase">{{ __('Utilisateur') }}</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-gray-200">
                            @foreach($facture->paiements->sortBy('created_at') as $paiement)
                                <tr>
                                    <td class="px-4 py-2 text-sm text-gray-700">{{ $paiement->created_at->format('d/m/Y H:i') }}</td>
                                    <td class="px-4 py-2 text-sm text-gray-700">{{ __(ucfirst($paiement->mode_paiement)) }}</td>
                                    <td class="px-4 py-2 text-sm font-semibold text-green-600 text-right">{{ number_format($paiement->montant, 2) }} DH</td>
                                    <td class="px-4 py-2 text-sm text-gray-500">{{ $paiement->user?->name ?? '—' }}</td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            @endif

            <div class="flex flex-wrap gap-3">
                @if($facture->statut === 'en_attente')
                    <form action="{{ route('factures.mark-as-paid', $facture->id) }}" method="POST" class="inline">
                        @csrf
                        <label for="mode-paiement-{{ $facture->id }}" class="sr-only">{{ __('Mode de paiement') }}</label>
                        <select id="mode-paiement-{{ $facture->id }}" name="mode_paiement" class="rounded-lg border border-gray-300 px-3 py-2">
                            <option value="especes">{{ __('Espèces') }}</option>
                            <option value="carte">{{ __('Carte') }}</option>
                            <option value="cheque">{{ __('Chèque') }}</option>
                        </select>
                        <button type="submit" class="px-4 py-2 bg-green-600 text-white rounded-lg hover:bg-green-700 transition-colors font-medium" onclick="return confirm('Marquer cette facture comme payée?')">
                            {{ __('Marquer comme payée') }}
                        </button>
                    </form>
                @endif
                @if((auth()->user()->isGerant() || auth()->user()->isAdministrateur()) && $facture->statut !== 'annulee')
                <a href="{{ route('factures.edit', $facture->id) }}" class="px-4 py-2 bg-yellow-500 text-white rounded-lg hover:bg-yellow-600 transition-colors font-medium">
                    {{ __('Modifier') }}
                </a>
                @endif
                <a href="{{ route('factures.pdf', $facture->id) }}" class="px-4 py-2 bg-slate-700 text-white rounded-lg hover:bg-slate-800 transition-colors font-medium" target="_blank">
                    {{ __('Télécharger PDF') }}
                </a>
                <a href="{{ route('factures.index') }}" class="px-4 py-2 border border-gray-300 rounded-lg text-gray-700 hover:bg-gray-50 transition-colors">
                    {{ __('Retour') }}
                </a>
            </div>
        </div>
    </div>
</div>
@endsection