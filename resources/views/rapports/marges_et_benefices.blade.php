@extends('layouts.app')

@section('title', __('Margins and profits'))

@section('content')
<div class="max-w-7xl mx-auto">
    <div class="bg-white rounded-xl shadow-md overflow-hidden">
        <div class="bg-gradient-to-r from-indigo-600 to-purple-700 px-6 py-4">
            <h2 class="text-xl font-bold text-white">{{ __('💰 Marges et Bénéfices') }}</h2>
        </div>
        <div class="p-6">
            <div class="grid grid-cols-1 md:grid-cols-4 gap-6 mb-6">
                <div class="bg-blue-50 rounded-lg p-4">
                    <h3 class="text-sm font-medium text-gray-600 mb-1">{{ __('Chiffre d\'Affaires') }}</h3>
                    <p class="text-2xl font-bold text-blue-600">{{ number_format($chiffreAffaires, 2) }} DH</p>
                </div>
                <div class="bg-green-50 rounded-lg p-4">
                    <h3 class="text-sm font-medium text-gray-600 mb-1">{{ __('Coût d\'achat connu') }}</h3>
                    <p class="text-2xl font-bold text-green-600">{{ number_format($coutTotal, 2) }} DH</p>
                </div>
                <div class="bg-purple-50 rounded-lg p-4">
                    <h3 class="text-sm font-medium text-gray-600 mb-1">{{ __('Marge Totale') }}</h3>
                    <p class="text-2xl font-bold text-purple-600">{{ $margeTotale === null ? 'Incomplète' : number_format($margeTotale, 2).' DH' }}</p>
                </div>
                <div class="bg-yellow-50 rounded-lg p-4">
                    <h3 class="text-sm font-medium text-gray-600 mb-1">{{ __('Taux de Marge') }}</h3>
                    <p class="text-2xl font-bold text-yellow-600">{{ $tauxMarge === null ? '—' : number_format($tauxMarge, 2).' %' }}</p>
                </div>
            </div>
            @if($missingCostQuantity > 0)
                <p class="mb-6 rounded-lg bg-amber-50 p-4 text-sm text-amber-800">
                    {{ __('Une partie des ventes ne possède pas de coût d\'achat connu. Les marges correspondantes ne sont pas calculées.') }}
                </p>
            @endif

            <div class="overflow-x-auto">
                <table class="min-w-full divide-y divide-gray-200">
                    <thead class="bg-gray-50">
                        <tr>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">{{ __('Article') }}</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Ventes (articles)</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">{{ __('Coût historique') }}</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">{{ __('Marge connue') }}</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">{{ __('Taux') }}</th>
                        </tr>
                    </thead>
                    <tbody class="bg-white divide-y divide-gray-200">
                        @foreach($articles as $article)
                            <tr class="hover:bg-gray-50">
                                <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">{{ $article->nom }}</td>
                                <td class="px-6 py-4 whitespace-nowrap text-sm text-blue-600">{{ number_format($article->total_sales, 2) }} DH</td>
                                <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">{{ number_format($article->cout, 2) }} DH</td>
                                <td class="px-6 py-4 whitespace-nowrap text-sm font-semibold text-green-600">{{ $article->marge === null ? '—' : number_format($article->marge, 2).' DH' }}</td>
                                <td class="px-6 py-4 whitespace-nowrap text-sm font-semibold text-purple-600">{{ $article->taux_marge === null ? '—' : number_format($article->taux_marge, 2).' %' }}</td>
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