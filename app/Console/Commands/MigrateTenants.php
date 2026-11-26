<?php

namespace App\Console\Commands;

use App\Models\OrganizationDatabase;
use App\Services\TenantDatabaseManager;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\Log;
use Throwable;

class MigrateTenants extends Command
{
    protected $signature = 'tenant:migrate {organization? : ID de l’organisation (facultatif, toutes par défaut)}';

    protected $description = 'Run tenant-only migrations for one or all organization databases';

    public function handle(TenantDatabaseManager $tenantDatabases): int
    {
        $databases = OrganizationDatabase::on(config('database.central'))
            ->when($this->argument('organization'), fn ($query, $id) => $query->where('organization_id', $id))
            ->get();

        if ($databases->isEmpty()) {
            if ($this->argument('organization')) {
                $this->error('Aucune configuration de base tenant correspondante.');

                return self::FAILURE;
            }

            $this->info('Aucune base tenant configurée pour le moment.');

            return self::SUCCESS;
        }

        $failed = false;

        foreach ($databases as $database) {
            try {
                $tenantDatabases->migrate($database);
                $this->info("Base mise à jour : {$database->database_name}");
            } catch (Throwable $exception) {
                $failed = true;
                Log::error('Échec de la migration d’une base tenant.', [
                    'organization_id' => $database->organization_id,
                    'database_name' => $database->database_name,
                    'exception' => $exception,
                ]);
                $this->error("Échec de la migration : {$database->database_name}");
            }
        }

        return $failed ? self::FAILURE : self::SUCCESS;
    }
}
