<?php

namespace App\Http\Controllers;

use App\Mail\OrganizationApprovedMail;
use App\Mail\OrganizationRejectedMail;
use App\Models\Organization;
use App\Models\User;
use App\Services\TenantDatabaseManager;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Mail;
use Illuminate\Validation\Rule;
use Throwable;

class OrganizationController extends Controller
{
    public function index(Request $request)
    {
        $filter = $request->query('filter', 'all');
        $today = now()->startOfDay();
        $query = Organization::with('database');

        if ($filter === 'pending') {
            $query->where('status', 'pending');
        } elseif ($filter === 'trial') {
            $query->where('plan', 'trial')
                ->where('status', 'active')
                ->whereDate('trial_ends_at', '>=', $today);
        } elseif ($filter === 'expiring') {
            $query->where('plan', '!=', 'trial')
                ->where('status', 'active')
                ->whereDate('subscription_ends_at', '>=', $today)
                ->whereDate('subscription_ends_at', '<=', now()->addDays(7)->endOfDay());
        } elseif ($filter === 'revenue') {
            $query->where('plan', '!=', 'trial')
                ->where('status', 'active')
                ->where(function ($subscriptions) use ($today) {
                    $subscriptions->whereNull('subscription_ends_at')
                        ->orWhereDate('subscription_ends_at', '>=', $today);
                });
        } else {
            $filter = 'all';
        }

        $filterDetails = [
            'all' => ['title' => 'Toutes les organisations', 'description' => 'Consultez les espaces clients, leurs formules et leur état d’activité.'],
            'pending' => ['title' => 'En attente de validation', 'description' => 'Organisations nouvellement créées en attente d’approbation par le superviseur.'],
            'trial' => ['title' => 'Essais gratuits en cours', 'description' => 'Organisations actives dont la période d’essai n’est pas encore expirée.'],
            'expiring' => ['title' => 'Abonnements expirant bientôt', 'description' => 'Abonnements payants actifs arrivant à échéance dans les 7 prochains jours.'],
            'revenue' => ['title' => 'Abonnements actifs — revenus mensuels', 'description' => 'Organisations ayant une formule payante active. Le montant réel dépend des tarifs et paiements configurés.'],
        ][$filter];

        $pendingCount = Organization::where('status', 'pending')->count();
        $organizations = $query->latest()->paginate(20)->withQueryString();

        return view('organizations.index', compact('organizations', 'filter', 'filterDetails', 'pendingCount'));
    }

    public function create()
    {
        return view('organizations.create');
    }

    public function store(Request $request, TenantDatabaseManager $tenantDatabases)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'slug' => 'required|string|alpha_dash|max:50|unique:organizations,slug',
            'email' => 'required|email|unique:organizations,email',
            'phone' => 'nullable|string|max:20',
            'address' => 'nullable|string|max:255',
            'city' => 'nullable|string|max:100',
            'country' => 'nullable|string|max:100',
            'plan' => 'required|in:trial,starter,pro,enterprise',
            'admin_name' => 'required|string|max:255',
            'admin_email' => 'required|email|unique:users,email',
            'admin_password' => 'required|min:16',
        ]);

        // Créer l'organisation
        $organization = Organization::create([
            'name' => $validated['name'],
            'slug' => $validated['slug'],
            'email' => $validated['email'],
            'phone' => $validated['phone'] ?? null,
            'address' => $validated['address'] ?? null,
            'city' => $validated['city'] ?? null,
            'country' => $validated['country'] ?? 'Maroc',
            'plan' => $validated['plan'],
            'trial_ends_at' => $validated['plan'] === 'trial' ? now()->addDays(14) : null,
            'status' => 'active',
        ]);

        $organization->updatePlanLimits();

        try {
            $database = $tenantDatabases->provision($organization);
            $admin = User::on(config('database.central'))->create([
                'name' => $validated['admin_name'],
                'email' => $validated['admin_email'],
                'password' => Hash::make($validated['admin_password']),
                'role' => 'administrateur',
                'organization_id' => $organization->id,
                'is_active' => true,
                'must_change_password' => true,
            ]);
            $tenantDatabases->copyUser($admin, $database);
        } catch (Throwable $exception) {
            Log::error('Échec de la création d’une organisation ou de sa base tenant.', [
                'organization_id' => $organization->id,
                'exception' => $exception,
            ]);

            if (isset($database)) {
                try {
                    $tenantDatabases->deleteTenantDatabase($database);
                } catch (Throwable $cleanupException) {
                    Log::error('Échec du nettoyage de la base tenant après la création d’une organisation.', [
                        'organization_id' => $organization->id,
                        'exception' => $cleanupException,
                    ]);
                }
            }

            if (isset($admin)) {
                $admin->delete();
            }

            $organization->delete();

            return back()->withInput($request->except('admin_password'))
                ->with('error', __('Impossible de créer l’espace et sa base de données. Vérifiez la configuration MySQL et réessayez.'));
        }

        $organization->current_users = 1;
        $organization->save();

        return redirect()->route('admin.organizations.index')
            ->with('success', __('Organisation créée avec succès'));
    }

    public function show(Organization $organization)
    {
        $organization->recalculateCurrentUsers();
        $organization->load('database', 'users', 'payments');

        return view('organizations.show', compact('organization'));
    }

    public function edit(Organization $organization)
    {
        return view('organizations.edit', compact('organization'));
    }

    public function update(Request $request, Organization $organization)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'email' => ['required', 'email', Rule::unique('organizations')->ignore($organization->id)],
            'phone' => 'nullable|string|max:20',
            'address' => 'nullable|string|max:255',
            'city' => 'nullable|string|max:100',
            'country' => 'nullable|string|max:100',
            'plan' => 'required|in:trial,starter,pro,enterprise',
            'status' => 'required|in:active,suspended,cancelled',
            'primary_color' => 'nullable|string|max:7',
        ]);

        $previousPlan = $organization->plan;
        $organization->update($validated);

        if ($previousPlan !== $organization->plan) {
            $organization->updatePlanLimits();
        }
        $this->forgetTenantCache($organization);

        return redirect()->route('admin.organizations.show', $organization)
            ->with('success', __('Organisation mise à jour avec succès'));
    }

    public function destroy(Organization $organization, TenantDatabaseManager $tenantDatabases)
    {
        if ($organization->database) {
            $tenantDatabases->deleteTenantDatabase($organization->database);
        }

        $organization->delete();
        $this->forgetTenantCache($organization);

        return redirect()->route('admin.organizations.index')
            ->with('success', __('Organisation et données associées supprimées avec succès.'));
    }

    public function suspend(Request $request, Organization $organization)
    {
        $validated = $request->validate([
            'suspension_reason' => ['nullable', 'string', 'max:500'],
        ]);

        $organization->update([
            'status' => 'suspended',
            'suspended_by' => $request->user()->id,
            'suspended_at' => now(),
            'suspension_reason' => $validated['suspension_reason'] ?? null,
        ]);
        $this->forgetTenantCache($organization);

        return back()->with('success', __('Organisation suspendue'));
    }

    public function activate(Organization $organization)
    {
        $organization->update([
            'status' => 'active',
            'suspended_by' => null,
            'suspended_at' => null,
            'suspension_reason' => null,
        ]);
        $this->forgetTenantCache($organization);

        return back()->with('success', __('Organisation activée'));
    }

    public function approve(Request $request, Organization $organization, TenantDatabaseManager $tenantDatabases)
    {
        $organization->update([
            'status' => 'active',
            'approved_at' => now(),
            'approved_by' => $request->user()->id,
            'rejection_reason' => null,
        ]);

        // Activer les utilisateurs administrateurs associés dans la base centrale
        $users = User::on(config('database.central'))
            ->where('organization_id', $organization->id)
            ->get();

        foreach ($users as $user) {
            $user->update(['is_active' => true]);
            if ($organization->database) {
                try {
                    $tenantDatabases->copyUser($user, $organization->database);
                } catch (Throwable $e) {
                    Log::warning("Impossible de synchroniser l'utilisateur {$user->id} avec la base tenant: {$e->getMessage()}");
                }
            }
        }

        $this->forgetTenantCache($organization);

        // Envoyer l'email de confirmation au compte administrateur
        $primaryAdmin = $users->firstWhere('role', 'administrateur') ?? $users->first();
        if ($primaryAdmin) {
            try {
                Mail::to($primaryAdmin->email)->send(new OrganizationApprovedMail($organization, $primaryAdmin));
            } catch (Throwable $e) {
                Log::warning("Impossible d'envoyer l'email d'approbation d'organisation: {$e->getMessage()}");
            }
        }

        return back()->with('success', "L'organisation '{$organization->name}' et son administrateur ont été validés et activés avec succès.");
    }

    public function reject(Request $request, Organization $organization)
    {
        $validated = $request->validate([
            'rejection_reason' => 'nullable|string|max:500',
        ]);

        $organization->update([
            'status' => 'rejected',
            'rejection_reason' => $validated['rejection_reason'] ?? 'Non conforme aux critères de validation.',
        ]);

        // Désactiver les utilisateurs
        User::on(config('database.central'))
            ->where('organization_id', $organization->id)
            ->update(['is_active' => false]);

        $this->forgetTenantCache($organization);

        $primaryAdmin = User::on(config('database.central'))
            ->where('organization_id', $organization->id)
            ->where('role', 'administrateur')
            ->first();

        if ($primaryAdmin) {
            try {
                Mail::to($primaryAdmin->email)->send(new OrganizationRejectedMail(
                    $organization,
                    $primaryAdmin,
                    $organization->rejection_reason
                ));
            } catch (Throwable $e) {
                Log::warning("Impossible d'envoyer l'email de refus d'organisation: {$e->getMessage()}");
            }
        }

        return back()->with('success', "L'organisation '{$organization->name}' a été rejetée.");
    }

    private function forgetTenantCache(Organization $organization): void
    {
        Cache::forget("tenant_{$organization->slug}");
    }
}
