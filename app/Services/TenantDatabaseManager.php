<?php

namespace App\Services;

use App\Models\Organization;
use App\Models\OrganizationDatabase;
use App\Models\User;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\Config;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Validation\ValidationException;
use RuntimeException;
use Throwable;

class TenantDatabaseManager
{
    public function provision(Organization $organization): OrganizationDatabase
    {
        $centralConnection = config('database.central');
        $baseConfig = config("database.connections.{$centralConnection}");

        if (! is_array($baseConfig) || ($baseConfig['driver'] ?? null) !== 'mysql') {
            throw new RuntimeException(__('La connexion centrale doit utiliser MySQL pour provisionner les bases tenants.'));
        }

        $databaseName = 'caisse_tenant_'.$organization->slug;
        if (! preg_match('/\A[a-zA-Z0-9_-]{1,64}\z/', $databaseName)) {
            throw new RuntimeException(__('Le nom de base de données généré pour ce tenant est invalide.'));
        }

        $databaseExists = DB::connection($centralConnection)
            ->table('information_schema.schemata')
            ->where('schema_name', $databaseName)
            ->exists();

        if ($databaseExists) {
            throw new RuntimeException("La base de données {$databaseName} existe déjà et ne sera pas écrasée.");
        }

        $database = OrganizationDatabase::create([
            'organization_id' => $organization->id,
            'database_name' => $databaseName,
            'database_host' => $baseConfig['host'] ?? '127.0.0.1',
            'database_port' => (string) ($baseConfig['port'] ?? '3306'),
            'database_username' => $baseConfig['username'] ?? '',
            'database_password' => '',
            'database_connection' => 'mysql',
            'is_active' => true,
        ]);

        $connectionName = 'tenant_provision_'.$organization->id;

        try {
            $database->createDatabase();
            $this->migrate($database);
            $this->configureConnection($database, $connectionName);

            DB::connection($connectionName)->table('organizations')->insert([
                'id' => $organization->id,
                'name' => $organization->name,
                'slug' => $organization->slug,
                'email' => $organization->email,
                'phone' => $organization->phone,
                'address' => $organization->address,
                'city' => $organization->city,
                'country' => $organization->country ?: 'Maroc',
                'domain' => $organization->domain,
                'plan' => $organization->plan,
                'trial_ends_at' => $organization->trial_ends_at,
                'subscription_ends_at' => $organization->subscription_ends_at,
                'status' => $organization->status,
                'max_users' => $organization->max_users ?? $organization->getPlanLimits()['max_users'],
                'max_terminals' => $organization->max_terminals ?? $organization->getPlanLimits()['max_terminals'],
                'current_users' => $organization->current_users ?? 0,
                'current_terminals' => $organization->current_terminals ?? 0,
                'is_super_admin' => false,
                'logo_path' => $organization->logo_path,
                'primary_color' => $organization->primary_color ?? '#3b82f6',
                'settings' => $organization->settings ? json_encode($organization->settings) : null,
                'created_at' => $organization->created_at,
                'updated_at' => $organization->updated_at,
            ]);

            return $database;
        } catch (Throwable $exception) {
            try {
                $database->dropDatabase();
            } catch (Throwable $cleanupException) {
                Log::error('Échec du nettoyage de la base tenant après une erreur de provisionnement.', [
                    'organization_id' => $organization->id,
                    'database_name' => $databaseName,
                    'exception' => $cleanupException,
                ]);
            }

            $database->delete();

            throw $exception;
        } finally {
            DB::purge($connectionName);
            Config::set("database.connections.{$connectionName}", null);
        }
    }

    public function createUser(array $attributes, OrganizationDatabase $database): User
    {
        $centralConnection = config('database.central');
        $connectionName = 'tenant_user_'.$database->organization_id;
        $this->configureConnection($database, $connectionName);

        try {
            return DB::connection($centralConnection)->transaction(function () use ($attributes, $connectionName, $database) {
                // Verrouiller l'organisation pour vérifier et garantir le respect du quota
                /** @var \App\Models\Organization $organization */
                $organization = Organization::on($this->centralConnection())
                    ->where('id', $database->organization_id)
                    ->lockForUpdate()
                    ->firstOrFail();

                $activeUsersCount = User::on($this->centralConnection())
                    ->where('organization_id', $organization->id)
                    ->where('is_active', true)
                    ->count();

                if (($attributes['is_active'] ?? true) && $activeUsersCount >= $organization->max_users) {
                    throw ValidationException::withMessages([
                        'role' => "Limite d'utilisateurs atteinte pour votre forfait (" . ucfirst($organization->plan) . " : max {$organization->max_users} utilisateur(s)). Veuillez mettre à niveau votre abonnement pour ajouter d'autres comptes.",
                    ]);
                }

                $user = User::on($this->centralConnection())->create($attributes);

                DB::connection($connectionName)->transaction(function () use ($user, $attributes, $connectionName) {
                    $this->insertTenantUser($user, $attributes, $connectionName);
                });

                if ($user->is_active) {
                    $organization->current_users = $activeUsersCount + 1;
                    $organization->save();
                }

                return $user;
            });
        } finally {
            DB::purge($connectionName);
            Config::set("database.connections.{$connectionName}", null);
        }
    }

    public function copyUser(User $user, OrganizationDatabase $database): void
    {
        $connectionName = 'tenant_user_'.$database->organization_id;
        $this->configureConnection($database, $connectionName);

        try {
            DB::connection($connectionName)->transaction(function () use ($user, $connectionName) {
                $attributes = $user->getAttributes();
                $attributes['updated_at'] = now();

                DB::connection($connectionName)->table('users')->updateOrInsert(
                    ['id' => $user->getKey()],
                    $attributes
                );
            });
        } finally {
            DB::purge($connectionName);
            Config::set("database.connections.{$connectionName}", null);
        }
    }

    public function deleteTenantDatabase(OrganizationDatabase $database): void
    {
        $database->dropDatabase();
        $database->delete();
    }

    public function migrate(OrganizationDatabase $database): void
    {
        $connectionName = 'tenant_migrate_'.$database->organization_id;
        $this->configureConnection($database, $connectionName);

        try {
            $exitCode = Artisan::call('migrate', [
                '--database' => $connectionName,
                '--path' => database_path('migrations/tenant'),
                '--realpath' => true,
                '--force' => true,
            ]);

            if ($exitCode !== 0) {
                throw new RuntimeException(__('Les migrations du tenant ont échoué : ').trim(Artisan::output()));
            }
        } finally {
            DB::purge($connectionName);
            Config::set("database.connections.{$connectionName}", null);
        }
    }

    private function insertTenantUser(User $user, array $attributes, string $connectionName): void
    {
        $attributes['id'] = $user->getKey();
        $attributes['organization_id'] = $user->organization_id;
        $attributes['password'] = $user->getAttributes()['password'];
        $attributes['created_at'] = $user->created_at;
        $attributes['updated_at'] = $user->updated_at;

        DB::connection($connectionName)->table('users')->insert($attributes);
    }

    private function configureConnection(OrganizationDatabase $database, string $connectionName): void
    {
        Config::set("database.connections.{$connectionName}", $database->getConnectionConfig());
        DB::purge($connectionName);
    }

    private function centralConnection(): string
    {
        return config('database.central');
    }
}
