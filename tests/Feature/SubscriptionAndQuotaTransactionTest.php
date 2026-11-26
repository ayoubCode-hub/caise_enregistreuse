<?php

namespace Tests\Feature;

use App\Models\Organization;
use App\Models\SubscriptionPayment;
use App\Models\User;
use App\Services\SubscriptionService;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Validation\ValidationException;
use Tests\TestCase;

class SubscriptionAndQuotaTransactionTest extends TestCase
{
    use RefreshDatabase;

    public function test_organization_admin_can_view_subscription_page_with_quotas_and_plans(): void
    {
        $organization = Organization::create([
            'name' => 'Boutique Atlas',
            'slug' => 'boutique-atlas',
            'email' => 'contact@atlas.ma',
            'plan' => 'starter',
            'max_users' => 2,
            'max_terminals' => 1,
            'current_users' => 1,
            'status' => 'active',
        ]);

        $admin = User::create([
            'name' => 'Admin Atlas',
            'email' => 'admin@atlas.ma',
            'password' => 'secret12345678',
            'role' => 'administrateur',
            'organization_id' => $organization->id,
            'is_active' => true,
        ]);

        $this->actingAs($admin)
            ->get(route('subscription.index'))
            ->assertOk()
            ->assertSee('Boutique Atlas')
            ->assertSee('Starter')
            ->assertSee('Comptes Utilisateurs Actifs')
            ->assertSee('Pro')
            ->assertSee('Enterprise')
            ->assertSee('Montant à régler chez Cash Plus')
            ->assertSee('payment-amount');
    }

    public function test_cash_plus_payment_stays_pending_until_super_admin_confirms_the_received_amount(): void
    {
        $organization = Organization::create([
            'name' => 'Boutique Atlas',
            'slug' => 'boutique-atlas',
            'email' => 'contact@atlas.ma',
            'plan' => 'starter',
            'max_users' => 2,
            'max_terminals' => 1,
            'current_users' => 1,
            'status' => 'active',
        ]);

        $admin = User::create([
            'name' => 'Admin Atlas',
            'email' => 'admin@atlas.ma',
            'password' => 'secret12345678',
            'role' => 'administrateur',
            'organization_id' => $organization->id,
            'is_active' => true,
        ]);

        $response = $this->actingAs($admin)
            ->post(route('subscription.pay'), [
                'plan' => 'pro',
                'duration_months' => 6,
                'payment_method' => 'cash_plus',
                'notes' => 'Paiement Cash Plus',
            ]);

        $response->assertRedirect(route('subscription.index'));
        $response->assertSessionHas('success');
        $response->assertSessionHas('pending_payment_id');

        // The plan must not become active before the external payment is received.
        $organization->refresh();
        $this->assertEquals('starter', $organization->plan);
        $this->assertNull($organization->subscription_ends_at);

        $payment = SubscriptionPayment::where('organization_id', $organization->id)->first();
        $this->assertNotNull($payment);
        $this->assertEquals('pro', $payment->plan);
        $this->assertEquals(6, $payment->duration_months);
        $this->assertEquals(SubscriptionService::PLAN_PRICES['pro'] * 6, (float) $payment->amount);
        $this->assertEquals('cash_plus', $payment->payment_method);
        $this->assertEquals('pending', $payment->status);

        $this->actingAs($admin)
            ->get(route('subscription.payment-reference', $payment->id))
            ->assertOk()
            ->assertSee($payment->reference)
            ->assertSee('4 140,00')
            ->assertSee('Référence interne');

        $superAdmin = User::create([
            'name' => 'Super Admin',
            'email' => 'super-confirm@caisse.com',
            'password' => 'secret12345678',
            'role' => 'super_admin',
            'is_active' => true,
        ]);

        $this->flushSession();

        $this->actingAs($superAdmin)
            ->post(route('admin.transactions.confirm-cash-plus', $payment->id), [
                'amount_received' => '4140.00',
                'account_verified' => '1',
            ])
            ->assertRedirect(route('admin.transactions.index'))
            ->assertSessionHas('success');

        $payment->refresh();
        $organization->refresh();
        $this->assertEquals('completed', $payment->status);
        $this->assertEquals(4140, (float) $payment->amount_received);
        $this->assertEquals($superAdmin->id, $payment->confirmed_by_user_id);
        $this->assertNotNull($payment->confirmed_at);
        $this->assertEquals('pro', $organization->plan);
        $this->assertEquals(5, $organization->max_users);
        $this->assertEquals(3, $organization->max_terminals);
        $this->assertNotNull($organization->subscription_ends_at);
    }

    public function test_cash_plus_confirmation_rejects_an_amount_that_does_not_match_the_request(): void
    {
        $organization = Organization::create([
            'name' => 'Boutique Atlas',
            'slug' => 'boutique-atlas',
            'email' => 'contact@atlas.ma',
            'plan' => 'starter',
            'max_users' => 2,
            'max_terminals' => 1,
            'current_users' => 1,
            'status' => 'active',
        ]);
        $admin = User::create([
            'name' => 'Admin Atlas',
            'email' => 'admin@atlas.ma',
            'password' => 'secret12345678',
            'role' => 'administrateur',
            'organization_id' => $organization->id,
            'is_active' => true,
        ]);

        $this->actingAs($admin)->post(route('subscription.pay'), [
            'plan' => 'pro',
            'duration_months' => 1,
            'payment_method' => 'cash_plus',
        ]);
        $payment = SubscriptionPayment::where('organization_id', $organization->id)->firstOrFail();

        $superAdmin = User::create([
            'name' => 'Super Admin',
            'email' => 'super-mismatch@caisse.com',
            'password' => 'secret12345678',
            'role' => 'super_admin',
            'is_active' => true,
        ]);

        $this->flushSession();

        $this->actingAs($superAdmin)
            ->from(route('admin.transactions.index'))
            ->post(route('admin.transactions.confirm-cash-plus', $payment->id), [
                'amount_received' => '689.99',
                'account_verified' => '1',
            ])
            ->assertSessionHasErrors('amount_received');

        $payment->refresh();
        $organization->refresh();
        $this->assertEquals('pending', $payment->status);
        $this->assertNull($payment->amount_received);
        $this->assertEquals('starter', $organization->plan);
    }

    public function test_cash_plus_enterprise_confirmation_saves_a_quota_that_fits_mysql_integer_columns(): void
    {
        $organization = Organization::create([
            'name' => 'Grand Magasin',
            'slug' => 'grand-magasin-enterprise',
            'email' => 'contact@grand-enterprise.ma',
            'plan' => 'starter',
            'max_users' => 2,
            'max_terminals' => 1,
            'current_users' => 1,
            'status' => 'active',
        ]);
        $admin = User::create([
            'name' => 'Admin Grand Magasin',
            'email' => 'admin@grand-enterprise.ma',
            'password' => 'secret12345678',
            'role' => 'administrateur',
            'organization_id' => $organization->id,
            'is_active' => true,
        ]);

        $this->actingAs($admin)->post(route('subscription.pay'), [
            'plan' => 'enterprise',
            'duration_months' => 12,
            'payment_method' => 'cash_plus',
        ]);
        $payment = SubscriptionPayment::where('organization_id', $organization->id)->firstOrFail();

        $superAdmin = User::create([
            'name' => 'Super Admin',
            'email' => 'super-enterprise@caisse.com',
            'password' => 'secret12345678',
            'role' => 'super_admin',
            'is_active' => true,
        ]);

        $this->flushSession();

        $this->actingAs($superAdmin)
            ->post(route('admin.transactions.confirm-cash-plus', $payment->id), [
                'amount_received' => '17880.00',
                'account_verified' => '1',
            ])
            ->assertRedirect(route('admin.transactions.index'));

        $organization->refresh();
        $payment->refresh();
        $this->assertEquals('enterprise', $organization->plan);
        $this->assertEquals(Organization::UNLIMITED_QUOTA, $organization->max_users);
        $this->assertEquals(Organization::UNLIMITED_QUOTA, $organization->max_terminals);
        $this->assertEquals('completed', $payment->status);
    }

    public function test_super_admin_can_renew_an_organization_subscription_and_view_in_transactions(): void
    {
        $superAdmin = User::create([
            'name' => 'Super Admin',
            'email' => 'super@caisse.com',
            'password' => 'secret12345678',
            'role' => 'super_admin',
            'is_active' => true,
        ]);

        $organization = Organization::create([
            'name' => 'Supermarché Élite',
            'slug' => 'supermarche-elite',
            'email' => 'contact@elite.ma',
            'plan' => 'trial',
            'max_users' => 2,
            'max_terminals' => 1,
            'current_users' => 1,
            'status' => 'active',
        ]);

        $response = $this->actingAs($superAdmin)
            ->post(route('admin.organizations.renew', $organization), [
                'plan' => 'enterprise',
                'duration_months' => 12,
                'payment_method' => 'virement',
                'amount' => 15000,
                'notes' => 'Contrat annuel réseau magasins',
            ]);

        $response->assertRedirect(route('admin.organizations.show', $organization));
        $organization->refresh();

        $this->assertEquals('enterprise', $organization->plan);
        $this->assertEquals(Organization::UNLIMITED_QUOTA, $organization->max_users);

        // Vérifier dans le journal global des transactions du super-admin
        $this->actingAs($superAdmin)
            ->get(route('admin.transactions.index'))
            ->assertOk()
            ->assertSee('Supermarché Élite')
            ->assertSee('enterprise')
            ->assertSee('15 000,00')
            ->assertSee('value="cash_plus"', false)
            ->assertSee('value="especes"', false)
            ->assertDontSee('value="carte"', false)
            ->assertDontSee('value="virement"', false)
            ->assertDontSee('value="cheque"', false);
    }

    public function test_subscription_service_prevents_downgrading_when_active_users_exceed_new_plan_limit(): void
    {
        $organization = Organization::create([
            'name' => 'Grand Magasin',
            'slug' => 'grand-magasin',
            'email' => 'contact@grand.ma',
            'plan' => 'pro',
            'max_users' => 5,
            'current_users' => 4,
            'status' => 'active',
        ]);

        // Créer 4 utilisateurs actifs
        for ($i = 1; $i <= 4; $i++) {
            User::create([
                'name' => "User {$i}",
                'email' => "user{$i}@grand.ma",
                'password' => 'secret12345678',
                'role' => 'caissier',
                'organization_id' => $organization->id,
                'is_active' => true,
            ]);
        }

        $service = new SubscriptionService();

        // Tentative de rétrograder vers Starter (limité à 2 utilisateurs alors qu'il y en a 4)
        $this->expectException(ValidationException::class);
        $service->processSubscriptionPayment($organization, [
            'plan' => 'starter',
            'duration_months' => 1,
        ]);
    }

    public function test_reactivating_user_beyond_quota_is_rejected_transactionally(): void
    {
        $organization = Organization::create([
            'name' => 'Pharmacie Centrale',
            'slug' => 'pharmacie-centrale',
            'email' => 'contact@pharma.ma',
            'plan' => 'starter',
            'max_users' => 2,
            'current_users' => 2,
            'status' => 'active',
        ]);

        $admin = User::create([
            'name' => 'Admin Pharma',
            'email' => 'admin@pharma.ma',
            'password' => 'secret12345678',
            'role' => 'administrateur',
            'organization_id' => $organization->id,
            'is_active' => true,
        ]);

        $cashier = User::create([
            'name' => 'Caissier 1',
            'email' => 'caissier1@pharma.ma',
            'password' => 'secret12345678',
            'role' => 'caissier',
            'organization_id' => $organization->id,
            'is_active' => true,
        ]);

        // Un 3ème compte inactif
        $inactiveUser = User::create([
            'name' => 'Caissier Extra',
            'email' => 'extra@pharma.ma',
            'password' => 'secret12345678',
            'role' => 'caissier',
            'organization_id' => $organization->id,
            'is_active' => false,
        ]);

        // Tentative de le réactiver alors que les 2 places sont occupées
        $response = $this->actingAs($admin)
            ->put(route('utilisateurs.update', $inactiveUser), [
                'name' => 'Caissier Extra',
                'email' => 'extra@pharma.ma',
                'role' => 'caissier',
                'is_active' => 1,
            ]);

        $response->assertSessionHasErrors('is_active');
        $inactiveUser->refresh();
        $this->assertFalse($inactiveUser->is_active);
    }
}

