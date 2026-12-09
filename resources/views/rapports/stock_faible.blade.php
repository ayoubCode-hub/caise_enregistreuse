@extends('layouts.app')

@section('title', __('Low stock report'))

@section('content')
<div class="max-w-7xl mx-auto">
    <div class="bg-white rounded-xl shadow-md overflow-hidden">
        <div class="bg-gradient-to-r from-orange-500 to-red-600 px-6 py-4">
            <h2 class="text-xl font-bold text-white">{{ __('⚠️ Stock Faible') }}</h2>
        </div>
        <div class="p-6">
            <div class="overflow-x-auto">
                <table class="min-w-full divide-y divide-gray-200">
                    <thead class="bg-gray-50">
                        <tr>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">{{ __('Article') }}</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">{{ __('Stock Actuel') }}</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">{{ __('Prix') }}</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">{{ __('Statut') }}</th>
                        </tr>
                    </thead>
                    <tbody class="bg-white divide-y divide-gray-200">
                        @foreach($articles as $article)
                            <tr class="hover:bg-gray-50">
                                <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">{{ $article->nom }}</td>
                                <td class="px-6 py-4 whitespace-nowrap text-sm font-semibold text-red-600">{{ $article->quantite_stock }}</td>
                                <td class="px-6 py-4 whitespace-nowrap text-sm text-blue-600">{{ number_format($article->prix, 2) }} DH</td>
                                <td class="px-6 py-4 whitespace-nowrap">
                                    @if($article->quantite_stock == 0)
                                        <span class="px-2 py-1 inline-flex text-xs leading-5 font-semibold rounded-full bg-red-100 text-red-800">{{ __('Rupture') }}</span>
                                    @elseif($article->quantite_stock <= 5)
                                        <span class="px-2 py-1 inline-flex text-xs leading-5 font-semibold rounded-full bg-yellow-100 text-yellow-800">{{ __('Critique') }}</span>
                                    @else
                                        <span class="px-2 py-1 inline-flex text-xs leading-5 font-semibold rounded-full bg-orange-100 text-orange-800">{{ __('Faible') }}</span>
                                    @endif
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>

            @include('rapports.partials.pagination', ['items' => $articles])

            <div class="mt-6">
                @if(auth()->user()->isGerant() || auth()->user()->isAdministrateur())
                    <a href="{{ route('rapports.index') }}" class="text-blue-600 hover:text-blue-800 font-medium">
                        {{ __('← Retour aux rapports') }}
                    </a>
                @endif
            </div>
        </div>
    </div>
</div>
@endsection