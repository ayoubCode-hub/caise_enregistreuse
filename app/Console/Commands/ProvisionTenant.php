<?php

namespace App\Console\Commands;

use App\Models\Organization;
use App\Models\OrganizationDatabase;
use App\Models\User;
use App\Services\TenantDatabaseManager;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\Log;
use Throwable;

class ProvisionTenant extends Command
{
    protected $signature = 'tenant:provision {organization : ID de l’organisation à provisionner}';

    protected $description = 'Create and migrate a separate database for an existing organization';

    public function handle(TenantDatabaseManager $tenantDatabases): int
    {
        $centralConnection = config('database.central');
        $organization = Organization::on($centralConnection)->find($this->argument('organization'));

        if (! $organization) {
            $this->error('Organisation introuvable.');

            return self::FAILURE;
        }

        if (OrganizationDatabase::on($centralConnection)
            ->where('organization_id', $organization->id)
            ->exists()) {
            $this->error('Cette organisation a déjà une configuration de base de données.');

            return self::FAILURE;
        }

        $database = null;

        try {
            $database = $tenantDatabases->provision($organization);
            $users = User::on($centralConnection)
                ->where('organization_id', $organization->id)
                ->get();

            foreach ($users as $user) {
                $tenantDatabases->copyUser($user, $database);
            }

            $organization->forceFill(['current_users' => $users->count()])->save();
        } catch (Throwable $exception) {
            Log::error('Échec du provisionnement d’une base pour une organisation existante.', [
                'organization_id' => $organization->id,
                'exception' => $exception,
            ]);

            if ($database) {
                try {
                    $tenantDatabases->deleteTenantDatabase($database);
                } catch (Throwable $cleanupException) {
                    Log::error('Échec du nettoyage de la base après le provisionnement d’une organisation existante.', [
                        'organization_id' => $organization->id,
                        'exception' => $cleanupException,
                    ]);
                }
            }

            $this->error('Impossible de provisionner la base. Vérifiez la configuration MySQL et les privilèges du compte.');

            return self::FAILURE;
        }

        $this->info("Base tenant créée : {$database->database_name}");
        $this->info("{$users->count()} compte(s) utilisateur(s) synchronisé(s).");

        return self::SUCCESS;
    }
}
