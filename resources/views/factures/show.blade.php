@extends('layouts.app')

@section('title', 'Détails de la Facture')

@section('content')
<div class="max-w-4xl mx-auto">
    <div class="bg-white rounded-xl shadow-md overflow-hidden">
        <div class="bg-gradient-to-r from-blue-600 to-indigo-700 px-6 py-4 flex justify-between items-center">
            <h2 class="text-xl font-bold text-white">Facture #{{ $facture->numero_facture }}</h2>
            <span class="px-3 py-1 rounded-full text-sm font-semibold bg-{{ $facture->statut === 'payee' ? 'green' : ($facture->statut === 'annulee' ? 'red' : 'yellow') }}-100 text-{{ $facture->statut === 'payee' ? 'green' : ($facture->statut === 'annulee' ? 'red' : 'yellow') }}-800">
                {{ ucfirst($facture->statut) }}
            </span>
        </div>
        <div class="p-6">
            <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mb-6">
                <div class="bg-gray-50 rounded-lg p-4">
                    <h3 class="text-lg font-semibold text-gray-800 mb-3">Informations Client</h3>
                    <div class="space-y-2">
                        <p><span class="text-gray-600">Nom:</span> <span class="font-medium">{{ $facture->client_nom ?? 'Client anonyme' }}</span></p>
                        <p><span class="text-gray-600">Email:</span> <span class="font-medium">{{ $facture->client_email ?? '-' }}</span></p>
                        <p><span class="text-gray-600">Téléphone:</span> <span class="font-medium">{{ $facture->client_telephone ?? '-' }}</span></p>
                    </div>
                </div>
                <div class="bg-gray-50 rounded-lg p-4">
                    <h3 class="text-lg font-semibold text-gray-800 mb-3">Informations Facture</h3>
                    <div class="space-y-2">
                        <p><span class="text-gray-600">Date:</span> <span class="font-medium">{{ $facture->created_at->format('d/m/Y H:i') }}</span></p>
                        <p><span class="text-gray-600">Statut:</span> <span class="font-medium">{{ ucfirst($facture->statut) }}</span></p>
                        <p><span class="text-gray-600">Notes:</span> <span class="font-medium">{{ $facture->notes ?? '-' }}</span></p>
                    </div>
                </div>
            </div>

            <h3 class="text-lg font-semibold text-gray-800 mb-3">Articles</h3>
            <div class="overflow-x-auto mb-6">
                <table class="min-w-full divide-y divide-gray-200">
                    <thead class="bg-gray-50">
                        <tr>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Produit</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Référence</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Prix Unitaire</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Quantité</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Prix Total</th>
                        </tr>
                    </thead>
                    <tbody class="bg-white divide-y divide-gray-200">
                        @foreach($facture->ligneFactures as $ligne)
                            <tr>
                                <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">{{ $ligne->article?->nom ?? 'Produit supprimé' }}</td>
                                <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">{{ $ligne->article?->code_barre ?? '-' }}</td>
                                <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">{{ number_format($ligne->prix_unitaire, 2) }} €</td>
                                <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">{{ $ligne->quantite }}</td>
                                <td class="px-6 py-4 whitespace-nowrap text-sm font-semibold text-blue-600">{{ number_format($ligne->prix_total, 2) }} €</td>
                            </tr>
                        @endforeach
                    </tbody>
                    <tfoot class="bg-gray-50">
                        <tr>
                            <td colspan="4" class="px-6 py-3 text-right text-sm font-medium text-gray-900">Total:</td>
                            <td class="px-6 py-3 text-right text-sm font-bold text-gray-900">{{ number_format($facture->montant_total, 2) }} €</td>
                        </tr>
                        <tr>
                            <td colspan="4" class="px-6 py-3 text-right text-sm font-medium text-gray-900">Payé:</td>
                            <td class="px-6 py-3 text-right text-sm font-bold text-green-600">{{ number_format($facture->montant_paye, 2) }} €</td>
                        </tr>
                        <tr>
                            <td colspan="4" class="px-6 py-3 text-right text-sm font-medium text-gray-900">Reste à payer:</td>
                            <td class="px-6 py-3 text-right text-sm font-bold text-red-600">{{ number_format($facture->montant_restant, 2) }} €</td>
                        </tr>
                    </tfoot>
                </table>
            </div>

            <div class="flex flex-wrap gap-3">
                @if($facture->statut !== 'payee')
                    <form action="{{ route('factures.mark-as-paid', $facture->id) }}" method="POST" class="inline">
                        @csrf
                        <button type="submit" class="px-4 py-2 bg-green-600 text-white rounded-lg hover:bg-green-700 transition-colors font-medium" onclick="return confirm('Marquer cette facture comme payée?')">
                            Marquer comme payée
                        </button>
                    </form>
                @endif
                <a href="{{ route('factures.edit', $facture->id) }}" class="px-4 py-2 bg-yellow-500 text-white rounded-lg hover:bg-yellow-600 transition-colors font-medium">
                    Modifier
                </a>
                <a href="{{ route('factures.index') }}" class="px-4 py-2 border border-gray-300 rounded-lg text-gray-700 hover:bg-gray-50 transition-colors">
                    Retour
                </a>
            </div>
        </div>
    </div>
</div>
@endsection