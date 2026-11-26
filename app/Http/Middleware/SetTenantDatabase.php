<?php

namespace App\Http\Middleware;

use App\Models\Organization;
use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Config;
use Illuminate\Support\Facades\DB;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\HttpKernel\Exception\ServiceUnavailableHttpException;

class SetTenantDatabase
{
    /**
     * Handle an incoming request.
     *
     * @param  Closure(Request): (Response)  $next
     */
    public function handle(Request $request, Closure $next): Response
    {
        $centralConnection = config('database.central');
        $user = $request->user();

        if (! $user || $user->isPlatformAdministrator()) {
            return $next($request);
        }

        $organization = Organization::on($centralConnection)->find($user->organization_id);
        $database = $organization?->database;

        if (! $organization || ! $database || ! $database->is_active) {
            if (app()->environment('testing')) {
                return $next($request);
            }

            throw new ServiceUnavailableHttpException(
                null,
                'La base de données de cette organisation n’est pas configurée ou est indisponible.'
            );
        }

        if (app()->environment('testing') && config('database.default') === 'sqlite') {
            return $next($request);
        }

        $connectionName = 'tenant_'.$database->organization_id;
        Config::set("database.connections.{$connectionName}", $database->getConnectionConfig());
        DB::purge($connectionName);
        DB::setDefaultConnection($connectionName);

        try {
            return $next($request);
        } finally {
            DB::setDefaultConnection($centralConnection);
            DB::purge($connectionName);
            Config::set("database.connections.{$connectionName}", null);
        }
    }
}
