@extends('layouts.app')

@section('title', __('Edit invoice'))

@section('content')
<div class="max-w-4xl mx-auto">
    <div class="bg-white rounded-xl shadow-md overflow-hidden">
        <div class="bg-gradient-to-r from-blue-600 to-indigo-700 px-6 py-4">
            <h2 class="text-xl font-bold text-white">{{ __('Modifier la Facture #') }}{{ $facture->numero_facture }}</h2>
        </div>
        <div class="p-6">
            <form action="{{ route('factures.update', $facture->id) }}" method="POST">
                @csrf
                @method('PUT')

                <div class="grid grid-cols-1 md:grid-cols-3 gap-4 mb-6">
                    <div>
                        <label for="client_nom" class="block text-sm font-medium text-gray-700 mb-1">{{ __('Nom du Client') }}</label>
                        <input type="text" id="client_nom" name="client_nom" value="{{ old('client_nom', $facture->client_nom) }}"
                            class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent @error('client_nom') border-red-500 @enderror">
                        @error('client_nom')
                            <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                        @enderror
                    </div>
                    <div>
                        <label for="client_email" class="block text-sm font-medium text-gray-700 mb-1">{{ __('Email') }}</label>
                        <input type="email" id="client_email" name="client_email" value="{{ old('client_email', $facture->client_email) }}"
                            class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent @error('client_email') border-red-500 @enderror">
                        @error('client_email')
                            <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                        @enderror
                    </div>
                    <div>
                        <label for="client_telephone" class="block text-sm font-medium text-gray-700 mb-1">{{ __('Téléphone') }}</label>
                        <input type="text" id="client_telephone" name="client_telephone" value="{{ old('client_telephone', $facture->client_telephone) }}"
                            class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent @error('client_telephone') border-red-500 @enderror">
                        @error('client_telephone')
                            <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                        @enderror
                    </div>
                </div>

                <div class="mb-6">
                    <label for="notes" class="block text-sm font-medium text-gray-700 mb-1">{{ __('Notes') }}</label>
                    <textarea id="notes" name="notes" rows="2"
                        class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent @error('notes') border-red-500 @enderror">{{ old('notes', $facture->notes) }}</textarea>
                    @error('notes')
                        <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                    @enderror
                </div>

                <hr class="my-6">

                <div class="grid grid-cols-1 md:grid-cols-2 gap-4 mb-6">
                    <div>
                        <label for="montant_paye" class="block text-sm font-medium text-gray-700 mb-1">{{ __('Montant Payé ( DH)') }}</label>
                        <input type="number" step="0.01" min="0" max="{{ max((float) $facture->montant_paye, (float) $facture->montant_net) }}" id="montant_paye" name="montant_paye" value="{{ old('montant_paye', $facture->montant_paye) }}" required
                            class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent @error('montant_paye') border-red-500 @enderror">
                        @error('montant_paye')
                            <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                        @enderror
                    </div>
                    <div>
                        <label for="mode_paiement" class="block text-sm font-medium text-gray-700 mb-1">{{ __('Mode du nouveau paiement') }}</label>
                        <select id="mode_paiement" name="mode_paiement" class="w-full rounded-lg border border-gray-300 px-4 py-2">
                            <option value="especes">{{ __('Espèces') }}</option>
                            <option value="carte">{{ __('Carte') }}</option>
                            <option value="cheque">{{ __('Chèque') }}</option>
                        </select>
                    </div>
                    <div>
                        <label for="statut" class="block text-sm font-medium text-gray-700 mb-1">{{ __('Statut') }}</label>
                        <select id="statut" name="statut" required
                            class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent @error('statut') border-red-500 @enderror">
                            <option value="en_attente" {{ $facture->statut === 'en_attente' ? 'selected' : '' }}>{{ __('En attente') }}</option>
                            <option value="payee" {{ $facture->statut === 'payee' ? 'selected' : '' }}>{{ __('Payée') }}</option>
                        </select>
                        @error('statut')
                            <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                        @enderror
                    </div>
                </div>

                <div class="bg-gray-50 rounded-lg p-4 mb-6">
                    <p class="mb-2 text-sm text-gray-600">{{ __('L’annulation complète se fait depuis le bouton dédié pour garantir la remise en stock.') }}</p>
                    <h3 class="text-lg font-semibold text-gray-800 mb-2">{{ __('Résumé de la Facture') }}</h3>
                    <div class="grid grid-cols-2 gap-4">
                        <p><span class="text-gray-600">{{ __('Total:') }}</span> <span class="font-bold text-blue-600">{{ number_format($facture->montant_total, 2) }} DH</span></p>
                        <p><span class="text-gray-600">{{ __('Reste à payer:') }}</span> <span class="font-bold text-red-600">{{ number_format($facture->montant_restant, 2) }} DH</span></p>
                    </div>
                </div>

                <div class="flex justify-between">
                    <a href="{{ route('factures.show', $facture->id) }}" class="px-4 py-2 border border-gray-300 rounded-lg text-gray-700 hover:bg-gray-50 transition-colors">
                        {{ __('Annuler') }}
                    </a>
                    <button type="submit" class="px-6 py-2 bg-blue-600 text-white rounded-lg hover:bg-blue-700 transition-colors font-medium">
                        {{ __('Mettre à jour') }}
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection