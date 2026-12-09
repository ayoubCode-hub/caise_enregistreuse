<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Illuminate\Support\Facades\Config;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Throwable;

class ExpireLoyaltyPoints extends Command
{
    protected $signature = 'loyalty:expire-points {--days= : Nombre de jours d’inactivité avant expiration (défaut : config loyalty.points_expiry_days)}';

    protected $description = 'Annuler les points de fidélité des clients sans achat depuis N jours, pour chaque organisation';

    public function handle(): int
    {
        $days = (int) ($this->option('days') ?: config('loyalty.points_expiry_days', 365));

        if ($days <= 0) {
            $this->info('Expiration des points désactivée (loyalty.points_expiry_days <= 0).');

            return self::SUCCESS;
        }

        $centralConnection = config('database.central');
        $databases = \App\Models\OrganizationDatabase::on($centralConnection)->where('is_active', true)->get();
        $totalExpires = 0;

        foreach ($databases as $database) {
            $connectionName = 'loyalty_expire_'.$database->organization_id;

            try {
                Config::set("database.connections.{$connectionName}", $database->getConnectionConfig());
                DB::purge($connectionName);

                $expires = DB::connection($connectionName)->transaction(function () use ($connectionName, $days) {
                    $clients = DB::connection($connectionName)
                        ->table('clients')
                        ->where('is_active', true)
                        ->where('points_fidelite', '>', 0)
                        ->get(['id', 'points_fidelite']);

                    $count = 0;
                    foreach ($clients as $client) {
                        $dernierAchat = DB::connection($connectionName)
                            ->table('factures')
                            ->where('client_id', $client->id)
                            ->where('statut', 'payee')
                            ->max('created_at');

                        $reference = $dernierAchat ? \Illuminate\Support\Carbon::parse($dernierAchat) : null;
                        $inactifDepuis = $reference ? $reference->diffInDays(now()) : PHP_INT_MAX;

                        if ($inactifDepuis >= $days) {
                            DB::connection($connectionName)
                                ->table('clients')
                                ->where('id', $client->id)
                                ->update(['points_fidelite' => 0]);
                            $count++;
                        }
                    }

                    return $count;
                });

                if ($expires > 0) {
                    $totalExpires += $expires;
                    $this->info("Organisation #{$database->organization_id} : {$expires} client(s) expiré(s).");
                }
            } catch (Throwable $exception) {
                Log::error('loyalty:expire-points — échec pour une organisation', [
                    'organization_id' => $database->organization_id,
                    'exception' => $exception->getMessage(),
                ]);
                $this->error("Échec organisation #{$database->organization_id} : {$exception->getMessage()}");
            } finally {
                DB::purge($connectionName);
                Config::set("database.connections.{$connectionName}", null);
            }
        }

        $this->info("Terminé : {$totalExpires} client(s) ont vu leurs points expirés ({$days} jours d’inactivité).");

        return self::SUCCESS;
    }
}
