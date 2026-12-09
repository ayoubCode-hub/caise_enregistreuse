@extends('layouts.app')

@section('title', __('Period report'))

@section('content')
<div class="max-w-7xl mx-auto">
    <div class="bg-white rounded-xl shadow-md overflow-hidden">
        <div class="bg-gradient-to-r from-teal-600 to-cyan-700 px-6 py-4">
            <h2 class="text-xl font-bold text-white">{{ __('📅 Rapport Période') }}</h2>
        </div>
        <div class="p-6">
            <form method="GET" action="{{ route('rapports.periode') }}" class="mb-6">
                <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">{{ __('Date début') }}</label>
                        <input type="date" name="date_debut" value="{{ $dateDebut ?? now()->startOfMonth()->format('Y-m-d') }}" class="w-full px-4 py-2 border border-gray-300 rounded-lg">
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">{{ __('Date fin') }}</label>
                        <input type="date" name="date_fin" value="{{ $dateFin ?? now()->format('Y-m-d') }}" class="w-full px-4 py-2 border border-gray-300 rounded-lg">
                    </div>
                    <div class="flex items-end">
                        <button type="submit" class="w-full bg-blue-600 text-white py-2 rounded-lg hover:bg-blue-700">{{ __('Générer') }}</button>
                    </div>
                </div>
            </form>

            @if(isset($factures))
                <div class="grid grid-cols-1 md:grid-cols-3 gap-6 mb-6">
                    <div class="bg-blue-50 rounded-lg p-4">
                        <h3 class="text-sm font-medium text-gray-600 mb-1">{{ __('Total Ventes') }}</h3>
                        <p class="text-2xl font-bold text-blue-600">{{ number_format($totalVentes, 2) }} DH</p>
                    </div>
                    <div class="bg-green-50 rounded-lg p-4">
                        <h3 class="text-sm font-medium text-gray-600 mb-1">{{ __('Total Articles') }}</h3>
                        <p class="text-2xl font-bold text-green-600">{{ $totalArticles }}</p>
                    </div>
                    <div class="bg-purple-50 rounded-lg p-4">
                        <h3 class="text-sm font-medium text-gray-600 mb-1">{{ __('Nombre de Factures') }}</h3>
                        <p class="text-2xl font-bold text-purple-600">{{ $totalFactures }}</p>
                    </div>
                </div>

                <div class="overflow-x-auto">
                    <table class="min-w-full divide-y divide-gray-200">
                        <thead class="bg-gray-50">
                            <tr>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">{{ __('Facture') }}</th>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">{{ __('Client') }}</th>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">{{ __('Montant') }}</th>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">{{ __('Articles') }}</th>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">{{ __('Date') }}</th>
                            </tr>
                        </thead>
                        <tbody class="bg-white divide-y divide-gray-200">
                            @foreach($factures as $facture)
                                <tr class="hover:bg-gray-50">
                                    <td class="px-6 py-4 whitespace-nowrap text-sm font-medium text-gray-900">{{ $facture->numero_facture }}</td>
                                    <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">{{ $facture->client_nom ?? 'Client anonyme' }}</td>
                                    <td class="px-6 py-4 whitespace-nowrap text-sm font-semibold text-blue-600">{{ number_format($facture->montant_net, 2) }} DH</td>
                                    <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">{{ $facture->ligneFactures->where('est_retourne', false)->sum('quantite') }}</td>
                                    <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">{{ $facture->created_at->format('d/m/Y H:i') }}</td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>

                @include('rapports.partials.pagination', ['items' => $factures])
            @endif

            <div class="mt-6">
                <a href="{{ route('rapports.index') }}" class="text-blue-600 hover:text-blue-800 font-medium">
                    {{ __('← Retour aux rapports') }}
                </a>
            </div>
        </div>
    </div>
</div>
@endsection