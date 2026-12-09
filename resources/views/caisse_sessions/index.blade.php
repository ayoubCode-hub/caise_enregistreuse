@extends('layouts.app')

@section('title', __('Register sessions'))
@section('page-title', __('Register sessions'))
@section('page-description', __('Manage register opening and closing'))

@section('content')
<div class="bg-white rounded-xl shadow-sm">
    <div class="p-6 border-b border-gray-200">
        <div class="flex flex-col gap-3 sm:flex-row sm:items-center sm:justify-between">
            <div class="flex flex-col gap-3 sm:flex-row sm:items-center">
                <h2 class="text-lg font-semibold text-gray-800">{{ __('Historique des sessions') }}</h2>
                <form method="GET" action="{{ route('caisse-sessions.index') }}" class="flex flex-col gap-2 sm:flex-row">
                    <label for="session-search" class="sr-only">{{ __('Rechercher par caissier, statut ou note') }}</label>
                    <input id="session-search" type="search" name="q" value="{{ request('q') }}" placeholder="{{ __('Caissier, statut, note...') }}" class="w-full rounded-lg border border-gray-300 px-4 py-2 sm:w-64">
                    <label for="session-per-page" class="sr-only">{{ __('Sessions par page') }}</label>
                    <select id="session-per-page" name="per_page" class="rounded-lg border border-gray-300 px-3 py-2">
                        @foreach([10, 25, 50, 100] as $pageSize)
                            <option value="{{ $pageSize }}" @selected((int) request('per_page', 10) === $pageSize)>{{ $pageSize }} {{ __('/ page') }}</option>
                        @endforeach
                    </select>
                    <button type="submit" class="rounded-lg bg-blue-600 px-4 py-2 font-medium text-white hover:bg-blue-700">{{ __('Rechercher') }}</button>
                </form>
            </div>
            <a href="{{ route('caisse-sessions.create') }}" class="bg-green-600 hover:bg-green-700 text-white px-4 py-2 rounded-lg font-medium flex items-center space-x-2 transition-colors">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6v6m0 0v6m0-6h6m-6 0H6"></path>
                </svg>
                <span>{{ __('Ouvrir une session') }}</span>
            </a>
        </div>
    </div>

    <div class="overflow-x-auto">
        <table class="w-full">
            <thead class="bg-gray-50">
                <tr>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">{{ __('Caissier') }}</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">{{ __('Ouverture') }}</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">{{ __('Fermeture') }}</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">{{ __('Fond initial') }}</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">{{ __('Ventes') }}</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">{{ __('Écart') }}</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">{{ __('Statut') }}</th>
                    <th class="px-6 py-3 text-right text-xs font-medium text-gray-500 uppercase tracking-wider">{{ __('Actions') }}</th>
                </tr>
            </thead>
            <tbody class="bg-white divide-y divide-gray-200">
                @foreach($sessions as $session)
                    <tr class="hover:bg-gray-50">
                        <td class="px-6 py-4 whitespace-nowrap">
                            <div class="flex items-center">
                                <div class="w-10 h-10 bg-green-100 rounded-full flex items-center justify-center mr-3">
                                    <svg class="w-6 h-6 text-green-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"></path>
                                    </svg>
                                </div>
                                <div>
                                    <div class="text-sm font-medium text-gray-900">{{ $session->user->name }}</div>
                                    <div class="text-sm text-gray-500">{{ $session->user->role }}</div>
                                </div>
                            </div>
                        </td>
                        <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">
                            {{ $session->ouverture_at->format('d/m/Y H:i') }}
                        </td>
                        <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">
                            {{ $session->fermeture_at ? $session->fermeture_at->format('d/m/Y H:i') : '-' }}
                        </td>
                        <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">
                            {{ number_format($session->fond_initial, 2) }} DH
                        </td>
                        <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">
                            {{ number_format($session->total_ventes, 2) }} DH
                        </td>
                        <td class="px-6 py-4 whitespace-nowrap">
                            @if($session->ecart !== null)
                                <span class="px-2 py-1 inline-flex text-xs leading-5 font-semibold rounded-full {{ $session->ecart == 0 ? 'bg-green-100 text-green-800' : 'bg-red-100 text-red-800' }}">
                                    {{ number_format($session->ecart, 2) }} DH
                                </span>
                            @else
                                <span class="text-gray-400">-</span>
                            @endif
                        </td>
                        <td class="px-6 py-4 whitespace-nowrap">
                            @if($session->statut === 'ouverte')
                                <span class="px-2 py-1 inline-flex text-xs leading-5 font-semibold rounded-full bg-green-100 text-green-800">
                                    {{ __('Ouverte') }}
                                </span>
                            @else
                                <span class="px-2 py-1 inline-flex text-xs leading-5 font-semibold rounded-full bg-gray-100 text-gray-800">
                                    {{ __('Fermée') }}
                                </span>
                            @endif
                        </td>
                        <td class="px-6 py-4 whitespace-nowrap text-right text-sm font-medium">
                            <div class="flex items-center justify-end gap-2">
                                <a href="{{ route('caisse-sessions.show', $session) }}" aria-label="{{ __('Voir la session') }}" title="{{ __('Voir') }}" class="inline-flex h-9 w-9 items-center justify-center rounded text-blue-600 hover:bg-blue-50 hover:text-blue-900">
                                    <svg aria-hidden="true" class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.25 12s3.5-6 9.75-6 9.75 6 9.75 6-3.5 6-9.75 6S2.25 12 2.25 12Z"></path><circle cx="12" cy="12" r="2.5" stroke-width="2"></circle></svg>
                                </a>
                                @if($session->statut === 'ouverte')
                                    <form method="POST" action="{{ route('caisse-sessions.fermer', $session) }}" class="inline-flex items-center gap-1">
                                        @csrf
                                        <label for="fond-final-{{ $session->id }}" class="sr-only">{{ __('Fond final compté en DH') }}</label>
                                        <input id="fond-final-{{ $session->id }}" type="number" name="fond_final" step="0.01" min="0" required placeholder="{{ __('Fond final') }}" class="w-28 rounded border border-gray-300 px-2 py-1.5 text-sm focus:border-red-400 focus:ring-2 focus:ring-red-200">
                                        <button type="submit" aria-label="{{ __('Fermer la session') }}" title="{{ __('Fermer la session') }}" class="inline-flex h-9 w-9 items-center justify-center rounded text-red-600 hover:bg-red-50 hover:text-red-900">
                                            <svg aria-hidden="true" class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 7V4.75A1.75 1.75 0 0 1 10.75 3h5.5A1.75 1.75 0 0 1 18 4.75V20H6V7h12m-8 5v4m4-4v4M3 7h18"></path></svg>
                                        </button>
                                    </form>
                                @else
                                    <a href="{{ route('caisse-sessions.rapport', $session) }}" aria-label="{{ __('Voir le rapport') }}" title="{{ __('Rapport') }}" class="inline-flex h-9 w-9 items-center justify-center rounded text-green-600 hover:bg-green-50 hover:text-green-900">
                                        <svg aria-hidden="true" class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 19V5m0 14h16M8 15v-4m4 4V7m4 8v-6m4 6V4"></path></svg>
                                    </a>
                                @endif
                            </div>
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>

    <div class="flex flex-col gap-3 border-t border-gray-200 px-6 py-3 sm:flex-row sm:items-center sm:justify-between">
        <p class="text-sm text-gray-600">{{ $sessions->total() }} session(s) — {{ $sessions->firstItem() ?? 0 }} à {{ $sessions->lastItem() ?? 0 }}</p>
        {{ $sessions->links() }}
    </div>

    @if($sessions->total() === 0)
        <div class="p-12 text-center">
            <svg class="w-16 h-16 mx-auto text-gray-300 mb-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path>
            </svg>
            <p class="text-gray-500">{{ __('Aucune session de caisse') }}</p>
            <a href="{{ route('caisse-sessions.create') }}" class="mt-4 inline-block bg-green-600 hover:bg-green-700 text-white px-4 py-2 rounded-lg font-medium">
                {{ __('Ouvrir la première session') }}
            </a>
        </div>
    @endif
</div>
@endsection