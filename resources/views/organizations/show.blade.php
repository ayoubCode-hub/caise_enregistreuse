@extends('layouts.superadmin')

@section('title', $organization->name . ' | CaissePro')

@section('content')
<div class="mx-auto max-w-6xl space-y-6 px-4 py-6 sm:px-6 lg:px-8 lg:py-9">
    <div>
        <a href="{{ route('admin.organizations.index') }}" class="inline-flex items-center gap-2 text-sm font-semibold text-slate-500 transition hover:text-blue-700">
            <svg aria-hidden="true" class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="m15 18-6-6 6-6"/></svg>
            {{ __('Organisations') }}
        </a>
    </div>

    @if(session('success'))
        <div role="status" class="rounded-xl border border-emerald-200 bg-emerald-50 px-4 py-3 text-sm text-emerald-800">{{ session('success') }}</div>
    @endif
    @if(session('error'))
        <div role="alert" class="rounded-xl border border-rose-200 bg-rose-50 px-4 py-3 text-sm text-rose-800">{{ session('error') }}</div>
    @endif

    <header class="flex flex-col gap-5 rounded-2xl border border-slate-200/80 bg-white p-6 shadow-sm sm:flex-row sm:items-center sm:justify-between sm:p-8">
        <div class="flex items-center gap-4">
            <span class="flex h-14 w-14 shrink-0 items-center justify-center rounded-2xl bg-blue-50 text-blue-700 ring-1 ring-inset ring-blue-100">
                <svg aria-hidden="true" class="h-7 w-7" viewBox="0 0 24 24" fill="none" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M3 21h18M5 21V7l8-4v18m6 0V11l-6-4"/></svg>
            </span>
            <div class="min-w-0">
                <p class="text-xs font-bold uppercase tracking-[0.16em] text-blue-700">{{ ucfirst($organization->plan) }}</p>
                <h1 class="mt-1 break-words text-2xl font-bold tracking-tight text-slate-900 sm:text-3xl">{{ $organization->name }}</h1>
                <p class="mt-1 text-sm text-slate-500">{{ $organization->slug }}</p>
            </div>
        </div>
        <div class="flex flex-wrap items-center gap-3 sm:justify-end">
            <span class="inline-flex items-center gap-2 rounded-full px-3 py-1.5 text-xs font-semibold {{ $organization->status === 'active' ? 'bg-emerald-50 text-emerald-700' : ($organization->status === 'suspended' ? 'bg-rose-50 text-rose-700' : 'bg-slate-100 text-slate-600') }}">
                <span class="h-2 w-2 rounded-full {{ $organization->status === 'active' ? 'bg-emerald-500' : ($organization->status === 'suspended' ? 'bg-rose-500' : 'bg-slate-400') }}"></span>
                {{ ucfirst($organization->status) }}
            </span>
            <a href="{{ route('admin.organizations.edit', $organization) }}" class="inline-flex items-center justify-center gap-2 rounded-xl bg-blue-700 px-4 py-2.5 text-sm font-semibold text-white shadow-sm transition hover:bg-blue-800 focus:outline-none focus:ring-2 focus:ring-blue-600 focus:ring-offset-2">
                <svg aria-hidden="true" class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="m16.5 3.5 4 4L9 19l-5 1 1-5L16.5 3.5Z"/></svg>
                {{ __('Modifier') }}
            </a>
        </div>
    </header>

    <div class="grid gap-6 lg:grid-cols-3">
        <section aria-labelledby="organization-details-heading" class="rounded-2xl border border-slate-200/80 bg-white p-5 shadow-sm sm:p-6 lg:col-span-2">
            <h2 id="organization-details-heading" class="text-base font-bold text-slate-900">{{ __('Coordonnées') }}</h2>
            <dl class="mt-5 grid gap-x-8 gap-y-5 sm:grid-cols-2">
                <div>
                    <dt class="text-xs font-semibold uppercase tracking-wide text-slate-400">{{ __('E-mail') }}</dt>
                    <dd class="mt-1.5 break-all text-sm font-medium text-slate-800">{{ $organization->email }}</dd>
                </div>
                <div>
                    <dt class="text-xs font-semibold uppercase tracking-wide text-slate-400">{{ __('Téléphone') }}</dt>
                    <dd class="mt-1.5 text-sm font-medium text-slate-800">{{ $organization->phone ?: 'Non renseigné' }}</dd>
                </div>
                <div>
                    <dt class="text-xs font-semibold uppercase tracking-wide text-slate-400">{{ __('Adresse') }}</dt>
                    <dd class="mt-1.5 text-sm font-medium text-slate-800">{{ $organization->address ?: 'Non renseignée' }}</dd>
                </div>
                <div>
                    <dt class="text-xs font-semibold uppercase tracking-wide text-slate-400">{{ __('Ville et pays') }}</dt>
                    <dd class="mt-1.5 text-sm font-medium text-slate-800">{{ collect([$organization->city, $organization->country])->filter()->implode(', ') ?: 'Non renseigné' }}</dd>
                </div>
                <div>
                    <dt class="text-xs font-semibold uppercase tracking-wide text-slate-400">{{ __('Création') }}</dt>
                    <dd class="mt-1.5 text-sm font-medium text-slate-800">{{ $organization->created_at?->format('d/m/Y à H:i') ?? '—' }}</dd>
                </div>
                <div>
                    <dt class="text-xs font-semibold uppercase tracking-wide text-slate-400">{{ __('Dernière mise à jour') }}</dt>
                    <dd class="mt-1.5 text-sm font-medium text-slate-800">{{ $organization->updated_at?->format('d/m/Y à H:i') ?? '—' }}</dd>
                </div>
            </dl>
        </section>

        <section aria-labelledby="subscription-heading" class="rounded-2xl border border-slate-200/80 bg-white p-5 shadow-sm sm:p-6">
            <h2 id="subscription-heading" class="text-base font-bold text-slate-900">{{ __('Abonnement et capacité') }}</h2>
            <dl class="mt-5 space-y-4">
                <div class="flex items-center justify-between gap-4 border-b border-slate-100 pb-4">
                    <dt class="text-sm text-slate-500">{{ __('Formule') }}</dt>
                    <dd class="text-sm font-semibold text-slate-800">{{ ucfirst($organization->plan) }}</dd>
                </div>
                <div class="flex items-center justify-between gap-4 border-b border-slate-100 pb-4">
                    <dt class="text-sm text-slate-500">{{ __('Utilisateurs') }}</dt>
                    <dd class="text-sm font-semibold text-slate-800">{{ number_format($organization->current_users, 0, ',', ' ') }} / {{ $organization->plan === 'enterprise' ? '∞' : number_format($organization->max_users, 0, ',', ' ') }}</dd>
                </div>
                <div class="flex items-center justify-between gap-4 border-b border-slate-100 pb-4">
                    <dt class="text-sm text-slate-500">{{ __('Terminaux') }}</dt>
                    <dd class="text-sm font-semibold text-slate-800">{{ number_format($organization->current_terminals, 0, ',', ' ') }} / {{ $organization->plan === 'enterprise' ? '∞' : number_format($organization->max_terminals, 0, ',', ' ') }}</dd>
                </div>
                <div class="flex items-center justify-between gap-4 border-b border-slate-100 pb-4">
                    <dt class="text-sm text-slate-500">{{ __('Fin de l’essai') }}</dt>
                    <dd class="text-sm font-semibold text-slate-800">{{ $organization->trial_ends_at?->format('d/m/Y') ?? '—' }}</dd>
                </div>
                <div class="flex items-center justify-between gap-4">
                    <dt class="text-sm text-slate-500">{{ __('Fin d’abonnement') }}</dt>
                    <dd class="text-sm font-semibold text-slate-800">{{ $organization->subscription_ends_at?->format('d/m/Y') ?? '—' }}</dd>
                </div>
            </dl>
            <form action="{{ route('admin.organizations.destroy', $organization) }}" method="POST" class="mt-5 border-t border-rose-100 pt-4" onsubmit="return confirm('Supprimer définitivement cette organisation et toutes ses données, même si son abonnement est actif ? Cette action est irréversible.')">
                @csrf
                @method('DELETE')
                <button type="submit" class="w-full rounded-xl border border-rose-200 px-4 py-2.5 text-sm font-semibold text-rose-700 transition hover:bg-rose-50 focus:outline-none focus:ring-2 focus:ring-rose-600">{{ __('Supprimer l’organisation et ses données') }}</button>
                <p class="mt-2 text-xs leading-5 text-slate-500">{{ __('Supprime aussi sa base de données dédiée, quel que soit le statut de son abonnement. Action irréversible.') }}</p>
            </form>
        </section>

        <section aria-labelledby="database-heading" class="rounded-2xl border border-slate-200/80 bg-white p-5 shadow-sm sm:p-6 lg:col-span-3">
            <div class="flex flex-col gap-3 sm:flex-row sm:items-center sm:justify-between">
                <div>
                    <h2 id="database-heading" class="text-base font-bold text-slate-900">{{ __('Base de données dédiée') }}</h2>
                    <p class="mt-1 text-sm text-slate-500">{{ __('État de la connexion configurée pour cette organisation.') }}</p>
                </div>
                @if($organization->database)
                    <span class="inline-flex w-fit items-center gap-2 rounded-full px-3 py-1.5 text-xs font-semibold {{ $organization->database->is_active ? 'bg-emerald-50 text-emerald-700' : 'bg-slate-100 text-slate-600' }}">
                        <span class="h-2 w-2 rounded-full {{ $organization->database->is_active ? 'bg-emerald-500' : 'bg-slate-400' }}"></span>
                        {{ $organization->database->is_active ? 'Active' : 'Inactive' }}
                    </span>
                @endif
            </div>
            @if($organization->database)
                <dl class="mt-5 grid gap-4 sm:grid-cols-3">
                    <div class="rounded-xl bg-slate-50 p-4">
                        <dt class="text-xs font-semibold uppercase tracking-wide text-slate-400">{{ __('Nom de la base') }}</dt>
                        <dd class="mt-1.5 break-all font-mono text-sm font-medium text-slate-800">{{ $organization->database->database_name }}</dd>
                    </div>
                    <div class="rounded-xl bg-slate-50 p-4">
                        <dt class="text-xs font-semibold uppercase tracking-wide text-slate-400">{{ __('Hôte') }}</dt>
                        <dd class="mt-1.5 text-sm font-medium text-slate-800">{{ $organization->database->database_host }}:{{ $organization->database->database_port }}</dd>
                    </div>
                    <div class="rounded-xl bg-slate-50 p-4">
                        <dt class="text-xs font-semibold uppercase tracking-wide text-slate-400">{{ __('Connexion') }}</dt>
                        <dd class="mt-1.5 text-sm font-medium text-slate-800">{{ $organization->database->database_connection }}</dd>
                    </div>
                </dl>
            @else
                <p class="mt-4 rounded-xl bg-amber-50 px-4 py-3 text-sm text-amber-800">{{ __('Aucune base de données dédiée n’est associée à cette organisation.') }}</p>
            @endif
        </section>

        <!-- Historique des Paiements & Enregistrement manuel Super-Admin -->
        <section aria-labelledby="payments-heading" class="rounded-2xl border border-slate-200/80 bg-white p-5 shadow-sm sm:p-6 lg:col-span-3">
            <div class="flex flex-col gap-4 border-b border-slate-100 pb-5 sm:flex-row sm:items-center sm:justify-between">
                <div>
                    <h2 id="payments-heading" class="text-base font-bold text-slate-900">{{ __('Transactions & Paiements de l’organisation') }}</h2>
                    <p class="mt-1 text-sm text-slate-500">{{ __('Historique des règlements et renouvellement manuel pour ce client.') }}</p>
                </div>
            </div>

            <!-- Formulaire Super-Admin pour valider un paiement / renouvellement direct -->
            <form action="{{ route('admin.organizations.renew', $organization) }}" method="POST" class="mt-5 rounded-xl border border-blue-100 bg-blue-50/50 p-4 sm:p-5">
                @csrf
                <p class="text-xs font-bold uppercase tracking-wider text-blue-900 mb-3">{{ __('⚡ Enregistrer un paiement / Renouveler l\'abonnement') }}</p>
                <div class="grid gap-4 sm:grid-cols-2 lg:grid-cols-5">
                    <div>
                        <label for="renew-plan" class="block text-xs font-semibold text-slate-700 mb-1">{{ __('Formule') }}</label>
                        <select id="renew-plan" name="plan" required class="w-full rounded-lg border border-slate-300 bg-white px-3 py-2 text-xs shadow-sm focus:border-blue-500">
                            <option value="trial" @selected($organization->plan === 'trial')>Essai gratuit (Trial)</option>
                            <option value="starter" @selected($organization->plan === 'starter')>{{ __('Starter') }}</option>
                            <option value="pro" @selected($organization->plan === 'pro')>{{ __('Pro') }}</option>
                            <option value="enterprise" @selected($organization->plan === 'enterprise')>{{ __('Enterprise') }}</option>
                        </select>
                    </div>

                    <div>
                        <label for="renew-duration" class="block text-xs font-semibold text-slate-700 mb-1">{{ __('Durée (Mois)') }}</label>
                        <select id="renew-duration" name="duration_months" required class="w-full rounded-lg border border-slate-300 bg-white px-3 py-2 text-xs shadow-sm focus:border-blue-500">
                            <option value="1">{{ __('1 Mois') }}</option>
                            <option value="3">{{ __('3 Mois') }}</option>
                            <option value="6">{{ __('6 Mois') }}</option>
                            <option value="12" selected>12 Mois (1 an)</option>
                            <option value="24">24 Mois (2 ans)</option>
                        </select>
                    </div>

                    <div>
                        <label for="renew-amount" class="block text-xs font-semibold text-slate-700 mb-1">{{ __('Montant perçu (DH)') }}</label>
                        <input id="renew-amount" type="number" step="0.01" name="amount" placeholder="{{ __('Auto ou personnalisé') }}" class="w-full rounded-lg border border-slate-300 bg-white px-3 py-2 text-xs shadow-sm focus:border-blue-500">
                    </div>

                    <div>
                        <label for="renew-method" class="block text-xs font-semibold text-slate-700 mb-1">{{ __('Mode de règlement') }}</label>
                        <select id="renew-method" name="payment_method" required class="w-full rounded-lg border border-slate-300 bg-white px-3 py-2 text-xs shadow-sm focus:border-blue-500">
                            <option value="virement">{{ __('Virement bancaire') }}</option>
                            <option value="cheque">{{ __('Chèque') }}</option>
                            <option value="especes">{{ __('Espèces') }}</option>
                            <option value="carte">{{ __('Carte bancaire') }}</option>
                        </select>
                    </div>

                    <div class="flex items-end">
                        <button type="submit" class="w-full rounded-lg bg-blue-700 px-4 py-2 text-xs font-bold text-white shadow-sm transition hover:bg-blue-800">
                            {{ __('Valider le règlement') }}
                        </button>
                    </div>
                </div>
            </form>

            <!-- Tableau des paiements existants -->
            <div class="mt-5 overflow-x-auto">
                <table class="min-w-full divide-y divide-slate-100">
                    <thead class="bg-slate-50">
                        <tr>
                            <th class="px-4 py-2.5 text-left text-xs font-semibold uppercase text-slate-500">{{ __('Réf') }}</th>
                            <th class="px-4 py-2.5 text-left text-xs font-semibold uppercase text-slate-500">{{ __('Date') }}</th>
                            <th class="px-4 py-2.5 text-left text-xs font-semibold uppercase text-slate-500">{{ __('Formule') }}</th>
                            <th class="px-4 py-2.5 text-left text-xs font-semibold uppercase text-slate-500">{{ __('Période') }}</th>
                            <th class="px-4 py-2.5 text-left text-xs font-semibold uppercase text-slate-500">{{ __('Montant') }}</th>
                            <th class="px-4 py-2.5 text-left text-xs font-semibold uppercase text-slate-500">{{ __('Mode') }}</th>
                            <th class="px-4 py-2.5 text-left text-xs font-semibold uppercase text-slate-500">{{ __('Statut') }}</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100">
                        @forelse($organization->payments->sortByDesc('created_at') as $payment)
                            <tr>
                                <td class="whitespace-nowrap px-4 py-2.5 font-mono text-xs font-bold text-slate-900">{{ $payment->reference }}</td>
                                <td class="whitespace-nowrap px-4 py-2.5 text-xs text-slate-600">{{ $payment->created_at->format('d/m/Y') }}</td>
                                <td class="whitespace-nowrap px-4 py-2.5 text-xs font-semibold uppercase text-slate-800">{{ $payment->plan }}</td>
                                <td class="whitespace-nowrap px-4 py-2.5 text-xs text-slate-600">{{ $payment->period_start->format('d/m/Y') }} → {{ $payment->period_end->format('d/m/Y') }}</td>
                                <td class="whitespace-nowrap px-4 py-2.5 text-xs font-black text-slate-900">{{ number_format($payment->amount, 2, ',', ' ') }} {{ $payment->currency }}</td>
                                <td class="whitespace-nowrap px-4 py-2.5 text-xs capitalize text-slate-600">{{ $payment->payment_method }}</td>
                                <td class="whitespace-nowrap px-4 py-2.5">
                                    <span class="inline-flex rounded-full bg-emerald-50 px-2 py-0.5 text-[11px] font-semibold text-emerald-700">
                                        {{ ucfirst($payment->status) }}
                                    </span>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="7" class="px-4 py-6 text-center text-xs text-slate-500">
                                    {{ __('Aucune transaction enregistrée pour cette organisation.') }}
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </section>
    </div>
</div>
@endsection
