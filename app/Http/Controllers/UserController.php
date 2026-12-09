<?php

namespace App\Http\Controllers;

use App\Models\Organization;
use App\Models\OrganizationDatabase;
use App\Models\User;
use App\Services\TenantDatabaseManager;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;
use Illuminate\Validation\ValidationException;

class UserController extends Controller
{
    private const GLOBAL_ROLES = ['super_admin', 'superviseur', 'admin_systeme'];

    private const CLIENT_ROLES = ['caissier', 'gerant', 'administrateur'];

    public function index(Request $request)
    {
        $search = trim((string) $request->query('q', ''));
        $perPage = (int) $request->query('per_page', 10);

        if (! in_array($perPage, [10, 25, 50, 100], true)) {
            $perPage = 10;
        }

        $query = User::query();

        if ($request->user()->isPlatformAdministrator()) {
            $query->whereIn('role', self::GLOBAL_ROLES);
        } elseif ($request->user()->isAdministrateur() && $request->user()->organization_id) {
            $query->where('organization_id', $request->user()->organization_id);
        } else {
            abort(403, __('Vous ne pouvez pas gérer cette liste d’utilisateurs.'));
        }

        $users = $query
            ->when($search !== '', function ($query) use ($search) {
                $query->where(function ($query) use ($search) {
                    $query->where('name', 'like', "%{$search}%")
                        ->orWhere('email', 'like', "%{$search}%")
                        ->orWhere('role', 'like', "%{$search}%");
                });
            })
            ->orderBy('name')
            ->paginate($perPage)
            ->withQueryString();

        return view('utilisateurs.index', compact('users', 'search', 'perPage'));
    }

    public function create()
    {
        $roles = auth()->user()?->isPlatformAdministrator() ? self::GLOBAL_ROLES : self::CLIENT_ROLES;

        return view('utilisateurs.form', [
            'user' => new User(['is_active' => true, 'role' => $roles[0] ?? 'caissier']),
            'roles' => $roles,
        ]);
    }

    public function store(Request $request, TenantDatabaseManager $tenantDatabases)
    {
        $roles = $request->user()->isPlatformAdministrator() ? self::GLOBAL_ROLES : self::CLIENT_ROLES;

        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'email', 'max:255', 'unique:users,email'],
            'role' => ['required', Rule::in($roles)],
            'is_active' => ['required', 'boolean'],
            'password' => ['required', 'string', 'min:8', 'confirmed', 'not_in:admin123'],
        ]);

        if (! $request->user()->isPlatformAdministrator()
            && User::on(config('database.central'))->where('email', $validated['email'])->exists()) {
            throw ValidationException::withMessages([
                'email' => 'Cette adresse e-mail est déjà utilisée sur la plateforme.',
            ]);
        }

        $attributes = [
            'name' => $validated['name'],
            'email' => $validated['email'],
            'role' => $validated['role'],
            'is_active' => $validated['is_active'],
            'password' => $validated['password'],
            'must_change_password' => true,
            'organization_id' => $request->user()->isPlatformAdministrator() ? null : $request->user()->organization_id,
        ];

        if ($request->user()->isPlatformAdministrator()) {
            User::create($attributes);
        } else {
            $database = OrganizationDatabase::on(config('database.central'))
                ->where('organization_id', $request->user()->organization_id)
                ->where('is_active', true)
                ->firstOrFail();
            $tenantDatabases->createUser($attributes, $database);
        }

        return redirect()->route($request->user()->isPlatformAdministrator() ? 'admin.utilisateurs.index' : 'utilisateurs.index')
            ->with('success', __('Utilisateur créé. Il devra modifier son mot de passe à sa première connexion.'));
    }

    public function edit(Request $request, User $utilisateur)
    {
        $this->authorizeManagedUser($request, $utilisateur);
        $roles = $request->user()->isPlatformAdministrator() ? self::GLOBAL_ROLES : self::CLIENT_ROLES;

        return view('utilisateurs.form', [
            'user' => $utilisateur,
            'roles' => $roles,
        ]);
    }

    public function update(Request $request, User $utilisateur)
    {
        $this->authorizeManagedUser($request, $utilisateur);
        $roles = $request->user()->isPlatformAdministrator() ? self::GLOBAL_ROLES : self::CLIENT_ROLES;

        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'email', 'max:255', Rule::unique('users', 'email')->ignore($utilisateur->id)],
            'role' => ['required', Rule::in($roles)],
            'is_active' => ['required', 'boolean'],
            'password' => ['nullable', 'string', 'min:8', 'confirmed', 'not_in:admin123'],
        ]);

        if (! $request->user()->isPlatformAdministrator()
            && User::on(config('database.central'))
                ->where('email', $validated['email'])
                ->where('id', '!=', $utilisateur->id)
                ->exists()) {
            throw ValidationException::withMessages([
                'email' => 'Cette adresse e-mail est déjà utilisée sur la plateforme.',
            ]);
        }

        $this->ensureAdministratorRemains($request, $utilisateur, $validated['role'], (bool) $validated['is_active']);

        $wasActive = (bool) $utilisateur->is_active;
        $passwordChanged = filled($validated['password'] ?? null);
        $utilisateur->fill([
            'name' => $validated['name'],
            'email' => $validated['email'],
            'role' => $validated['role'],
            'is_active' => $validated['is_active'],
            'organization_id' => $request->user()->isPlatformAdministrator() ? null : ($utilisateur->organization_id ?? $request->user()->organization_id),
        ]);

        if (! $request->user()->isPlatformAdministrator()) {
            DB::connection(config('database.central'))->transaction(function () use ($validated, $utilisateur, $passwordChanged, $wasActive) {
                /** @var Organization $org */
                $org = Organization::on(config('database.central'))
                    ->where('id', $utilisateur->organization_id)
                    ->lockForUpdate()
                    ->firstOrFail();

                // Si on passe d'inactif à actif, vérifier qu'on ne dépasse pas le quota
                if (! $wasActive && $validated['is_active']) {
                    $activeUsersCount = User::on(config('database.central'))
                        ->where('organization_id', $org->id)
                        ->where('is_active', true)
                        ->count();

                    if ($activeUsersCount >= $org->max_users) {
                        throw ValidationException::withMessages([
                            'is_active' => "Impossible de réactiver cet utilisateur : quota d'utilisateurs atteint pour la formule " . ucfirst($org->plan) . " (max {$org->max_users} utilisateur(s)).",
                        ]);
                    }
                }

                $centralUser = User::on(config('database.central'))->findOrFail($utilisateur->id);
                $centralUser->fill([
                    'name' => $validated['name'],
                    'email' => $validated['email'],
                    'role' => $validated['role'],
                    'is_active' => $validated['is_active'],
                    'organization_id' => $utilisateur->organization_id,
                    'must_change_password' => $passwordChanged ? true : $utilisateur->must_change_password,
                ]);
                if ($passwordChanged) {
                    $centralUser->password = $validated['password'];
                }
                $centralUser->save();

                $org->current_users = User::on(config('database.central'))
                    ->where('organization_id', $org->id)
                    ->where('is_active', true)
                    ->count();
                $org->save();
            });

            if ($passwordChanged) {
                $utilisateur->password = $validated['password'];
                $utilisateur->must_change_password = true;
            }
            $utilisateur->save();
        } else {
            if ($passwordChanged) {
                $utilisateur->password = $validated['password'];
                $utilisateur->must_change_password = true;
            }
            $utilisateur->save();
        }

        return redirect()->route($request->user()->isPlatformAdministrator() ? 'admin.utilisateurs.index' : 'utilisateurs.index')
            ->with('success', $passwordChanged
                ? 'Utilisateur modifié. Le nouveau mot de passe devra être changé à la prochaine connexion.'
                : 'Utilisateur modifié avec succès.');
    }

    public function destroy(Request $request, User $utilisateur)
    {
        $this->authorizeManagedUser($request, $utilisateur);

        if ($request->user()->is($utilisateur)) {
            return back()->with('error', __('Vous ne pouvez pas supprimer votre propre compte.'));
        }

        if ($utilisateur->email === 'admin@caisse.com') {
            return back()->with('error', __('Le compte administrateur initial ne peut pas être supprimé.'));
        }

        $this->ensureAdministratorRemains($request, $utilisateur, null, false);

        $isPlatformAdministrator = $request->user()->isPlatformAdministrator();
        if (! $isPlatformAdministrator) {
            $utilisateur->setConnection(DB::getDefaultConnection());
        }

        if (! $isPlatformAdministrator
            && ($utilisateur->factures()->exists()
                || $utilisateur->caisseSessions()->exists()
                || $utilisateur->mouvements()->exists()
                || $utilisateur->commandes()->exists())) {
            return back()->with('error', __('Cet utilisateur possède un historique. Désactivez son compte au lieu de le supprimer.'));
        }

        $orgId = $utilisateur->organization_id;
        $utilisateur->delete();

        if (! $isPlatformAdministrator) {
            DB::connection(config('database.central'))->transaction(function () use ($utilisateur, $orgId) {
                User::on(config('database.central'))->whereKey($utilisateur->id)->delete();
                if ($orgId) {
                    $org = Organization::on(config('database.central'))->find($orgId);
                    if ($org) {
                        $org->recalculateCurrentUsers();
                    }
                }
            });
        }

        return redirect()->route($isPlatformAdministrator ? 'admin.utilisateurs.index' : 'utilisateurs.index')
            ->with('success', __('Utilisateur supprimé avec succès.'));
    }

    private function ensureAdministratorRemains(Request $request, User $user, ?string $role, bool $isActive): void
    {
        if ($request->user()->is($user) && ($role !== 'administrateur' || ! $isActive)) {
            throw ValidationException::withMessages([
                'role' => 'Vous ne pouvez pas retirer votre propre accès administrateur.',
            ]);
        }

        $removesActiveAdministrator = $user->isAdministrateur()
            && $user->is_active
            && ($role !== 'administrateur' || ! $isActive);

        if ($removesActiveAdministrator && User::where('role', 'administrateur')->where('is_active', true)->count() <= 1) {
            throw ValidationException::withMessages([
                'role' => 'Le système doit conserver au moins un administrateur actif.',
            ]);
        }
    }

    private function authorizeManagedUser(Request $request, User $utilisateur): void
    {
        if ($request->user()->isPlatformAdministrator()) {
            abort_unless(
                $utilisateur->isPlatformAdministrator(),
                403,
                'Cet utilisateur appartient à une organisation et ne peut pas être géré depuis l’espace système.'
            );

            return;
        }

        abort_unless(
            ! $utilisateur->isPlatformAdministrator()
                && (int) $utilisateur->organization_id === (int) $request->user()->organization_id,
            403,
            'Vous n’êtes pas autorisé à gérer cet utilisateur.'
        );
    }
}
