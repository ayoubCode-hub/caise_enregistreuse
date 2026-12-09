@extends('layouts.superadmin')

@section('title', 'Transactions & Paiements Abonnements | CaissePro')

@section('content')
<div class="mx-auto max-w-[1480px] space-y-6 px-4 py-6 sm:px-6 lg:px-8 lg:py-9">
    <header class="flex flex-col gap-5 rounded-2xl border border-slate-200/80 bg-white p-6 shadow-sm sm:flex-row sm:items-center sm:justify-between sm:p-8">
        <div>
            <p class="mb-2 text-xs font-bold uppercase tracking-[0.16em] text-blue-700">{{ __('Plateforme SaaS') }}</p>
            <h1 class="text-2xl font-bold tracking-tight text-slate-900 sm:text-3xl">{{ __('Paiements & Transactions des Organisations') }}</h1>
            <p class="mt-2 max-w-2xl text-sm leading-6 text-slate-500">
                {{ __('Suivi financier de tous les abonnements. Pour Cash Plus, vérifiez le versement sur le compte avant de confirmer le montant reçu : cette confirmation active l’abonnement.') }}
            </p>
        </div>
        <div class="flex items-center gap-3">
            <div class="rounded-xl border border-emerald-200 bg-emerald-50 px-5 py-3 text-right">
                <p class="text-xs font-semibold uppercase tracking-wider text-emerald-800">{{ __('Revenus Cumulés') }}</p>
                <p class="text-2xl font-black text-emerald-700">{{ number_format($totalRevenue, 2, ',', ' ') }} <span class="text-sm font-semibold">MAD</span></p>
            </div>
        </div>
    </header>

    @if(session('success'))
        <div role="status" class="flex items-start gap-3 rounded-xl border border-emerald-200 bg-emerald-50 px-4 py-3 text-sm text-emerald-800">
            <svg aria-hidden="true" class="mt-0.5 h-5 w-5 shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="m5 12 4 4L19 6"/></svg>
            <p>{{ session('success') }}</p>
        </div>
    @endif
    @if($errors->any())
        <div role="alert" class="rounded-xl border border-rose-200 bg-rose-50 px-4 py-3 text-sm text-rose-800">
            @foreach($errors->all() as $error)
                <p>{{ $error }}</p>
            @endforeach
        </div>
    @endif

    <section aria-labelledby="transactions-list-heading" class="overflow-hidden rounded-2xl border border-slate-200/80 bg-white shadow-sm">
        <div class="flex flex-col gap-4 border-b border-slate-100 px-5 py-5 sm:flex-row sm:items-end sm:justify-between sm:px-6">
            <div>
                <h2 id="transactions-list-heading" class="text-base font-bold text-slate-900">{{ __('Journal des opérations financières') }}</h2>
                <p class="mt-1 text-sm text-slate-500">{{ number_format($payments->total(), 0, ',', ' ') }} transaction(s) enregistrée(s)</p>
            </div>

            <form method="GET" action="{{ route('admin.transactions.index') }}" class="flex flex-wrap items-center gap-2">
                <input type="search" name="q" value="{{ $search }}" placeholder="{{ __('Réf, organisation...') }}" class="rounded-xl border border-slate-300 bg-white px-3.5 py-2 text-sm shadow-sm focus:border-blue-500 focus:outline-none focus:ring-4 focus:ring-blue-500/10">

                <select name="plan" class="rounded-xl border border-slate-300 bg-white px-3 py-2 text-sm shadow-sm focus:border-blue-500 focus:outline-none">
                    <option value="">{{ __('Tous les plans') }}</option>
                    <option value="starter" @selected($planFilter === 'starter')>{{ __('Starter') }}</option>
                    <option value="pro" @selected($planFilter === 'pro')>{{ __('Pro') }}</option>
                    <option value="enterprise" @selected($planFilter === 'enterprise')>{{ __('Enterprise') }}</option>
                </select>

                <select name="payment_method" class="rounded-xl border border-slate-300 bg-white px-3 py-2 text-sm shadow-sm focus:border-blue-500 focus:outline-none">
                    <option value="">{{ __('Tout mode de règlement') }}</option>
                    <option value="cash_plus" @selected($methodFilter === 'cash_plus')>Cash Plus</option>
                    <option value="especes" @selected($methodFilter === 'especes')>{{ __('Espèces') }}</option>
                </select>

                <button type="submit" class="rounded-xl bg-slate-900 px-4 py-2 text-sm font-semibold text-white transition hover:bg-slate-700">{{ __('Filtrer') }}</button>
            </form>
        </div>

        <div class="overflow-x-auto">
            <table class="min-w-full divide-y divide-slate-100">
                <thead class="bg-slate-50/80">
                    <tr>
                        <th class="px-5 py-3 text-left text-xs font-semibold uppercase tracking-wide text-slate-500">{{ __('Référence') }}</th>
                        <th class="px-5 py-3 text-left text-xs font-semibold uppercase tracking-wide text-slate-500">{{ __('Date') }}</th>
                        <th class="px-5 py-3 text-left text-xs font-semibold uppercase tracking-wide text-slate-500">{{ __('Organisation') }}</th>
                        <th class="px-5 py-3 text-left text-xs font-semibold uppercase tracking-wide text-slate-500">{{ __('Formule') }}</th>
                        <th class="px-5 py-3 text-left text-xs font-semibold uppercase tracking-wide text-slate-500">{{ __('Période') }}</th>
                        <th class="px-5 py-3 text-left text-xs font-semibold uppercase tracking-wide text-slate-500">{{ __('Montant') }}</th>
                        <th class="px-5 py-3 text-left text-xs font-semibold uppercase tracking-wide text-slate-500">{{ __('Mode') }}</th>
                        <th class="px-5 py-3 text-left text-xs font-semibold uppercase tracking-wide text-slate-500">{{ __('Statut') }}</th>
                        <th class="px-5 py-3 text-left text-xs font-semibold uppercase tracking-wide text-slate-500">{{ __('Vérification') }}</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                    @forelse($payments as $payment)
                        <tr class="hover:bg-slate-50/50">
                            <td class="whitespace-nowrap px-5 py-4 font-mono text-xs font-bold text-slate-900">{{ $payment->reference }}</td>
                            <td class="whitespace-nowrap px-5 py-4 text-xs text-slate-600">{{ $payment->created_at->format('d/m/Y H:i') }}</td>
                            <td class="whitespace-nowrap px-5 py-4">
                                <a href="{{ route('admin.organizations.show', $payment->organization_id) }}" class="text-xs font-semibold text-blue-700 hover:underline">
                                    {{ $payment->organization->name ?? 'Organisation supprimée' }}
                                </a>
                            </td>
                            <td class="whitespace-nowrap px-5 py-4 text-xs font-bold uppercase text-slate-800">{{ $payment->plan }}</td>
                            <td class="whitespace-nowrap px-5 py-4 text-xs text-slate-600">
                                {{ $payment->period_start->format('d/m/Y') }} → {{ $payment->period_end->format('d/m/Y') }}
                                <span class="text-slate-400">({{ $payment->duration_months }} m)</span>
                            </td>
                            <td class="whitespace-nowrap px-5 py-4 text-xs font-black text-slate-900">{{ number_format($payment->amount, 2, ',', ' ') }} {{ $payment->currency }}</td>
                            <td class="whitespace-nowrap px-5 py-4 text-xs text-slate-700">{{ $payment->payment_method === 'cash_plus' ? 'Cash Plus' : ucfirst($payment->payment_method) }}</td>
                            <td class="whitespace-nowrap px-5 py-4">
                                <span class="inline-flex items-center rounded-full px-2.5 py-0.5 text-xs font-semibold {{ $payment->status === 'completed' ? 'bg-emerald-50 text-emerald-700' : ($payment->status === 'pending' ? 'bg-amber-50 text-amber-800' : 'bg-rose-50 text-rose-700') }}">
                                    {{ $payment->status === 'pending' ? 'En attente' : ($payment->status === 'completed' ? 'Confirmé' : ucfirst($payment->status)) }}
                                </span>
                            </td>
                            <td class="min-w-[280px] px-5 py-4">
                                @if($payment->status === 'pending' && $payment->payment_method === 'cash_plus')
                                    <form action="{{ route('admin.transactions.confirm-cash-plus', $payment->id) }}" method="POST" class="space-y-2">
                                        @csrf
                                        <label class="block text-[11px] font-semibold text-slate-600">
                                            {{ __('Montant reçu (MAD)') }}
                                            <input type="number" name="amount_received" min="0.01" step="0.01" value="{{ number_format((float) $payment->amount, 2, '.', '') }}" required class="mt-1 w-full rounded-lg border border-slate-300 px-2.5 py-1.5 text-xs">
                                        </label>
                                        <label class="flex items-start gap-2 text-[11px] text-slate-600">
                                            <input type="checkbox" name="account_verified" value="1" required class="mt-0.5 rounded border-slate-300">
                                            {{ __('Montant vérifié sur le compte Cash Plus') }}
                                        </label>
                                        <button type="submit" class="rounded-lg bg-emerald-700 px-3 py-1.5 text-xs font-bold text-white hover:bg-emerald-800">
                                            {{ __('Confirmer la réception') }}
                                        </button>
                                    </form>
                                @elseif($payment->status === 'completed' && $payment->amount_received !== null)
                                    <span class="text-xs text-slate-600">
                                        {{ number_format((float) $payment->amount_received, 2, ',', ' ') }} MAD reçu
                                        @if($payment->confirmed_at)
                                            le {{ $payment->confirmed_at->format('d/m/Y H:i') }}
                                        @endif
                                    </span>
                                @else
                                    <span class="text-xs text-slate-400">—</span>
                                @endif
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="9" class="px-6 py-8 text-center text-sm text-slate-500">
                                {{ __('Aucune transaction trouvée.') }}
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        @if($payments->hasPages())
            <div class="border-t border-slate-100 px-5 py-4">
                {{ $payments->links() }}
            </div>
        @endif
    </section>
</div>
@endsection
