@extends('layouts.app')

@section('title', 'Mon Abonnement & Facturation | CaissePro')
@section('page-title', 'Mon Abonnement & Facturation')
@section('page-description', 'Choisissez votre formule, consultez le montant à régler et suivez votre paiement Cash Plus.')

@section('content')
    <?php $subEndDate = $organization->plan === 'trial' ? $organization->trial_ends_at : $organization->subscription_ends_at; $daysRemaining = $subEndDate ? (int) now()->startOfDay()->diffInDays($subEndDate->startOfDay(), false) : null; ?>
    @if($daysRemaining !== null && $daysRemaining >= 0 && $daysRemaining <= 7)
        <div class="mb-6 rounded-xl border {{ $daysRemaining <= 3 ? 'border-rose-200 bg-rose-50' : 'border-amber-200 bg-amber-50' }} p-4 text-sm text-slate-700">
            <strong>{{ $daysRemaining === 0 ? __('Votre abonnement expire aujourd\'hui.') : __('Votre abonnement expire dans :days jour(s).', ['days' => $daysRemaining]) }}</strong>
            {{ __('Renouvelez-le avant la fin pour éviter toute interruption de service.') }}
        </div>
    @endif
<div class="mx-auto max-w-[1400px] space-y-8">
    @if(session('success'))
        <div role="status" class="flex flex-col gap-3 rounded-xl border border-emerald-200 bg-emerald-50 px-4 py-3 text-sm text-emerald-800 sm:flex-row sm:items-center sm:justify-between">
            <div class="flex items-start gap-3">
                <svg class="mt-0.5 h-5 w-5 shrink-0 text-emerald-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="m5 12 4 4L19 6"/></svg>
                <p>{{ session('success') }}</p>
            </div>
            @if(session('pending_payment_id'))
                <a href="{{ route('subscription.payment-reference', session('pending_payment_id')) }}" target="_blank" rel="noopener" class="inline-flex shrink-0 items-center justify-center rounded-lg bg-emerald-700 px-4 py-2 text-xs font-bold text-white hover:bg-emerald-800">
                    {{ __('Imprimer la référence') }}
                </a>
            @endif
        </div>
    @endif

    @if($errors->any())
        <div role="alert" class="rounded-xl border border-rose-200 bg-rose-50 px-4 py-3 text-sm text-rose-800">
            <p class="font-semibold">{{ __('Impossible de traiter la demande :') }}</p>
            <ul class="mt-1.5 list-disc list-inside space-y-1">
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <!-- Cartouche Statut et Quotas actuels -->
    <div class="rounded-2xl border border-slate-200 bg-white p-6 shadow-sm lg:p-8">
        <div class="flex flex-col gap-6 lg:flex-row lg:items-center lg:justify-between border-b border-slate-100 pb-6">
            <div>
                <div class="flex items-center gap-3">
                    <span class="inline-flex items-center rounded-lg bg-emerald-100 px-3 py-1 text-sm font-bold uppercase tracking-wider text-emerald-800">
                        {{ __('Formule') }} {{ ucfirst($organization->plan) }}
                    </span>
                    <span class="inline-flex items-center gap-1.5 rounded-full px-2.5 py-0.5 text-xs font-semibold {{ $organization->isSubscriptionActive() ? 'bg-emerald-50 text-emerald-700' : 'bg-rose-50 text-rose-700' }}">
                        <span class="h-1.5 w-1.5 rounded-full {{ $organization->isSubscriptionActive() ? 'bg-emerald-500' : 'bg-rose-500' }}"></span>
                        {{ $organization->isSubscriptionActive() ? 'Actif' : 'Expiré / Inactif' }}
                    </span>
                </div>
                <h2 class="mt-3 text-2xl font-bold tracking-tight text-slate-900">{{ $organization->name }}</h2>
                <p class="mt-1 text-sm text-slate-500">
                    @if($organization->plan === 'trial')
                        {{ __("Période d'essai se terminant le") }} <strong class="text-slate-800">{{ $organization->trial_ends_at ? $organization->trial_ends_at->format('d/m/Y') : '—' }}</strong>.
                    @else
                        {{ __("Abonnement valide jusqu'au") }} <strong class="text-slate-800">{{ $organization->subscription_ends_at ? $organization->subscription_ends_at->format('d/m/Y') : __('Illimité') }}</strong>.
                    @endif
                </p>
            </div>
            <div>
                <a href="#plans-selection" class="inline-flex items-center justify-center gap-2 rounded-xl bg-emerald-700 px-5 py-3 text-sm font-semibold text-white shadow-sm transition hover:bg-emerald-800 focus:outline-none focus:ring-2 focus:ring-emerald-600 focus:ring-offset-2">
                    <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/></svg>
                    {{ __('Mettre à niveau ou renouveler') }}
                </a>
            </div>
        </div>

        <!-- Jauges de Quotas Utilisateurs & Terminaux -->
        <div class="mt-6 grid gap-6 sm:grid-cols-2">
            <!-- Jauge Utilisateurs -->
            <?php
                $isUnlimitedUsers = $organization->plan === 'enterprise';
                $usersPercent = $isUnlimitedUsers ? 0 : min(100, round(($organization->current_users / max(1, $organization->max_users)) * 100));
            ?>
            <div class="rounded-xl border border-slate-100 bg-slate-50/60 p-5">
                <div class="flex items-center justify-between">
                    <div>
                        <p class="text-xs font-semibold uppercase tracking-wider text-slate-500">{{ __('Comptes Utilisateurs Actifs') }}</p>
                        <p class="mt-1 text-2xl font-bold text-slate-900">
                            {{ $organization->current_users }}
                            <span class="text-sm font-normal text-slate-500">{{ __('/ max') }}</span>
                        </p>
                    </div>
                    <div class="flex h-11 w-11 items-center justify-center rounded-xl bg-blue-100 text-blue-700">
                        <svg class="h-6 w-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z"/></svg>
                    </div>
                </div>
                @if(!$isUnlimitedUsers)
                    <div class="mt-4">
                        <div class="h-2.5 w-full overflow-hidden rounded-full bg-slate-200">
                            <div class="h-full rounded-full transition-all duration-300 {{ $usersPercent >= 100 ? 'bg-rose-600' : ($usersPercent >= 80 ? 'bg-amber-500' : 'bg-emerald-600') }}" style="width: {{ $usersPercent }}%"></div>
                        </div>
                        <p class="mt-1.5 text-right text-xs font-medium text-slate-500">{{ $usersPercent }}{{ __('% du quota utilisé') }}</p>
                    </div>
                @else
                    <p class="mt-4 text-xs font-medium text-emerald-700">{{ __('✓ Aucun plafond d\'utilisateurs imposé sur votre formule.') }}</p>
                @endif
            </div>

            <!-- Jauge Terminaux -->
            <?php
                $isUnlimitedTerminals = $organization->plan === 'enterprise';
                $terminalsPercent = $isUnlimitedTerminals ? 0 : min(100, round(($organization->current_terminals / max(1, $organization->max_terminals)) * 100));
            ?>
            <div class="rounded-xl border border-slate-100 bg-slate-50/60 p-5">
                <div class="flex items-center justify-between">
                    <div>
                        <p class="text-xs font-semibold uppercase tracking-wider text-slate-500">{{ __('Terminaux de Caisse') }}</p>
                        <p class="mt-1 text-2xl font-bold text-slate-900">
                            {{ $organization->current_terminals }}
                            <span class="text-sm font-normal text-slate-500">{{ __('/ max') }}</span>
                        </p>
                    </div>
                    <div class="flex h-11 w-11 items-center justify-center rounded-xl bg-purple-100 text-purple-700">
                        <svg class="h-6 w-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9.75 17L9 20l-1 1h8l-1-1-.75-3M3 13h18M5 17h14a2 2 0 002-2V5a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"/></svg>
                    </div>
                </div>
                @if(!$isUnlimitedTerminals)
                    <div class="mt-4">
                        <div class="h-2.5 w-full overflow-hidden rounded-full bg-slate-200">
                            <div class="h-full rounded-full transition-all duration-300 {{ $terminalsPercent >= 100 ? 'bg-rose-600' : 'bg-emerald-600' }}" style="width: {{ $terminalsPercent }}%"></div>
                        </div>
                        <p class="mt-1.5 text-right text-xs font-medium text-slate-500">{{ $terminalsPercent }}{{ __('% du quota utilisé') }}</p>
                    </div>
                @else
                    <p class="mt-4 text-xs font-medium text-emerald-700">{{ __('✓ Terminaux illimités sur votre formule.') }}</p>
                @endif
            </div>
        </div>
    </div>

    <!-- Choix des Formules & Règlement -->
    <div id="plans-selection" class="space-y-6">
        <div>
            <h3 class="text-xl font-bold tracking-tight text-slate-900">{{ __('Choisissez votre formule et durée') }}</h3>
            <p class="mt-1 text-sm text-slate-500">{{ __('Le montant est calculé selon la formule et la durée. L’abonnement sera activé après vérification du paiement.') }}</p>
        </div>

        <form action="{{ route('subscription.pay') }}" method="POST" class="space-y-6">
            @csrf
            <div class="grid gap-6 md:grid-cols-3">
                @foreach($plans as $planKey => $plan)
                    <?php
                        $isSelected = old('plan', $organization->plan === 'trial' ? 'starter' : $organization->plan) === $planKey;
                        $isCurrent = $organization->plan === $planKey;
                    ?>
                    <label data-plan-card class="relative flex flex-col justify-between rounded-2xl border-2 p-6 shadow-sm transition cursor-pointer {{ $isSelected ? 'border-emerald-600 bg-emerald-50/20 ring-2 ring-emerald-600/20' : 'border-slate-200 bg-white hover:border-slate-300' }}">
                        <div class="flex items-start justify-between">
                            <div>
                                <span class="text-lg font-bold text-slate-900">{{ $plan['name'] }}</span>
                                <p class="mt-1 text-xs text-slate-500">{{ $plan['description'] }}</p>
                            </div>
                            <input type="radio" name="plan" value="{{ $planKey }}" @checked($isSelected) class="h-5 w-5 text-emerald-600 focus:ring-emerald-500" required>
                        </div>

                        <div class="my-6">
                            <span class="text-3xl font-extrabold text-slate-900">{{ number_format($plan['price'], 0, ',', ' ') }}</span>
                            <span class="text-sm font-medium text-slate-500">{{ __('DH / mois') }}</span>
                            @if(!empty($plan['popular']))
                                <span class="ml-2 inline-flex items-center rounded-full bg-emerald-100 px-2 py-0.5 text-xs font-bold text-emerald-800">{{ __('Recommandé') }}</span>
                            @endif
                            @if($isCurrent)
                                <span class="ml-2 inline-flex items-center rounded-full bg-slate-100 px-2 py-0.5 text-xs font-semibold text-slate-700">{{ __('Actuel') }}</span>
                            @endif
                        </div>

                        <ul class="space-y-2.5 text-xs text-slate-600 border-t border-slate-100 pt-5">
                            @foreach($plan['features'] as $feat)
                                <li class="flex items-center gap-2">
                                    <svg class="h-4 w-4 shrink-0 text-emerald-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/></svg>
                                    <span>{{ $feat }}</span>
                                </li>
                            @endforeach
                        </ul>
                    </label>
                @endforeach
            </div>

            <!-- Paramètres de règlement -->
            <div class="rounded-2xl border border-slate-200 bg-white p-6 shadow-sm">
                <h4 class="text-base font-bold text-slate-900">{{ __('Modalités de la transaction') }}</h4>
                <div class="mt-5 grid gap-5 sm:grid-cols-2 lg:grid-cols-3">
                    <div>
                        <label for="duration_months" class="block text-xs font-bold uppercase tracking-wider text-slate-600 mb-1.5">{{ __('Durée de l\'engagement') }}</label>
                        <select id="duration_months" name="duration_months" required class="w-full rounded-xl border border-slate-300 bg-white px-3.5 py-2.5 text-sm shadow-sm focus:border-emerald-500 focus:ring-4 focus:ring-emerald-500/10">
                            <option value="1" @selected(old('duration_months') == 1)>{{ __('1 Mois') }}</option>
                            <option value="3" @selected(old('duration_months') == 3)>{{ __('3 Mois') }}</option>
                            <option value="6" @selected(old('duration_months') == 6)>{{ __('6 Mois') }}</option>
                            <option value="12" @selected(old('duration_months', 12) == 12)>12 Mois (Annuel)</option>
                        </select>
                    </div>

                    <div>
                        <p class="mb-1.5 text-xs font-bold uppercase tracking-wider text-slate-600">{{ __('Mode de paiement') }}</p>
                        <input type="hidden" name="payment_method" value="cash_plus">
                        <div class="rounded-xl border border-slate-200 bg-slate-50 px-3.5 py-2.5 text-sm font-semibold text-slate-800">
                            {{ __('Paiement en espèces chez Cash Plus') }}
                        </div>
                    </div>

                    <div>
                        <label for="notes" class="block text-xs font-bold uppercase tracking-wider text-slate-600 mb-1.5">Note (optionnelle)</label>
                        <input id="notes" type="text" name="notes" value="{{ old('notes') }}" placeholder="{{ __('Information complémentaire') }}" class="w-full rounded-xl border border-slate-300 bg-white px-3.5 py-2.5 text-sm shadow-sm focus:border-emerald-500 focus:ring-4 focus:ring-emerald-500/10">
                    </div>
                </div>

                <div class="mt-6 flex flex-col gap-2 rounded-xl border border-emerald-200 bg-emerald-50 px-5 py-4 sm:flex-row sm:items-center sm:justify-between">
                    <div>
                        <p class="text-sm font-bold text-emerald-950">{{ __('Montant à régler chez Cash Plus') }}</p>
                        <p class="mt-0.5 text-xs text-emerald-800">{{ __('Référence interne générée après l’enregistrement de la demande.') }}</p>
                    </div>
                    <p class="text-2xl font-black text-emerald-800"><span id="payment-amount">—</span> <span class="text-sm">MAD</span></p>
                </div>

                <div class="mt-6 flex flex-col gap-3 sm:flex-row sm:items-center sm:justify-between border-t border-slate-100 pt-5">
                    <p class="text-xs text-slate-500">
                        {{ __('Après vérification du montant reçu sur le compte Cash Plus, le super-administrateur activera votre abonnement.') }}
                    </p>
                    <button type="submit" class="inline-flex items-center justify-center gap-2 rounded-xl bg-emerald-700 px-6 py-3 text-sm font-bold text-white shadow-md transition hover:bg-emerald-800 focus:outline-none focus:ring-2 focus:ring-emerald-600 focus:ring-offset-2">
                        <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 2h9l5 5v15H4V2h2zm2 0v6h8V2M8 22v-8h8v8"/></svg>
                        {{ __('Enregistrer et obtenir la référence') }}
                    </button>
                </div>
            </div>
        </form>
    </div>

    <!-- Historique des Transactions de cette organisation -->
    <div class="overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-sm">
        <div class="border-b border-slate-100 px-6 py-5">
            <h3 class="text-base font-bold text-slate-900">{{ __('Historique des transactions & règlements') }}</h3>
            <p class="mt-1 text-sm text-slate-500">{{ __('Toutes les opérations enregistrées pour le compte de votre organisation.') }}</p>
        </div>

        <div class="overflow-x-auto">
            <table class="min-w-full divide-y divide-slate-100">
                <thead class="bg-slate-50/80">
                    <tr>
                        <th class="px-6 py-3 text-left text-xs font-semibold uppercase tracking-wider text-slate-500">{{ __('Référence') }}</th>
                        <th class="px-6 py-3 text-left text-xs font-semibold uppercase tracking-wider text-slate-500">{{ __('Date') }}</th>
                        <th class="px-6 py-3 text-left text-xs font-semibold uppercase tracking-wider text-slate-500">{{ __('Formule') }}</th>
                        <th class="px-6 py-3 text-left text-xs font-semibold uppercase tracking-wider text-slate-500">{{ __('Période') }}</th>
                        <th class="px-6 py-3 text-left text-xs font-semibold uppercase tracking-wider text-slate-500">{{ __('Montant') }}</th>
                        <th class="px-6 py-3 text-left text-xs font-semibold uppercase tracking-wider text-slate-500">{{ __('Méthode') }}</th>
                        <th class="px-6 py-3 text-left text-xs font-semibold uppercase tracking-wider text-slate-500">{{ __('Statut') }}</th>
                        <th class="px-6 py-3 text-left text-xs font-semibold uppercase tracking-wider text-slate-500">{{ __('Référence') }}</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                    @forelse($payments as $payment)
                        <tr class="hover:bg-slate-50/50">
                            <td class="whitespace-nowrap px-6 py-4 font-mono text-xs font-bold text-slate-900">{{ $payment->reference }}</td>
                            <td class="whitespace-nowrap px-6 py-4 text-xs text-slate-600">{{ $payment->created_at->format('d/m/Y H:i') }}</td>
                            <td class="whitespace-nowrap px-6 py-4 text-xs font-semibold uppercase text-slate-800">{{ $payment->plan }}</td>
                            <td class="whitespace-nowrap px-6 py-4 text-xs text-slate-600">
                                {{ $payment->period_start->format('d/m/Y') }} → {{ $payment->period_end->format('d/m/Y') }} ({{ $payment->duration_months }} mois)
                            </td>
                            <td class="whitespace-nowrap px-6 py-4 text-xs font-bold text-slate-900">{{ number_format($payment->amount, 2, ',', ' ') }} {{ $payment->currency }}</td>
                            <td class="whitespace-nowrap px-6 py-4 text-xs text-slate-700">{{ $payment->payment_method === 'cash_plus' ? 'Cash Plus' : ucfirst($payment->payment_method) }}</td>
                            <td class="whitespace-nowrap px-6 py-4">
                                <span class="inline-flex items-center rounded-full px-2.5 py-0.5 text-xs font-semibold {{ $payment->status === 'completed' ? 'bg-emerald-50 text-emerald-700' : 'bg-amber-50 text-amber-800' }}">
                                    {{ ucfirst($payment->status) }}
                                </span>
                            </td>
                            <td class="whitespace-nowrap px-6 py-4">
                                @if($payment->payment_method === 'cash_plus')
                                    <a href="{{ route('subscription.payment-reference', $payment->id) }}" target="_blank" rel="noopener" class="text-xs font-semibold text-emerald-700 hover:underline">{{ __('Imprimer') }}</a>
                                @else
                                    <span class="text-xs text-slate-400">—</span>
                                @endif
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="8" class="px-6 py-8 text-center text-sm text-slate-500">
                                {{ __('Aucune transaction enregistrée pour le moment.') }}
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        @if($payments->hasPages())
            <div class="border-t border-slate-100 px-6 py-4">
                {{ $payments->links() }}
            </div>
        @endif
    </div>
</div>
<script>
    document.addEventListener('DOMContentLoaded', () => {
        const prices = @json($planPrices);
        const amount = document.getElementById('payment-amount');
        const duration = document.getElementById('duration_months');
        const planInputs = document.querySelectorAll('input[name="plan"]');

        const updatePaymentSummary = () => {
            const selectedPlan = document.querySelector('input[name="plan"]:checked')?.value;
            const months = Number(duration.value);
            const total = Number(prices[selectedPlan] || 0) * months;
            amount.textContent = new Intl.NumberFormat('fr-FR', {
                minimumFractionDigits: 2,
                maximumFractionDigits: 2,
            }).format(total);

            document.querySelectorAll('[data-plan-card]').forEach((card) => {
                const selected = card.querySelector('input[name="plan"]').checked;
                card.classList.toggle('border-emerald-600', selected);
                card.classList.toggle('bg-emerald-50/20', selected);
                card.classList.toggle('ring-2', selected);
                card.classList.toggle('ring-emerald-600/20', selected);
                card.classList.toggle('border-slate-200', !selected);
                card.classList.toggle('bg-white', !selected);
                card.classList.toggle('hover:border-slate-300', !selected);
            });
        };

        planInputs.forEach((input) => input.addEventListener('change', updatePaymentSummary));
        duration.addEventListener('change', updatePaymentSummary);
        updatePaymentSummary();
    });
</script>
@endsection
