@extends('layouts.app')

@section('title', __('Loyal customers'))

@section('content')
<div class="max-w-7xl mx-auto">
    <div class="bg-white rounded-xl shadow-md overflow-hidden">
        <div class="bg-gradient-to-r from-pink-500 to-rose-600 px-6 py-4">
            <h2 class="text-xl font-bold text-white">{{ __('❤️ Clients Fidèles') }}</h2>
        </div>
        <div class="p-6">
            <div class="overflow-x-auto">
                <table class="min-w-full divide-y divide-gray-200">
                    <thead class="bg-gray-50">
                        <tr>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">{{ __('Client') }}</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">{{ __('Total Achats') }}</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">{{ __('Nombre Factures') }}</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">{{ __('Dernier Achat') }}</th>
                        </tr>
                    </thead>
                    <tbody class="bg-white divide-y divide-gray-200">
                        @foreach($clients as $client)
                            <tr class="hover:bg-gray-50">
                                <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">{{ $client->client_nom ?? 'Client anonyme' }}</td>
                                <td class="px-6 py-4 whitespace-nowrap text-sm font-semibold text-blue-600">{{ number_format($client->total_achats, 2) }} DH</td>
                                <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">{{ $client->nombre_factures }}</td>
                                <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">{{ $client->dernier_achat ? \Carbon\Carbon::parse($client->dernier_achat)->format('d/m/Y') : '-' }}</td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>

            @include('rapports.partials.pagination', ['items' => $clients])

            <div class="mt-6">
                <a href="{{ route('rapports.index') }}" class="text-blue-600 hover:text-blue-800 font-medium">
                    {{ __('← Retour aux rapports') }}
                </a>
            </div>
        </div>
    </div>
</div>
@endsection