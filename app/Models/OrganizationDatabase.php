<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Support\Facades\DB;

class OrganizationDatabase extends Model
{
    protected $fillable = [
        'organization_id',
        'database_name',
        'database_host',
        'database_port',
        'database_username',
        'database_password',
        'database_connection',
        'is_active',
    ];

    protected $hidden = [
        'database_password',
    ];

    protected function casts(): array
    {
        return [
            'is_active' => 'boolean',
        ];
    }

    public function organization(): BelongsTo
    {
        return $this->belongsTo(Organization::class);
    }

    public function createDatabase(): bool
    {
        if (! preg_match('/\A[a-zA-Z0-9_-]{1,64}\z/', $this->database_name)) {
            throw new \InvalidArgumentException('Le nom de la base de données du tenant est invalide.');
        }

        $connection = DB::connection(config('database.central'));
        $connection->statement("CREATE DATABASE IF NOT EXISTS `{$this->database_name}` CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci");

        return true;
    }

    public function dropDatabase(): bool
    {
        if (! preg_match('/\A[a-zA-Z0-9_-]{1,64}\z/', $this->database_name)) {
            throw new \InvalidArgumentException('Le nom de la base de données du tenant est invalide.');
        }

        $connection = DB::connection(config('database.central'));
        $connection->statement("DROP DATABASE IF EXISTS `{$this->database_name}`");

        return true;
    }

    public function getConnectionConfig(): array
    {
        if ($this->database_connection !== 'mysql'
            || ! preg_match('/\A[a-zA-Z0-9_-]{1,64}\z/', $this->database_name)) {
            throw new \InvalidArgumentException('La configuration de la base de données du tenant est invalide.');
        }

        // Utilise la connexion « tenant » (TENANT_DB_*) si elle est configurée,
        // sinon la connexion centrale (comportement historique).
        // Les identifiants stockés sur l'enregistrement sont ignorés volontairement :
        // ils ne sont pas fiables et ne doivent jamais primer sur la configuration.
        if (config('database.connections.tenant.username')) {
            $baseConnection = config('database.connections.tenant');
        } else {
            $baseConnection = config('database.connections.'.config('database.central'));
        }

        if (! is_array($baseConnection) || ($baseConnection['driver'] ?? null) !== 'mysql') {
            throw new \RuntimeException('La connexion centrale doit utiliser MySQL pour provisionner les bases tenants.');
        }

        return array_replace($baseConnection, [
            'url' => null,
            'database' => $this->database_name,
        ]);
    }
}
