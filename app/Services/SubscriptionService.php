<?php

namespace App\Services;

use App\Models\Organization;
use App\Models\SubscriptionPayment;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;

class SubscriptionService
{
    /**
     * Prix de référence par mois pour chaque formule en Dirhams marocains (MAD).
     */
    public const PLAN_PRICES = [
        'trial' => 0.00,
        'starter' => 290.00,
        'pro' => 690.00,
        'enterprise' => 1490.00,
    ];

    public function createPendingCashPlusPayment(Organization $organization, array $data, ?User $creator = null): SubscriptionPayment
    {
        $plan = $data['plan'];
        $durationMonths = (int) $data['duration_months'];

        if (! isset(self::PLAN_PRICES[$plan]) || $plan === 'trial' || $durationMonths < 1) {
            throw ValidationException::withMessages([
                'plan' => 'La formule ou la durée choisie est invalide.',
            ]);
        }

        $amount = round(self::PLAN_PRICES[$plan] * $durationMonths, 2);

        return DB::connection(config('database.central'))->transaction(function () use (
            $organization,
            $plan,
            $durationMonths,
            $amount,
            $data,
            $creator
        ) {
            $lockedOrg = Organization::on(config('database.central'))
                ->whereKey($organization->id)
                ->lockForUpdate()
                ->firstOrFail();

            $periodStart = $lockedOrg->subscription_ends_at
                && Carbon::parse($lockedOrg->subscription_ends_at)->isFuture()
                    ? Carbon::parse($lockedOrg->subscription_ends_at)
                    : Carbon::today();
            $periodEnd = $periodStart->copy()->addMonths($durationMonths);

            return SubscriptionPayment::on(config('database.central'))->create([
                'organization_id' => $lockedOrg->id,
                'reference' => 'TXN-'.now()->format('Ymd').'-'.Str::upper(Str::random(6)),
                'plan' => $plan,
                'amount' => $amount,
                'currency' => 'MAD',
                'payment_method' => 'cash_plus',
                'status' => 'pending',
                'duration_months' => $durationMonths,
                'period_start' => $periodStart,
                'period_end' => $periodEnd,
                'notes' => $data['notes'] ?? null,
                'created_by_user_id' => $creator?->id,
            ]);
        });
    }

    public function confirmCashPlusPayment(int $paymentId, float $amountReceived, User $creator): SubscriptionPayment
    {
        return DB::connection(config('database.central'))->transaction(function () use ($paymentId, $amountReceived, $creator) {
            $payment = SubscriptionPayment::on(config('database.central'))
                ->whereKey($paymentId)
                ->lockForUpdate()
                ->firstOrFail();

            if ($payment->payment_method !== 'cash_plus' || $payment->status !== 'pending') {
                throw ValidationException::withMessages([
                    'payment' => 'Cette demande n’est plus en attente de confirmation.',
                ]);
            }

            if ((int) round($amountReceived * 100) !== (int) round((float) $payment->amount * 100)) {
                throw ValidationException::withMessages([
                    'amount_received' => 'Le montant reçu ne correspond pas au montant attendu. La demande reste en attente.',
                ]);
            }

            $lockedOrg = Organization::on(config('database.central'))
                ->whereKey($payment->organization_id)
                ->lockForUpdate()
                ->firstOrFail();

            $activeUsersCount = User::on(config('database.central'))
                ->where('organization_id', $lockedOrg->id)
                ->where('is_active', true)
                ->count();
            $newLimits = $this->limitsForPlan($payment->plan);

            if ($activeUsersCount > $newLimits['max_users']) {
                throw ValidationException::withMessages([
                    'plan' => "Impossible d’activer la formule ".ucfirst($payment->plan)." : l’organisation dépasse le quota d’utilisateurs de cette formule.",
                ]);
            }

            $periodStart = $lockedOrg->subscription_ends_at
                && Carbon::parse($lockedOrg->subscription_ends_at)->isFuture()
                    ? Carbon::parse($lockedOrg->subscription_ends_at)
                    : Carbon::today();
            $periodEnd = $periodStart->copy()->addMonths($payment->duration_months);

            $lockedOrg->plan = $payment->plan;
            $lockedOrg->max_users = $newLimits['max_users'];
            $lockedOrg->max_terminals = $newLimits['max_terminals'];
            $lockedOrg->current_users = $activeUsersCount;
            $lockedOrg->subscription_ends_at = $periodEnd;
            $lockedOrg->status = 'active';
            $lockedOrg->save();

            $payment->update([
                'status' => 'completed',
                'amount_received' => $amountReceived,
                'confirmed_by_user_id' => $creator->id,
                'confirmed_at' => now(),
                'period_start' => $periodStart,
                'period_end' => $periodEnd,
            ]);

            return $payment->refresh();
        });
    }

    /**
     * Traite un paiement ou renouvellement d'abonnement sous transaction sécurisée avec verrouillage pessimiste.
     *
     * @param Organization $organization
     * @param array $data ['plan' => string, 'duration_months' => int, 'payment_method' => string, 'notes' => ?string, 'amount' => ?float]
     * @param User|null $creator
     * @return SubscriptionPayment
     * @throws ValidationException
     */
    public function processSubscriptionPayment(Organization $organization, array $data, ?User $creator = null): SubscriptionPayment
    {
        $plan = $data['plan'];
        $durationMonths = max(1, (int) ($data['duration_months'] ?? 1));
        $paymentMethod = $data['payment_method'] ?? 'carte';
        $notes = $data['notes'] ?? null;

        $calculatedAmount = (float) ($data['amount'] ?? (self::PLAN_PRICES[$plan] ?? 0.00) * $durationMonths);

        return DB::connection(config('database.central'))->transaction(function () use (
            $organization,
            $plan,
            $durationMonths,
            $paymentMethod,
            $notes,
            $calculatedAmount,
            $creator
        ) {
            /** @var Organization $lockedOrg */
            $lockedOrg = Organization::on(config('database.central'))
                ->where('id', $organization->id)
                ->lockForUpdate()
                ->firstOrFail();

            // Calcul du nombre actuel d'utilisateurs actifs
            $activeUsersCount = User::on(config('database.central'))
                ->where('organization_id', $lockedOrg->id)
                ->where('is_active', true)
                ->count();

            // Vérification des limites du nouveau plan
            $newLimits = $this->limitsForPlan($plan);

            if ($activeUsersCount > $newLimits['max_users']) {
                throw ValidationException::withMessages([
                    'plan' => "Impossible de rétrograder vers la formule " . ucfirst($plan) . " : vous avez actuellement {$activeUsersCount} utilisateur(s) actif(s), alors que ce forfait est limité à {$newLimits['max_users']} utilisateur(s). Désactivez d'abord les comptes superflus.",
                ]);
            }

            // Calcul de la période d'abonnement
            $today = Carbon::today();
            if ($lockedOrg->subscription_ends_at && Carbon::parse($lockedOrg->subscription_ends_at)->isFuture()) {
                $periodStart = Carbon::parse($lockedOrg->subscription_ends_at);
            } else {
                $periodStart = $today;
            }
            $periodEnd = $periodStart->copy()->addMonths($durationMonths);

            // Mise à jour de l'organisation
            $lockedOrg->plan = $plan;
            $lockedOrg->max_users = $newLimits['max_users'];
            $lockedOrg->max_terminals = $newLimits['max_terminals'];
            $lockedOrg->current_users = $activeUsersCount;
            $lockedOrg->subscription_ends_at = $periodEnd;
            $lockedOrg->status = 'active';
            $lockedOrg->save();

            // Création de l'enregistrement de paiement de transaction
            $reference = 'TXN-' . now()->format('Ymd') . '-' . Str::upper(Str::random(6));

            return SubscriptionPayment::on(config('database.central'))->create([
                'organization_id' => $lockedOrg->id,
                'reference' => $reference,
                'plan' => $plan,
                'amount' => $calculatedAmount,
                'currency' => 'MAD',
                'payment_method' => $paymentMethod,
                'status' => 'completed',
                'duration_months' => $durationMonths,
                'period_start' => $periodStart,
                'period_end' => $periodEnd,
                'notes' => $notes,
                'created_by_user_id' => $creator?->id,
            ]);
        });
    }

    private function limitsForPlan(string $plan): array
    {
        return match ($plan) {
            'trial', 'starter' => ['max_users' => 2, 'max_terminals' => 1],
            'pro' => ['max_users' => 5, 'max_terminals' => 3],
            'enterprise' => [
                'max_users' => Organization::UNLIMITED_QUOTA,
                'max_terminals' => Organization::UNLIMITED_QUOTA,
            ],
            default => ['max_users' => 2, 'max_terminals' => 1],
        };
    }

    /**
     * Vérifie et réserve transactionnellement une place utilisateur avant création ou réactivation.
     *
     * @param int $organizationId
     * @throws ValidationException
     */
    public function assertCanAddUser(int $organizationId): void
    {
        $org = Organization::on(config('database.central'))
            ->where('id', $organizationId)
            ->lockForUpdate()
            ->firstOrFail();

        $activeUsers = User::on(config('database.central'))
            ->where('organization_id', $organizationId)
            ->where('is_active', true)
            ->count();

        if ($activeUsers >= $org->max_users) {
            throw ValidationException::withMessages([
                'role' => "Limite d'utilisateurs atteinte pour votre forfait (" . ucfirst($org->plan) . " : max {$org->max_users} utilisateur(s)). Veuillez mettre à niveau votre abonnement pour ajouter d'autres comptes.",
            ]);
        }
    }
}
