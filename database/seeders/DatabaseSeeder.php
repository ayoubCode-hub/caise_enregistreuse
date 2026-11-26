<?php

namespace Database\Seeders;

use App\Models\User;
use Database\Seeders\ArticleSeeder;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use RuntimeException;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        $adminPassword = getenv('INITIAL_ADMIN_PASSWORD') ?: env('INITIAL_ADMIN_PASSWORD');
        if (! is_string($adminPassword) || strlen($adminPassword) < 16) {
            throw new RuntimeException('INITIAL_ADMIN_PASSWORD must be set to a unique password of at least 16 characters before seeding.');
        }

        User::firstOrCreate(
            ['email' => 'admin@caisse.com'],
            [
                'name' => 'Administrateur',
                'password' => Hash::make($adminPassword),
                'role' => 'administrateur',
                'is_active' => true,
                'must_change_password' => true,
            ]
        );

        $this->call([
            ArticleSeeder::class,
        ]);
    }
}
