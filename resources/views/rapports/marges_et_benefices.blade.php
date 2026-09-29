@extends('layouts.app')

@section('title', 'Marges et Bénéfices')

@section('content')
<div class="max-w-7xl mx-auto">
    <div class="bg-white rounded-xl shadow-md overflow-hidden">
        <div class="bg-gradient-to-r from-indigo-600 to-purple-700 px-6 py-4">
            <h2 class="text-xl font-bold text-white">💰 Marges et Bénéfices</h2>
        </div>
        <div class="p-6">
            <div class="grid grid-cols-1 md:grid-cols-4 gap-6 mb-6">
                <div class="bg-blue-50 rounded-lg p-4">
                    <h3 class="text-sm font-medium text-gray-600 mb-1">Chiffre d'Affaires</h3>
                    <p class="text-2xl font-bold text-blue-600">{{ number_format($chiffreAffaires, 2) }} €</p>
                </div>
                <div class="bg-green-50 rounded-lg p-4">
                    <h3 class="text-sm font-medium text-gray-600 mb-1">Coût Total</h3>
                    <p class="text-2xl font-bold text-green-600">{{ number_format($coutTotal, 2) }} €</p>
                </div>
                <div class="bg-purple-50 rounded-lg p-4">
                    <h3 class="text-sm font-medium text-gray-600 mb-1">Marge Totale</h3>
                    <p class="text-2xl font-bold text-purple-600">{{ number_format($margeTotale, 2) }} €</p>
                </div>
                <div class="bg-yellow-50 rounded-lg p-4">
                    <h3 class="text-sm font-medium text-gray-600 mb-1">Taux de Marge</h3>
                    <p class="text-2xl font-bold text-yellow-600">{{ number_format($tauxMarge, 2) }} %</p>
                </div>
            </div>

            <div class="overflow-x-auto">
                <table class="min-w-full divide-y divide-gray-200">
                    <thead class="bg-gray-50">
                        <tr>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Article</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Prix Vente</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Coût</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Marge</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Taux</th>
                        </tr>
                    </thead>
                    <tbody class="bg-white divide-y divide-gray-200">
                        @foreach($articles as $article)
                            <tr class="hover:bg-gray-50">
                                <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">{{ $article->nom }}</td>
                                <td class="px-6 py-4 whitespace-nowrap text-sm text-blue-600">{{ number_format($article->prix, 2) }} €</td>
                                <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">{{ number_format($article->cout ?? $article->prix * 0.7, 2) }} €</td>
                                <td class="px-6 py-4 whitespace-nowrap text-sm font-semibold text-green-600">{{ number_format($article->marge ?? $article->prix * 0.3, 2) }} €</td>
                                <td class="px-6 py-4 whitespace-nowrap text-sm font-semibold text-purple-600">{{ number_format($article->taux_marge ?? 30, 2) }} %</td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>

            <div class="mt-6">
                <a href="{{ route('rapports.index') }}" class="text-blue-600 hover:text-blue-800 font-medium">
                    ← Retour aux rapports
                </a>
            </div>
        </div>
    </div>
</div>
@endsection