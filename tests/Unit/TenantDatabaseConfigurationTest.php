<?php

namespace Tests\Unit;

use App\Http\Middleware\SetTenantDatabase;
use App\Models\OrganizationDatabase;
use Illuminate\Contracts\Http\Kernel;
use Illuminate\Routing\Middleware\SubstituteBindings;
use InvalidArgumentException;
use Tests\TestCase;

class TenantDatabaseConfigurationTest extends TestCase
{
    public function test_tenant_database_is_selected_before_implicit_route_model_binding(): void
    {
        $priority = app(Kernel::class)->getMiddlewarePriority();

        $this->assertLessThan(
            array_search(SubstituteBindings::class, $priority, true),
            array_search(SetTenantDatabase::class, $priority, true),
        );
    }

    public function test_tenant_connection_uses_central_mysql_credentials_without_stored_tenant_credentials(): void
    {
        config([
            'database.central' => 'central_testing',
            'database.connections.central_testing' => [
                'driver' => 'mysql',
                'host' => '127.0.0.1',
                'port' => '3306',
                'database' => 'caisse_central',
                'username' => 'caisse_app',
                'password' => 'central-secret',
                'charset' => 'utf8mb4',
            ],
        ]);

        $database = new OrganizationDatabase([
            'database_name' => 'caisse_tenant_magasin',
            'database_connection' => 'mysql',
            'database_username' => 'legacy_user',
            'database_password' => 'legacy-secret',
        ]);

        $connection = $database->getConnectionConfig();

        $this->assertSame('caisse_tenant_magasin', $connection['database']);
        $this->assertSame('caisse_app', $connection['username']);
        $this->assertSame('central-secret', $connection['password']);
        $this->assertNotSame('legacy-secret', $connection['password']);
        $this->assertSame('mysql', $connection['driver']);
    }

    public function test_tenant_connection_uses_tenant_credentials_when_configured(): void
    {
        config([
            'database.central' => 'central_testing',
            'database.connections.central_testing' => [
                'driver' => 'mysql',
                'host' => '127.0.0.1',
                'port' => '3306',
                'database' => 'caisse_central',
                'username' => 'caisse_app',
                'password' => 'central-secret',
                'charset' => 'utf8mb4',
            ],
            'database.connections.tenant' => [
                'driver' => 'mysql',
                'host' => '127.0.0.1',
                'port' => '3306',
                'database' => null,
                'username' => 'caisse_tenant',
                'password' => 'tenant-secret',
                'charset' => 'utf8mb4',
            ],
        ]);

        $database = new OrganizationDatabase([
            'database_name' => 'caisse_tenant_magasin',
            'database_connection' => 'mysql',
        ]);

        $connection = $database->getConnectionConfig();

        $this->assertSame('caisse_tenant_magasin', $connection['database']);
        $this->assertSame('caisse_tenant', $connection['username']);
        $this->assertSame('tenant-secret', $connection['password']);
        $this->assertSame('mysql', $connection['driver']);
    }

    public function test_tenant_connection_rejects_an_unsafe_database_identifier(): void
    {
        $database = new OrganizationDatabase([
            'database_name' => 'caisse_tenant` DROP DATABASE caisse_central',
            'database_connection' => 'mysql',
        ]);

        $this->expectException(InvalidArgumentException::class);
        $database->getConnectionConfig();
    }
}
