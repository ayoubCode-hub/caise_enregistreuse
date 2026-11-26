<?php

namespace Database\Seeders;

use App\Models\Organization;
use App\Models\OrganizationDatabase;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

class TestTenantSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Créer une organisation de test
        $organization = Organization::create([
            'name' => 'Magasin Test',
            'slug' => 'magasin-test',
            'email' => 'contact@magasintest.com',
            'phone' => '+212 600 000 000',
            'address' => '123 Rue Test',
            'city' => 'Casablanca',
            'country' => 'Maroc',
            'plan' => 'trial',
            'trial_ends_at' => now()->addDays(14),
            'status' => 'active',
            'is_super_admin' => false,
        ]);

        $organization->updatePlanLimits();

        // Créer une entrée de base de données (sans créer la DB réelle car on utilise SQLite)
        OrganizationDatabase::create([
            'organization_id' => $organization->id,
            'database_name' => 'caisse_tenant_magasin_test',
            'database_host' => '127.0.0.1',
            'database_port' => '3306',
            'database_username' => 'root',
            'database_password' => '',
            'database_connection' => 'mysql',
            'is_active' => true,
        ]);

        $this->command->info('Organisation de test créée: ' . $organization->name);
        $this->command->info('Slug: ' . $organization->slug);
        $this->command->info('ID: ' . $organization->id);
    }
}
