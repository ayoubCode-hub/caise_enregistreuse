<?php

namespace App\Console\Commands;

use App\Models\Organization;
use App\Models\User;
use App\Services\TenantDatabaseManager;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Str;
use Throwable;

class CreateTenant extends Command
{
    protected $signature = 'tenant:create';

    protected $description = 'Create a new tenant organization with its database';

    public function handle(): int
    {
        $this->info('=== Création d\'un nouveau tenant ===');

        $name = $this->ask('Nom de l\'organisation');
        $email = $this->ask('Email de l\'organisation');
        $slug = $this->ask('Slug (identifiant unique)', Str::slug($name));
        $phone = $this->ask('Téléphone (optionnel)');
        $plan = $this->choice('Plan d\'abonnement', ['trial', 'starter', 'pro', 'enterprise'], 'trial');
        $adminName = $this->ask('Nom de l\'administrateur', 'Admin');
        $adminEmail = $this->ask('Email de l\'administrateur');
        $adminPassword = $this->secret('Mot de passe de l\'administrateur (min 16 caractères)');

        if (! preg_match('/\A[a-zA-Z0-9-]{1,50}\z/', (string) $slug)
            || Organization::where('slug', $slug)->exists()) {
            $this->error('Le slug est invalide ou déjà utilisé.');

            return self::FAILURE;
        }

        if (! filter_var($email, FILTER_VALIDATE_EMAIL)
            || ! filter_var($adminEmail, FILTER_VALIDATE_EMAIL)
            || User::where('email', $adminEmail)->exists()
            || strlen((string) $adminPassword) < 16) {
            $this->error('Vérifiez les adresses e-mail, l’unicité du compte et la longueur du mot de passe (16 caractères minimum).');

            return self::FAILURE;
        }

        $organization = Organization::create([
            'name' => $name,
            'slug' => $slug,
            'email' => $email,
            'phone' => $phone,
            'plan' => $plan,
            'trial_ends_at' => $plan === 'trial' ? now()->addDays(14) : null,
            'status' => 'active',
        ]);
        $organization->updatePlanLimits();

        try {
            $tenantDatabases = app(TenantDatabaseManager::class);
            $database = $tenantDatabases->provision($organization);
            $admin = User::on(config('database.central'))->create([
                'name' => $adminName,
                'email' => $adminEmail,
                'password' => Hash::make($adminPassword),
                'role' => 'administrateur',
                'organization_id' => $organization->id,
                'is_active' => true,
                'must_change_password' => true,
            ]);
            $tenantDatabases->copyUser($admin, $database);
        } catch (Throwable $exception) {
            Log::error('Échec de la création d’un tenant via Artisan.', [
                'organization_id' => $organization->id,
                'exception' => $exception,
            ]);

            if (isset($database)) {
                try {
                    $tenantDatabases->deleteTenantDatabase($database);
                } catch (Throwable $cleanupException) {
                    Log::error('Échec du nettoyage de la base après la création du tenant via Artisan.', [
                        'organization_id' => $organization->id,
                        'exception' => $cleanupException,
                    ]);
                }
            }

            if (isset($admin)) {
                $admin->delete();
            }

            $organization->delete();
            $this->error('Impossible de créer le tenant. Vérifiez la configuration MySQL et les privilèges du compte.');

            return self::FAILURE;
        }

        $organization->current_users = 1;
        $organization->save();

        $this->newLine();
        $this->info('=== Tenant créé avec succès ===');
        $this->table(
            ['Propriété', 'Valeur'],
            [
                ['ID', $organization->id],
                ['Nom', $organization->name],
                ['Slug', $organization->slug],
                ['Email', $organization->email],
                ['Plan', $organization->plan],
                ['Base de données', $database->database_name],
                ['Admin Email', $adminEmail],
                ['URL d\'accès', "http://{$slug}.votre-domaine.com"],
            ]
        );

        return self::SUCCESS;
    }
}
