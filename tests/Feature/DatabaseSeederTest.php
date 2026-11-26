<?php

namespace Tests\Feature;

use App\Models\User;
use Database\Seeders\DatabaseSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use RuntimeException;
use Tests\TestCase;

class DatabaseSeederTest extends TestCase
{
    use RefreshDatabase;

    public function test_seeded_admin_uses_a_configured_unique_password_and_requires_a_change(): void
    {
        $previousPassword = getenv('INITIAL_ADMIN_PASSWORD');
        putenv('INITIAL_ADMIN_PASSWORD=temporary-test-admin-password-2026');

        try {
            $this->seed(DatabaseSeeder::class);
        } finally {
            $previousPassword === false
                ? putenv('INITIAL_ADMIN_PASSWORD')
                : putenv("INITIAL_ADMIN_PASSWORD={$previousPassword}");
        }

        $admin = User::where('email', 'admin@caisse.com')->firstOrFail();
        $this->assertTrue(Hash::check('temporary-test-admin-password-2026', $admin->password));
        $this->assertTrue($admin->must_change_password);
        $this->assertFalse(Hash::check('admin123', $admin->password));
    }

    public function test_seeding_fails_without_a_configured_initial_admin_password(): void
    {
        $previousGetEnv = getenv('INITIAL_ADMIN_PASSWORD');
        $previousServer = $_SERVER['INITIAL_ADMIN_PASSWORD'] ?? null;
        $previousEnv = $_ENV['INITIAL_ADMIN_PASSWORD'] ?? null;

        putenv('INITIAL_ADMIN_PASSWORD');
        unset($_SERVER['INITIAL_ADMIN_PASSWORD'], $_ENV['INITIAL_ADMIN_PASSWORD']);

        try {
            $this->expectException(RuntimeException::class);
            $this->expectExceptionMessage('INITIAL_ADMIN_PASSWORD must be set');
            $this->seed(DatabaseSeeder::class);
        } finally {
            if ($previousGetEnv !== false) {
                putenv("INITIAL_ADMIN_PASSWORD={$previousGetEnv}");
            }
            if ($previousServer !== null) {
                $_SERVER['INITIAL_ADMIN_PASSWORD'] = $previousServer;
            }
            if ($previousEnv !== null) {
                $_ENV['INITIAL_ADMIN_PASSWORD'] = $previousEnv;
            }
        }
    }
}
