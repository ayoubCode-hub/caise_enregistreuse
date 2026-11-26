<?php

namespace App\Console\Commands;

use App\Models\Organization;
use Illuminate\Console\Command;

class ListTenants extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'tenant:list';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'List all tenant organizations';

    /**
     * Execute the console command.
     */
    public function handle(): int
    {
        $tenants = Organization::with('database')->get();

        if ($tenants->isEmpty()) {
            $this->warn('Aucun tenant trouvé.');
            return self::SUCCESS;
        }

        $this->info('=== Liste des tenants ===');
        $this->newLine();

        $data = $tenants->map(function ($tenant) {
            return [
                'ID' => $tenant->id,
                'Nom' => $tenant->name,
                'Slug' => $tenant->slug,
                'Email' => $tenant->email,
                'Plan' => $tenant->plan,
                'Statut' => $tenant->status,
                'Utilisateurs' => "{$tenant->current_users}/{$tenant->max_users}",
                'Terminaux' => "{$tenant->current_terminals}/{$tenant->max_terminals}",
                'Base de données' => $tenant->database ? $tenant->database->database_name : 'N/A',
            ];
        })->toArray();

        $this->table(
            ['ID', 'Nom', 'Slug', 'Email', 'Plan', 'Statut', 'Utilisateurs', 'Terminaux', 'Base de données'],
            $data
        );

        $this->newLine();
        $this->info("Total: {$tenants->count()} tenant(s)");

        return self::SUCCESS;
    }
}
