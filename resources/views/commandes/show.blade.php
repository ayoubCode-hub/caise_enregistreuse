@extends('layouts.app')

@section('title', __('Order #:number', ['number' => $commande->numero_commande]))

@section('page-title', __('Order #:number', ['number' => $commande->numero_commande]))
@section('page-description', __('Supplier order details'))

@section('content')
<div class="space-y-6">
    <div class="bg-white rounded-xl shadow-sm border border-gray-200 p-6">
        <div class="flex flex-col md:flex-row md:items-center md:justify-between gap-4">
            <div>
                <p class="text-sm font-medium text-blue-600">{{ __('Commande #') }}{{ $commande->numero_commande }}</p>
                <h2 class="text-2xl font-bold text-gray-900 mt-1">
                    {{ $commande->fournisseur->nom }}
                </h2>
            </div>

            <div class="flex items-center gap-2">
                @switch($commande->statut)
                    @case('en_attente')
                        <span class="inline-flex items-center px-3 py-1 rounded-full text-sm font-semibold bg-yellow-100 text-yellow-800">
                            {{ __('En attente') }}
                        </span>
                        @break
                    @case('confirmee')
                        <span class="inline-flex items-center px-3 py-1 rounded-full text-sm font-semibold bg-blue-100 text-blue-800">
                            {{ __('Confirmée') }}
                        </span>
                        @break
                    @case('recue')
                        <span class="inline-flex items-center px-3 py-1 rounded-full text-sm font-semibold bg-green-100 text-green-800">
                            {{ __('Reçue') }}
                        </span>
                        @break
                    @case('annulee')
                        <span class="inline-flex items-center px-3 py-1 rounded-full text-sm font-semibold bg-red-100 text-red-800">
                            {{ __('Annulée') }}
                        </span>
                        @break
                @endswitch

                @if($commande->statut === 'en_attente')
                    <form method="POST" action="{{ route('commandes.confirmer', $commande) }}" class="inline">
                        @csrf
                        <button type="submit" class="bg-blue-600 hover:bg-blue-700 text-white px-4 py-2 rounded-lg text-sm font-medium">
                            {{ __('Confirmer') }}
                        </button>
                    </form>
                @endif

                @if($commande->statut === 'confirmee')
                    <a href="#reception" class="bg-green-600 hover:bg-green-700 text-white px-4 py-2 rounded-lg text-sm font-medium">
                        {{ __('Recevoir') }}
                    </a>
                @endif

                @if(in_array($commande->statut, ['en_attente', 'confirmee']))
                    <form method="POST" action="{{ route('commandes.annuler', $commande) }}" class="inline">
                        @csrf
                        <button type="submit" class="bg-red-600 hover:bg-red-700 text-white px-4 py-2 rounded-lg text-sm font-medium">
                            {{ __('Annuler') }}
                        </button>
                    </form>
                @endif
            </div>
        </div>
    </div>

    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-4">
        <div class="bg-white rounded-xl shadow-sm border border-gray-200 p-5">
            <p class="text-sm text-gray-500">{{ __('Date de commande') }}</p>
            <p class="mt-2 text-xl font-bold text-gray-900">
                {{ $commande->date_commande ? $commande->date_commande->format('d/m/Y') : '-' }}
            </p>
        </div>

        <div class="bg-white rounded-xl shadow-sm border border-gray-200 p-5">
            <p class="text-sm text-gray-500">{{ __('Réception prévue') }}</p>
            <p class="mt-2 text-xl font-bold text-gray-900">
                {{ $commande->date_reception_prevue ? $commande->date_reception_prevue->format('d/m/Y') : '-' }}
            </p>
        </div>

        <div class="bg-white rounded-xl shadow-sm border border-gray-200 p-5">
            <p class="text-sm text-gray-500">{{ __('Réception réelle') }}</p>
            <p class="mt-2 text-xl font-bold text-gray-900">
                {{ $commande->date_reception ? $commande->date_reception->format('d/m/Y') : '-' }}
            </p>
        </div>

        <div class="bg-white rounded-xl shadow-sm border border-gray-200 p-5">
            <p class="text-sm text-gray-500">{{ __('Montant total') }}</p>
            <p class="mt-2 text-xl font-bold text-gray-900">{{ number_format($commande->montant_total, 2) }} DH</p>
        </div>
    </div>

    <div class="bg-white rounded-xl shadow-sm border border-gray-200 p-6">
        <h3 class="text-lg font-semibold text-gray-900 mb-4">{{ __('Notes') }}</h3>
        <div class="rounded-lg bg-gray-50 p-4 text-gray-700 min-h-20">
            {{ $commande->notes ?: 'Aucune note pour cette commande.' }}
        </div>
    </div>

    <div class="bg-white rounded-xl shadow-sm border border-gray-200 p-6">
        <div class="flex items-center justify-between mb-4">
            <h3 class="text-lg font-semibold text-gray-900">{{ __('Articles commandés') }}</h3>
            <a href="{{ route('commandes.index') }}" class="text-sm text-blue-600 hover:text-blue-800">{{ __('Retour à la liste') }}</a>
        </div>

        @if($commande->commandeArticles && $commande->commandeArticles->isNotEmpty())
            @if($commande->statut === 'confirmee')
                <form method="POST" action="{{ route('commandes.recevoir', $commande) }}" id="reception" class="mb-6 rounded-lg border border-green-200 bg-green-50/50 p-4">
                    @csrf
                    <h4 class="text-sm font-semibold text-green-800 mb-3">{{ __('Réception (quantités à recevoir maintenant)') }}</h4>
                    <div class="grid gap-3 sm:grid-cols-2 lg:grid-cols-3">
                        @foreach($commande->commandeArticles as $ligne)
                            @php($reste = $ligne->quantite_commandee - $ligne->quantite_recue)
                            <div class="flex items-center gap-2 rounded-lg bg-white px-3 py-2 ring-1 ring-slate-200">
                                <div class="min-w-0 flex-1">
                                    <p class="truncate text-sm font-medium text-slate-800">{{ $ligne->article->nom }}</p>
                                    <p class="text-xs text-slate-500">{{ __('Reste') }} : <strong>{{ $reste }}</strong> / {{ $ligne->quantite_commandee }}</p>
                                </div>
                                <input type="number" name="quantites[{{ $ligne->id }}]" min="0" max="{{ $reste }}" value="{{ $reste }}" class="w-20 rounded border border-slate-300 px-2 py-1.5 text-sm text-center">
                            </div>
                        @endforeach
                    </div>
                    <div class="mt-4">
                        <button type="submit" class="rounded-lg bg-green-600 px-4 py-2 text-sm font-semibold text-white hover:bg-green-700">{{ __('Enregistrer la réception') }}</button>
                    </div>
                    <p class="mt-2 text-xs text-slate-500">{{ __('Laissez un champ vide ou à 0 pour ne rien recevoir sur cette ligne. La commande passe à « Reçue » quand tous les reliquats sont livrés.') }}</p>
                </form>
            @endif

            <div class="overflow-x-auto">
                <table class="min-w-full divide-y divide-gray-200">
                    <thead class="bg-gray-50">
                        <tr>
                            <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase">{{ __('Article') }}</th>
                            <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase">{{ __('Quantité commandée') }}</th>
                            <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase">{{ __('Quantité reçue') }}</th>
                            <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase">{{ __('Reste à recevoir') }}</th>
                            <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase">{{ __('Prix unitaire') }}</th>
                            <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase">{{ __('Total') }}</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-200">
                        @foreach($commande->commandeArticles as $ligne)
                            <tr>
                                <td class="px-4 py-3 text-sm text-gray-900">{{ $ligne->article->nom }}</td>
                                <td class="px-4 py-3 text-sm text-gray-900">{{ $ligne->quantite_commandee }}</td>
                                <td class="px-4 py-3 text-sm text-gray-900">{{ $ligne->quantite_recue }}</td>
                                <td class="px-4 py-3 text-sm font-semibold {{ $ligne->quantite_recue >= $ligne->quantite_commandee ? 'text-green-600' : 'text-amber-600' }}">{{ $ligne->quantite_commandee - $ligne->quantite_recue }}</td>
                                <td class="px-4 py-3 text-sm text-gray-900">{{ number_format($ligne->prix_unitaire, 2) }} DH</td>
                                <td class="px-4 py-3 text-sm text-gray-900">{{ number_format($ligne->prix_total, 2) }} DH</td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        @else
            <div class="text-center py-8 text-gray-500">
                {{ __('Aucun article dans cette commande.') }}
            </div>
        @endif
    </div>
</div>
@endsection