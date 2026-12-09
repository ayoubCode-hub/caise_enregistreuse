@extends('layouts.app')

@section('title', __('Customer details'))

@section('page-title', __('Customer details'))
@section('page-description', __('Complete customer information'))

@section('content')
<div class="mx-auto max-w-5xl space-y-6">
    <!-- En-tête client -->
    <header class="flex flex-col gap-5 rounded-2xl border border-slate-200/80 bg-white p-6 shadow-sm sm:flex-row sm:items-center sm:justify-between sm:p-8">
        <div class="flex items-center gap-4">
            <span class="flex h-14 w-14 shrink-0 items-center justify-center rounded-2xl bg-violet-50 text-violet-600">
                <svg aria-hidden="true" class="h-7 w-7" viewBox="0 0 24 24" fill="none" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M16 7a4 4 0 1 1-8 0 4 4 0 0 1 8 0Zm-8 14a7 7 0 0 1 14 0"/></svg>
            </span>
            <div>
                <h1 class="text-2xl font-bold tracking-tight text-slate-900 sm:text-3xl">{{ $client->nom }}</h1>
                <p class="mt-1 text-sm text-slate-500">
                    {{ $client->email ?? __('Aucun email') }}{{ $client->telephone ? ' — ' . $client->telephone : '' }}
                </p>
                <span class="mt-2 inline-flex items-center gap-1.5 rounded-full px-2.5 py-1 text-xs font-semibold {{ $client->is_active ? 'bg-emerald-50 text-emerald-700' : 'bg-rose-50 text-rose-700' }}">
                    <span class="h-1.5 w-1.5 rounded-full {{ $client->is_active ? 'bg-emerald-500' : 'bg-rose-500' }}"></span>
                    {{ $client->is_active ? __('Actif') : __('Inactif') }}
                </span>
            </div>
        </div>
        <div class="flex flex-col gap-2 sm:flex-row sm:items-center">
            <a href="{{ route('clients.edit', $client) }}" class="inline-flex items-center justify-center gap-2 rounded-xl bg-blue-700 px-5 py-3 text-sm font-semibold text-white shadow-sm transition hover:bg-blue-800 focus:outline-none focus:ring-2 focus:ring-blue-600 focus:ring-offset-2">
                <svg aria-hidden="true" class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="m16.862 4.487 2.651 2.651M4.5 19.5l4.3-.9L19.5 7.9a1.875 1.875 0 0 0-2.65-2.65L6.15 15.95l-.9 3.55Z"/></svg>
                {{ __('Modifier') }}
            </a>
            <a href="{{ route('clients.index') }}" class="inline-flex items-center justify-center rounded-xl border border-slate-300 bg-white px-5 py-3 text-sm font-semibold text-slate-700 transition hover:bg-slate-50 focus:outline-none focus:ring-2 focus:ring-blue-600">
                {{ __('Retour') }}
            </a>
        </div>
    </header>

    <div class="grid grid-cols-1 gap-6 lg:grid-cols-3">
        <!-- Informations personnelles -->
        <section aria-labelledby="client-info-heading" class="overflow-hidden rounded-2xl border border-slate-200/80 bg-white shadow-sm lg:col-span-2">
            <div class="border-b border-slate-100 px-5 py-5 sm:px-6">
                <h2 id="client-info-heading" class="text-base font-bold text-slate-900">{{ __('Informations personnelles') }}</h2>
            </div>
            <dl class="grid grid-cols-1 gap-x-8 gap-y-5 p-5 sm:grid-cols-2 sm:p-6">
                <div>
                    <dt class="text-xs font-semibold uppercase tracking-wide text-slate-500">{{ __('Email') }}</dt>
                    <dd class="mt-1 text-sm font-medium text-slate-800">{{ $client->email ?? __('Non renseigné') }}</dd>
                </div>
                <div>
                    <dt class="text-xs font-semibold uppercase tracking-wide text-slate-500">{{ __('Téléphone') }}</dt>
                    <dd class="mt-1 text-sm font-medium text-slate-800">{{ $client->telephone ?? __('Non renseigné') }}</dd>
                </div>
                <div>
                    <dt class="text-xs font-semibold uppercase tracking-wide text-slate-500">{{ __('Adresse') }}</dt>
                    <dd class="mt-1 text-sm font-medium text-slate-800">{{ $client->adresse ?? __('Non renseignée') }}</dd>
                </div>
                <div>
                    <dt class="text-xs font-semibold uppercase tracking-wide text-slate-500">{{ __('Numéro de carte fidélité') }}</dt>
                    <dd class="mt-1 text-sm font-medium text-slate-800">{{ $client->numero_carte_fidelite ?? __('Non défini') }}</dd>
                </div>
                <div>
                    <dt class="text-xs font-semibold uppercase tracking-wide text-slate-500">{{ __('Date d\'inscription') }}</dt>
                    <dd class="mt-1 text-sm font-medium text-slate-800">{{ $client->date_inscription ? $client->date_inscription->format('d/m/Y') : __('Non renseignée') }}</dd>
                </div>
                @if($client->notes)
                    <div class="sm:col-span-2">
                        <dt class="text-xs font-semibold uppercase tracking-wide text-slate-500">{{ __('Notes') }}</dt>
                        <dd class="mt-1 text-sm font-medium text-slate-800">{{ $client->notes }}</dd>
                    </div>
                @endif
            </dl>
        </section>

        <!-- Statistiques fidélité -->
        <section aria-labelledby="loyalty-heading" class="overflow-hidden rounded-2xl border border-slate-200/80 bg-white shadow-sm">
            <div class="border-b border-slate-100 px-5 py-5 sm:px-6">
                <h2 id="loyalty-heading" class="text-base font-bold text-slate-900">{{ __('Fidélité') }}</h2>
            </div>
            <div class="space-y-5 p-5 sm:p-6">
                <div class="rounded-xl bg-violet-50 p-4 ring-1 ring-inset ring-violet-600/10">
                    <p class="text-xs font-semibold uppercase tracking-wide text-violet-600">{{ __('Points fidélité') }}</p>
                    <p data-client-loyalty-points class="mt-1 text-3xl font-bold tracking-tight text-violet-900">{{ $client->points_fidelite }}</p>
                </div>
                <div>
                    <p class="text-xs font-semibold uppercase tracking-wide text-slate-500">{{ __('Crédit disponible') }}</p>
                    <p class="mt-1 text-2xl font-bold tracking-tight text-slate-900">{{ number_format($client->credit, 2) }} DH</p>
                </div>
            </div>
        </section>
    </div>

    <!-- Actions rapides -->
    <section aria-labelledby="quick-actions-heading" class="overflow-hidden rounded-2xl border border-slate-200/80 bg-white shadow-sm">
        <div class="border-b border-slate-100 px-5 py-5 sm:px-6">
            <h2 id="quick-actions-heading" class="text-base font-bold text-slate-900">{{ __('Actions rapides') }}</h2>
        </div>
        <div class="grid grid-cols-1 gap-4 p-5 sm:grid-cols-2 sm:p-6 lg:grid-cols-3">
            <form data-loyalty-form action="{{ route('clients.ajouter-points', $client) }}" method="POST" class="rounded-xl border border-emerald-200 bg-emerald-50/60 p-4">
                @csrf
                <p class="mb-3 text-sm font-semibold text-emerald-800">{{ __('Ajouter des points') }}</p>
                <div class="flex items-center gap-3">
                    <input type="number" name="points" min="1" placeholder="{{ __('Points') }}" required class="w-full min-w-0 flex-1 rounded-xl border border-slate-300 bg-white px-3.5 py-2.5 text-sm shadow-sm focus:border-emerald-500 focus:outline-none focus:ring-4 focus:ring-emerald-500/10">
                    <button type="submit" class="inline-flex shrink-0 items-center justify-center rounded-xl bg-emerald-600 px-4 py-2.5 text-sm font-semibold text-white transition hover:bg-emerald-700 focus:outline-none focus:ring-2 focus:ring-emerald-600 focus:ring-offset-2">
                        {{ __('Ajouter') }}
                    </button>
                </div>
            </form>

            <form data-loyalty-form action="{{ route('clients.deduire-points', $client) }}" method="POST" class="rounded-xl border border-rose-200 bg-rose-50/60 p-4">
                @csrf
                <p class="mb-3 text-sm font-semibold text-rose-800">{{ __('Déduire des points') }}</p>
                <div class="flex items-center gap-3">
                    <input type="number" name="points" min="1" placeholder="{{ __('Points') }}" required class="w-full min-w-0 flex-1 rounded-xl border border-slate-300 bg-white px-3.5 py-2.5 text-sm shadow-sm focus:border-rose-500 focus:outline-none focus:ring-4 focus:ring-rose-500/10">
                    <button type="submit" class="inline-flex shrink-0 items-center justify-center rounded-xl bg-rose-600 px-4 py-2.5 text-sm font-semibold text-white transition hover:bg-rose-700 focus:outline-none focus:ring-2 focus:ring-rose-600 focus:ring-offset-2">
                        {{ __('Déduire') }}
                    </button>
                </div>
            </form>

            <form action="{{ route('clients.ajouter-credit', $client) }}" method="POST" class="rounded-xl border border-blue-200 bg-blue-50/60 p-4">
                @csrf
                <p class="mb-3 text-sm font-semibold text-blue-800">{{ __('Ajouter du crédit') }}</p>
                <div class="flex items-center gap-3">
                    <input type="number" name="montant" step="0.01" min="0.01" placeholder="{{ __('Montant (DH)') }}" required class="w-full min-w-0 flex-1 rounded-xl border border-slate-300 bg-white px-3.5 py-2.5 text-sm shadow-sm focus:border-blue-500 focus:outline-none focus:ring-4 focus:ring-blue-500/10">
                    <button type="submit" class="inline-flex shrink-0 items-center justify-center rounded-xl bg-blue-700 px-4 py-2.5 text-sm font-semibold text-white transition hover:bg-blue-800 focus:outline-none focus:ring-2 focus:ring-blue-600 focus:ring-offset-2">
                        {{ __('Ajouter') }}
                    </button>
                </div>
            </form>
        </div>
    </section>

    <!-- Historique des achats -->
    <section aria-labelledby="purchase-history-heading" class="overflow-hidden rounded-2xl border border-slate-200/80 bg-white shadow-sm">
        <div class="flex flex-col gap-2 border-b border-slate-100 px-5 py-5 sm:flex-row sm:items-end sm:justify-between sm:px-6">
            <div>
                <h2 id="purchase-history-heading" class="text-base font-bold text-slate-900">{{ __('Historique des achats') }}</h2>
                <p class="mt-1 text-sm text-slate-500">{{ __('5 derniers achats') }}</p>
            </div>
        </div>
        <div class="p-5 sm:p-6">
            @if($client->factures->count() > 0)
                <ul class="divide-y divide-slate-100">
                    @foreach($client->factures->take(5) as $facture)
                        <li class="flex items-center justify-between gap-4 py-3 first:pt-0 last:pb-0">
                            <div class="min-w-0">
                                <p class="truncate text-sm font-semibold text-slate-800">{{ $facture->numero_facture }}</p>
                                <p class="mt-0.5 text-xs text-slate-500">{{ $facture->created_at->format('d/m/Y H:i') }}</p>
                            </div>
                            <div class="shrink-0 text-end">
                                <p class="text-sm font-bold text-blue-700">{{ number_format($facture->montant_net, 2) }} DH</p>
                                <p class="mt-0.5 text-xs text-slate-500">{{ __($facture->statut) }}</p>
                            </div>
                        </li>
                    @endforeach
                </ul>
            @else
                <div class="py-10 text-center">
                    <span class="mx-auto mb-3 flex h-12 w-12 items-center justify-center rounded-2xl bg-slate-100 text-slate-400">
                        <svg aria-hidden="true" class="h-6 w-6" viewBox="0 0 24 24" fill="none" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M9 12h6m-6 4h6m2 5H7a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h5.586a1 1 0 0 1 .707.293l5.414 5.414a1 1 0 0 1 .293.707V19a2 2 0 0 1-2 2Z"/></svg>
                    </span>
                    <p class="text-sm text-slate-500">{{ __('Aucun achat enregistré') }}</p>
                </div>
            @endif
        </div>
    </section>
</div>
@endsection

@push('scripts')
<script>
    document.querySelectorAll('[data-loyalty-form]').forEach((form) => {
        form.addEventListener('submit', async (event) => {
            event.preventDefault();

            const button = form.querySelector('button[type="submit"]');
            const originalText = button.textContent.trim();
            button.disabled = true;
            button.textContent = @json(__('Mise à jour...'));

            try {
                const response = await fetch(form.action, {
                    method: 'POST',
                    headers: {
                        'Accept': 'application/json',
                        'X-CSRF-TOKEN': form.querySelector('input[name="_token"]').value,
                    },
                    body: new FormData(form),
                });
                const result = await response.json();

                if (!response.ok) {
                    const validationMessage = Object.values(result.errors || {}).flat()[0];
                    throw new Error(validationMessage || result.message || @json(__('Impossible de modifier les points.')));
                }

                document.querySelectorAll('[data-client-loyalty-points]').forEach((points) => {
                    points.textContent = result.points_fidelite;
                });
                form.reset();
                window.alert(result.message);
            } catch (error) {
                window.alert(error.message || @json(__('Une erreur est survenue pendant la mise à jour des points.')));
            } finally {
                button.disabled = false;
                button.textContent = originalText;
            }
        });
    });
</script>
@endpush
