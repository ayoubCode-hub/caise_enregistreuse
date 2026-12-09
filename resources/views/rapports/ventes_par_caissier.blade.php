@extends('layouts.app')

@section('title', __('Sales by cashier'))

@section('content')
<div class="max-w-7xl mx-auto">
    <div class="overflow-hidden rounded-xl bg-white shadow-md">
        <div class="bg-gradient-to-r from-blue-600 to-indigo-700 px-6 py-4">
            <h2 class="text-xl font-bold text-white">{{ __('Ventes par caissier') }}</h2>
        </div>
        <div class="p-6">
            <div class="overflow-x-auto">
                <table class="min-w-full divide-y divide-gray-200">
                    <thead class="bg-gray-50">
                        <tr>
                            <th class="px-6 py-3 text-left text-xs font-medium uppercase tracking-wider text-gray-500">{{ __('Caissier') }}</th>
                            <th class="px-6 py-3 text-left text-xs font-medium uppercase tracking-wider text-gray-500">{{ __('Nombre de ventes') }}</th>
                            <th class="px-6 py-3 text-left text-xs font-medium uppercase tracking-wider text-gray-500">{{ __('Total encaissé') }}</th>
                            <th class="px-6 py-3 text-left text-xs font-medium uppercase tracking-wider text-gray-500">{{ __('Panier moyen') }}</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-200 bg-white">
                        @forelse($ventesParCaissier as $vente)
                            <tr>
                                <td class="px-6 py-4 text-sm text-gray-900">{{ $vente->caissier }}</td>
                                <td class="px-6 py-4 text-sm text-gray-600">{{ $vente->nombre_ventes }}</td>
                                <td class="px-6 py-4 text-sm font-semibold text-blue-600">{{ number_format($vente->montant_total, 2) }} DH</td>
                                <td class="px-6 py-4 text-sm text-gray-600">{{ number_format($vente->panier_moyen, 2) }} DH</td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="4" class="px-6 py-4 text-center text-sm text-gray-500">{{ __('Aucune vente payée.') }}</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
            @include('rapports.partials.pagination', ['items' => $ventesParCaissier])
        </div>
    </div>
</div>
@endsection
