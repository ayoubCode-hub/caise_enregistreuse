@extends('layouts.app')

@section('title', __('Mouvements de stock'))
@section('page-title', __('Mouvements de stock'))
@section('page-description', __('Journal complet des entrées et sorties de stock.'))

@section('content')
    <div class="rounded-2xl border border-slate-200 bg-white p-5 shadow-sm">
        <form method="GET" class="mb-5 flex flex-wrap items-end gap-3">
            <div>
                <label for="article_id" class="mb-1 block text-xs font-semibold text-slate-500">{{ __('Article') }}</label>
                <select id="article_id" name="article_id" class="rounded-lg border border-slate-300 px-3 py-2 text-sm">
                    <option value="">{{ __('Tous') }}</option>
                    @foreach($articles as $article)
                        <option value="{{ $article->id }}" @selected((string) request('article_id') === (string) $article->id)>{{ $article->nom }}</option>
                    @endforeach
                </select>
            </div>
            <div>
                <label for="type" class="mb-1 block text-xs font-semibold text-slate-500">{{ __('Type') }}</label>
                <select id="type" name="type" class="rounded-lg border border-slate-300 px-3 py-2 text-sm">
                    <option value="">{{ __('Tous') }}</option>
                    @foreach($types as $type)
                        <option value="{{ $type }}" @selected(request('type') === $type)>{{ __($type) }}</option>
                    @endforeach
                </select>
            </div>
            <button type="submit" class="rounded-lg bg-slate-900 px-4 py-2 text-sm font-semibold text-white">{{ __('Filtrer') }}</button>
            <a href="{{ route('stock-mouvements.index') }}" class="rounded-lg border border-slate-300 px-4 py-2 text-sm font-medium text-slate-600">{{ __('Réinitialiser') }}</a>
        </form>

        <div class="overflow-x-auto">
            <table class="min-w-full divide-y divide-slate-200">
                <thead class="bg-slate-50">
                    <tr>
                        <th class="px-4 py-3 text-start text-xs font-semibold uppercase tracking-wider text-slate-500">{{ __('Date') }}</th>
                        <th class="px-4 py-3 text-start text-xs font-semibold uppercase tracking-wider text-slate-500">{{ __('Article') }}</th>
                        <th class="px-4 py-3 text-start text-xs font-semibold uppercase tracking-wider text-slate-500">{{ __('Type') }}</th>
                        <th class="px-4 py-3 text-end text-xs font-semibold uppercase tracking-wider text-slate-500">{{ __('Quantité') }}</th>
                        <th class="px-4 py-3 text-end text-xs font-semibold uppercase tracking-wider text-slate-500">{{ __('Stock avant') }}</th>
                        <th class="px-4 py-3 text-end text-xs font-semibold uppercase tracking-wider text-slate-500">{{ __('Stock après') }}</th>
                        <th class="px-4 py-3 text-start text-xs font-semibold uppercase tracking-wider text-slate-500">{{ __('Motif') }}</th>
                        <th class="px-4 py-3 text-start text-xs font-semibold uppercase tracking-wider text-slate-500">{{ __('Utilisateur') }}</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                    @forelse($mouvements as $mouvement)
                        <tr class="hover:bg-slate-50/60">
                            <td class="whitespace-nowrap px-4 py-3 text-sm text-slate-600">{{ $mouvement->created_at->format('d/m/Y H:i') }}</td>
                            <td class="px-4 py-3 text-sm font-medium text-slate-900">{{ $mouvement->article?->nom ?? '—' }}</td>
                            <td class="px-4 py-3">
                                @php
                                    $typeColors = ['vente' => 'bg-rose-100 text-rose-700', 'retour' => 'bg-emerald-100 text-emerald-700', 'reception' => 'bg-blue-100 text-blue-700', 'entree' => 'bg-emerald-100 text-emerald-700', 'sortie' => 'bg-rose-100 text-rose-700', 'ajustement' => 'bg-amber-100 text-amber-700', 'annulation' => 'bg-slate-100 text-slate-700'];
                                    $color = $typeColors[$mouvement->type] ?? 'bg-slate-100 text-slate-700';
                                @endphp
                                <span class="inline-flex rounded-full px-2.5 py-1 text-xs font-semibold {{ $color }}">{{ __($mouvement->type) }}</span>
                            </td>
                            <td class="whitespace-nowrap px-4 py-3 text-end text-sm font-bold {{ $mouvement->quantite < 0 ? 'text-rose-600' : 'text-emerald-600' }}">{{ $mouvement->quantite > 0 ? '+' : '' }}{{ $mouvement->quantite }}</td>
                            <td class="whitespace-nowrap px-4 py-3 text-end text-sm text-slate-600">{{ $mouvement->stock_avant }}</td>
                            <td class="whitespace-nowrap px-4 py-3 text-end text-sm font-semibold text-slate-900">{{ $mouvement->stock_apres }}</td>
                            <td class="px-4 py-3 text-sm text-slate-500">{{ $mouvement->motif ?? '—' }}</td>
                            <td class="px-4 py-3 text-sm text-slate-500">{{ $mouvement->user?->name ?? '—' }}</td>
                        </tr>
                    @empty
                        <tr><td colspan="8" class="px-4 py-10 text-center text-sm text-slate-500">{{ __('Aucun mouvement enregistré.') }}</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <div class="mt-5">{{ $mouvements->links() }}</div>
    </div>
@endsection
