<?php

namespace App\Console\Commands;

use App\Mail\StockFaibleMail;
use App\Models\OrganizationDatabase;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\Config;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Mail;
use Throwable;

class SendStockAlerts extends Command
{
    protected $signature = 'stock:alert {--dry-run : Afficher les alertes sans envoyer les emails}';

    protected $description = 'Envoyer un email aux gérants/administrateurs des organisations ayant des articles en stock faible';

    public function handle(): int
    {
        $centralConnection = config('database.central');
        $databases = OrganizationDatabase::on($centralConnection)->where('is_active', true)->get();
        $dryRun = (bool) $this->option('dry-run');
        $totalAlertes = 0;

        foreach ($databases as $database) {
            $connectionName = 'stock_alert_'.$database->organization_id;

            try {
                Config::set("database.connections.{$connectionName}", $database->getConnectionConfig());
                DB::purge($connectionName);

                $articles = DB::connection($connectionName)
                    ->table('articles')
                    ->where('is_actif', true)
                    ->where(function ($query) {
                        $query->whereColumn('quantite_stock', '<=', 'stock_minimum')
                            ->orWhere('quantite_stock', '<=', 5);
                    })
                    ->orderBy('quantite_stock')
                    ->get(['nom', 'quantite_stock', 'stock_minimum'])
                    ->map(fn ($a) => [
                        'nom' => $a->nom,
                        'quantite_stock' => (int) $a->quantite_stock,
                        'stock_minimum' => (int) $a->stock_minimum,
                    ])
                    ->all();

                if (empty($articles)) {
                    continue;
                }

                $totalAlertes += count($articles);
                $organizationName = $database->organization?->name ?? ('Organisation #'.$database->organization_id);

                if ($dryRun) {
                    $this->info("{$organizationName} : ".count($articles).' article(s) en stock faible.');
                    continue;
                }

                $destinataires = DB::connection($connectionName)
                    ->table('users')
                    ->whereIn('role', ['administrateur', 'gerant'])
                    ->where('is_active', true)
                    ->pluck('email')
                    ->unique()
                    ->all();

                if (empty($destinataires)) {
                    Log::warning('stock:alert — aucun destinataire actif pour l’organisation', [
                        'organization_id' => $database->organization_id,
                    ]);
                    continue;
                }

                Mail::to($destinataires)->send(new StockFaibleMail($organizationName, $articles));
                $this->info("{$organizationName} : alerte envoyée à ".count($destinataires).' destinataire(s).');
            } catch (Throwable $exception) {
                Log::error('stock:alert — échec pour une organisation', [
                    'organization_id' => $database->organization_id,
                    'exception' => $exception->getMessage(),
                ]);
                $this->error("Échec organisation #{$database->organization_id} : {$exception->getMessage()}");
            } finally {
                DB::purge($connectionName);
                Config::set("database.connections.{$connectionName}", null);
            }
        }

        $this->info("Terminé : {$totalAlertes} article(s) en stock faible traité(s).");

        return self::SUCCESS;
    }
}
