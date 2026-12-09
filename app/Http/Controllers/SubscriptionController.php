<?php

namespace App\Http\Controllers;

use App\Models\Organization;
use App\Models\SubscriptionPayment;
use App\Services\SubscriptionService;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class SubscriptionController extends Controller
{
    /**
     * Affiche la page de paiement & abonnement pour l'organisation connectée (Tenant Admin).
     */
    public function index(Request $request)
    {
        $user = $request->user();
        $organization = Organization::on(config('database.central'))->findOrFail($user->organization_id);

        // Recalculer le nombre réel d'utilisateurs actifs
        $organization->recalculateCurrentUsers();

        // Récupérer l'historique des transactions de cette organisation
        $payments = SubscriptionPayment::on(config('database.central'))
            ->where('organization_id', $organization->id)
            ->latest()
            ->paginate(10);

        $plans = [
            'starter' => [
                'name' => 'Starter',
                'price' => SubscriptionService::PLAN_PRICES['starter'],
                'max_users' => 2,
                'max_terminals' => 1,
                'description' => __('Idéal pour une boutique ou commerce individuel.'),
                'features' => [__('Jusqu’à 2 utilisateurs'), __('1 terminal de caisse'), __('Gestion complète des stocks'), __('Fidélité client'), __('Support standard')],
            ],
            'pro' => [
                'name' => 'Pro',
                'price' => SubscriptionService::PLAN_PRICES['pro'],
                'max_users' => 5,
                'max_terminals' => 3,
                'description' => __('Pour les commerces en pleine croissance et équipes actives.'),
                'features' => [__('Jusqu’à 5 utilisateurs'), __('3 terminaux de caisse'), __('Rapports avancés & marges'), __('Alertes stocks temps réel'), __('Support prioritaire')],
                'popular' => true,
            ],
            'enterprise' => [
                'name' => 'Enterprise',
                'price' => SubscriptionService::PLAN_PRICES['enterprise'],
                'max_users' => __('Illimité'),
                'max_terminals' => __('Illimité'),
                'description' => __('Pour les grandes structures et réseaux de plusieurs points de vente.'),
                'features' => [__('Utilisateurs illimités'), __('Terminaux illimités'), __('Base de données dédiée isolée'), __('Rapports multisites'), __('Accompagnement VIP dédié')],
            ],
        ];
        $planPrices = array_map(
            static fn (array $plan): float => (float) $plan['price'],
            $plans
        );

        return view('subscription.index', compact('organization', 'payments', 'plans', 'planPrices'));
    }

    /**
     * Traite la transaction de paiement et de changement/renouvellement de formule.
     */
    public function pay(Request $request, SubscriptionService $subscriptionService)
    {
        $validated = $request->validate([
            'plan' => ['required', Rule::in(['starter', 'pro', 'enterprise'])],
            'duration_months' => ['required', 'integer', Rule::in([1, 3, 6, 12])],
            'payment_method' => ['required', Rule::in(['cash_plus'])],
            'notes' => ['nullable', 'string', 'max:500'],
        ]);

        $user = $request->user();
        $organization = Organization::on(config('database.central'))->findOrFail($user->organization_id);

        $payment = $subscriptionService->createPendingCashPlusPayment($organization, $validated, $user);

        return redirect()->route('subscription.index')
            ->with('success', "Demande enregistrée. Réglez {$payment->amount} MAD chez Cash Plus avec la référence {$payment->reference}. L’abonnement sera activé après vérification de la réception.")
            ->with('pending_payment_id', $payment->id);
    }

    public function printReference(Request $request, int $payment)
    {
        $subscriptionPayment = SubscriptionPayment::on(config('database.central'))
            ->where('organization_id', $request->user()->organization_id)
            ->where('payment_method', 'cash_plus')
            ->with('organization')
            ->findOrFail($payment);

        return view('subscription.payment-reference', ['payment' => $subscriptionPayment]);
    }

    public function confirmCashPlusPayment(Request $request, int $payment, SubscriptionService $subscriptionService)
    {
        $validated = $request->validate([
            'amount_received' => ['required', 'numeric', 'gt:0'],
            'account_verified' => ['required', 'accepted'],
        ]);

        $subscriptionPayment = $subscriptionService->confirmCashPlusPayment(
            $payment,
            (float) $validated['amount_received'],
            $request->user()
        );

        return redirect()->route('admin.transactions.index')
            ->with('success', "Paiement {$subscriptionPayment->reference} confirmé. L’abonnement de l’organisation est maintenant actif.");
    }

    /**
     * Enregistre un paiement/renouvellement direct par le Super-Admin pour une organisation donnée.
     */
    public function adminRenew(Request $request, Organization $organization, SubscriptionService $subscriptionService)
    {
        $validated = $request->validate([
            'plan' => ['required', Rule::in(['trial', 'starter', 'pro', 'enterprise'])],
            'duration_months' => ['required', 'integer', 'min:1', 'max:36'],
            'payment_method' => ['required', Rule::in(['carte', 'virement', 'cheque', 'especes'])],
            'amount' => ['nullable', 'numeric', 'min:0'],
            'notes' => ['nullable', 'string', 'max:500'],
        ]);

        $payment = $subscriptionService->processSubscriptionPayment($organization, $validated, $request->user());

        return redirect()->route('admin.organizations.show', $organization)
            ->with('success', "Paiement de {$payment->amount} {$payment->currency} validé (Réf: {$payment->reference}). L'abonnement est prolongé jusqu'au " . $payment->period_end->format('d/m/Y') . '.');
    }

    /**
     * Vue globale de toutes les transactions de la plateforme pour le Super-Admin.
     */
    public function adminTransactions(Request $request)
    {
        $validated = $request->validate([
            'payment_method' => ['nullable', Rule::in(['cash_plus', 'especes'])],
        ]);
        $search = trim((string) $request->query('q', ''));
        $planFilter = $request->query('plan');
        $methodFilter = $validated['payment_method'] ?? null;

        $query = SubscriptionPayment::on(config('database.central'))
            ->with('organization', 'creator')
            ->latest();

        if ($search !== '') {
            $query->where(function ($q) use ($search) {
                $q->where('reference', 'like', "%{$search}%")
                    ->orWhereHas('organization', function ($orgQ) use ($search) {
                        $orgQ->where('name', 'like', "%{$search}%")
                            ->orWhere('email', 'like', "%{$search}%");
                    });
            });
        }

        if ($planFilter) {
            $query->where('plan', $planFilter);
        }

        if ($methodFilter) {
            $query->where('payment_method', $methodFilter);
        }

        $payments = $query->paginate(20)->withQueryString();
        $totalRevenue = SubscriptionPayment::on(config('database.central'))
            ->where('status', 'completed')
            ->sum('amount');

        return view('admin.transactions.index', compact('payments', 'search', 'planFilter', 'methodFilter', 'totalRevenue'));
    }
}
