<?php

namespace Tests\Feature;

use App\Models\User;
use Database\Seeders\UserRoleAccountsSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use RuntimeException;
use Tests\TestCase;

class UserRoleAccountsSeederTest extends TestCase
{
    use RefreshDatabase;

    public function test_demo_accounts_use_distinct_configured_passwords_and_require_a_change(): void
    {
        $passwords = [
            'DEMO_CASHIER_PASSWORD' => 'cashier-demo-secret-2026',
            'DEMO_MANAGER_PASSWORD' => 'manager-demo-secret-2026',
            'DEMO_ORG_ADMIN_PASSWORD' => 'orgadmin-demo-secret-2026',
            'DEMO_ADMIN_PASSWORD' => 'platformadmin-demo-secret-2026',
        ];
        $previousPasswords = [];

        foreach ($passwords as $name => $password) {
            $previousPasswords[$name] = getenv($name);
            putenv("{$name}={$password}");
        }

        try {
            $this->seed(UserRoleAccountsSeeder::class);
        } finally {
            foreach ($previousPasswords as $name => $previousPassword) {
                $previousPassword === false
                    ? putenv($name)
                    : putenv("{$name}={$previousPassword}");
            }
        }

        foreach ([
            'caissier@caisse.com' => 'cashier-demo-secret-2026',
            'gerant@caisse.com' => 'manager-demo-secret-2026',
            'administrateur@caisse.com' => 'orgadmin-demo-secret-2026',
            'admin@caisse.com' => 'platformadmin-demo-secret-2026',
        ] as $email => $password) {
            $user = User::where('email', $email)->firstOrFail();

            $this->assertTrue(Hash::check($password, $user->password));
            $this->assertTrue($user->must_change_password);
            $this->assertFalse(Hash::check('admin123', $user->password));
        }
    }

    public function test_demo_seeder_rejects_short_passwords_before_creating_the_organization(): void
    {
        $previousPassword = getenv('DEMO_CASHIER_PASSWORD');
        putenv('DEMO_CASHIER_PASSWORD=short');

        try {
            $this->seed(UserRoleAccountsSeeder::class);
            $this->fail('The demo account seeder should reject a short password.');
        } catch (RuntimeException $exception) {
            $this->assertSame(
                'DEMO_CASHIER_PASSWORD must be set to a password of at least 16 characters.',
                $exception->getMessage()
            );
        } finally {
            $previousPassword === false
                ? putenv('DEMO_CASHIER_PASSWORD')
                : putenv("DEMO_CASHIER_PASSWORD={$previousPassword}");
        }

        $this->assertDatabaseCount('organizations', 0);
    }

    public function test_demo_seeder_is_blocked_outside_local_and_testing_environments(): void
    {
        $previousEnvironment = $this->app->environment();
        $this->app['env'] = 'production';

        try {
            app(UserRoleAccountsSeeder::class)->run();
            $this->fail('The demo account seeder should be blocked in production.');
        } catch (RuntimeException $exception) {
            $this->assertSame(
                'Demo role accounts can only be seeded in local or testing environments.',
                $exception->getMessage()
            );
        } finally {
            $this->app['env'] = $previousEnvironment;
        }

        $this->assertDatabaseCount('organizations', 0);
    }
}
