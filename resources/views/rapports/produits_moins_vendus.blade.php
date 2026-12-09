@extends('layouts.app')

@section('title', __('Least sold products'))

@section('content')
<div class="max-w-7xl mx-auto">
    <div class="bg-white rounded-xl shadow-md overflow-hidden">
        <div class="bg-gradient-to-r from-red-500 to-pink-600 px-6 py-4">
            <h2 class="text-xl font-bold text-white">{{ __('📉 Produits Moins Vendus') }}</h2>
        </div>
        <div class="p-6">
            <div class="overflow-x-auto">
                <table class="min-w-full divide-y divide-gray-200">
                    <thead class="bg-gray-50">
                        <tr>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">{{ __('Article') }}</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">{{ __('Quantité Vendue') }}</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">{{ __('Total Ventes') }}</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">{{ __('Stock Actuel') }}</th>
                        </tr>
                    </thead>
                    <tbody class="bg-white divide-y divide-gray-200">
                        @foreach($articles as $article)
                            <tr class="hover:bg-gray-50">
                                <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">{{ $article->nom }}</td>
                                <td class="px-6 py-4 whitespace-nowrap text-sm font-semibold text-red-600">{{ $article->total_quantity ?? 0 }}</td>
                                <td class="px-6 py-4 whitespace-nowrap text-sm font-semibold text-blue-600">{{ number_format($article->total_sales ?? 0, 2) }} DH</td>
                                <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">{{ $article->quantite_stock }}</td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>

            @include('rapports.partials.pagination', ['items' => $articles])

            <div class="mt-6">
                <a href="{{ route('rapports.index') }}" class="text-blue-600 hover:text-blue-800 font-medium">
                    {{ __('← Retour aux rapports') }}
                </a>
            </div>
        </div>
    </div>
</div>
@endsection