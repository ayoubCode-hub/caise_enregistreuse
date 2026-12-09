<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Mail\OrganizationRegistrationReceivedMail;
use App\Models\Organization;
use App\Models\User;
use App\Services\TenantDatabaseManager;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Str;
use Throwable;

class RegisterController extends Controller
{
    public function showRegistrationForm()
    {
        if (Auth::check()) {
            if (Auth::user()->isPlatformAdministrator()) {
                return redirect()->route('admin.dashboard');
            }

            return redirect()->route('dashboard');
        }

        return view('auth.register');
    }

    public function register(Request $request, TenantDatabaseManager $tenantDatabases)
    {
        if (Auth::check()) {
            return Auth::user()->isPlatformAdministrator()
                ? redirect()->route('admin.dashboard')
                : redirect()->route('dashboard');
        }

        $validated = $request->validate([
            // Organisation
            'organization_name' => ['required', 'string', 'max:255'],
            'organization_email' => ['required', 'email', 'max:255', 'unique:organizations,email'],
            'phone' => ['nullable', 'string', 'max:30'],
            'city' => ['nullable', 'string', 'max:100'],
            'address' => ['nullable', 'string', 'max:255'],

            // Administrateur
            'admin_name' => ['required', 'string', 'max:255'],
            'admin_email' => ['required', 'email', 'max:255', 'unique:users,email'],
            'password' => ['required', 'string', 'min:8', 'confirmed'],
        ], [
            'organization_name.required' => 'Le nom de votre organisation / commerce est obligatoire.',
            'organization_email.required' => 'L\'adresse email de l\'organisation est obligatoire.',
            'organization_email.unique' => 'Cette adresse email d\'organisation est déjà enregistrée.',
            'admin_name.required' => 'Le nom de l\'administrateur est obligatoire.',
            'admin_email.required' => 'L\'adresse email de l\'administrateur est obligatoire.',
            'admin_email.unique' => 'Cette adresse email d\'utilisateur est déjà utilisée.',
            'password.required' => 'Le mot de passe est obligatoire.',
            'password.min' => 'Le mot de passe doit comporter au moins 8 caractères.',
            'password.confirmed' => 'La confirmation du mot de passe ne correspond pas.',
        ]);

        $baseSlug = trim(substr(Str::slug($validated['organization_name']) ?: 'boutique', 0, 50), '-_');
        $baseSlug = $baseSlug !== '' ? $baseSlug : 'boutique';
        $slug = $baseSlug;
        $counter = 1;
        while (Organization::where('slug', $slug)->exists()) {
            $suffix = '-'.$counter;
            $slug = substr($baseSlug, 0, 50 - strlen($suffix)).$suffix;
            $counter++;
        }

        $organization = Organization::create([
            'name' => $validated['organization_name'],
            'slug' => $slug,
            'email' => $validated['organization_email'],
            'phone' => $validated['phone'] ?? null,
            'city' => $validated['city'] ?? null,
            'address' => $validated['address'] ?? null,
            'country' => 'Maroc',
            'plan' => 'trial',
            'trial_ends_at' => now()->addDays(14),
            'status' => 'pending',
            'is_super_admin' => false,
            'current_users' => 1,
            'current_terminals' => 0,
        ]);
        $organization->updatePlanLimits();

        try {
            $database = $tenantDatabases->provision($organization);
            $user = User::on(config('database.central'))->create([
                'name' => $validated['admin_name'],
                'email' => $validated['admin_email'],
                'password' => Hash::make($validated['password']),
                'role' => 'administrateur',
                'organization_id' => $organization->id,
                'is_active' => false,
                'must_change_password' => false,
            ]);
            $tenantDatabases->copyUser($user, $database);
        } catch (Throwable $exception) {
            Log::error('Échec de la création de l’organisation ou de sa base tenant.', [
                'organization_id' => $organization->id,
                'exception' => $exception,
            ]);

            if (isset($database)) {
                try {
                    $tenantDatabases->deleteTenantDatabase($database);
                } catch (Throwable $cleanupException) {
                    Log::error('Échec du nettoyage de la base tenant après une inscription incomplète.', [
                        'organization_id' => $organization->id,
                        'exception' => $cleanupException,
                    ]);
                }
            }

            if (isset($user)) {
                $user->delete();
            }

            $organization->delete();

            return back()->withInput($request->except('password', 'password_confirmation'))
                ->with('error', __('Impossible de créer l’espace et sa base de données. Vérifiez la configuration MySQL et réessayez.'));
        }

        try {
            Mail::to($user->email)->send(new OrganizationRegistrationReceivedMail($organization, $user));
        } catch (Throwable $mailException) {
            Log::warning("Impossible d'envoyer l'email de confirmation d'inscription: {$mailException->getMessage()}");
        }

        return redirect()->route('login')->with('success', __('Votre demande de création d’organisation a été enregistrée avec succès. Un e-mail de confirmation vous a été envoyé. Votre compte sera activé dès validation par l’administrateur superviseur.'));
    }
}
