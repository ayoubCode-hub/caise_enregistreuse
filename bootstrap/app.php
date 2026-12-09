<?php

use App\Http\Middleware\SecurityHeaders;
use App\Http\Middleware\SetLocale;
use App\Http\Middleware\SetTenantDatabase;
use Illuminate\Foundation\Application;
use Illuminate\Foundation\Configuration\Exceptions;
use Illuminate\Foundation\Configuration\Middleware;
use Illuminate\Routing\Middleware\SubstituteBindings;

$app = Application::configure(basePath: dirname(__DIR__))
    ->withRouting(
        web: __DIR__.'/../routes/web.php',
        commands: __DIR__.'/../routes/console.php',
        health: '/up',
    )
    ->withMiddleware(function (Middleware $middleware): void {
        $middleware->web(append: [SetLocale::class, SecurityHeaders::class]);
        $middleware->authenticateSessions();
        $middleware->trustProxies(
            at: env('TRUSTED_PROXIES', '*'),
        );
        $middleware->prependToPriorityList(SubstituteBindings::class, SetTenantDatabase::class);
    })
    ->withExceptions(function (Exceptions $exceptions): void {
        //
    })->create();

if (PHP_OS_FAMILY === 'Windows') {
    $paths = [$app->basePath()];
    foreach ([
        'APP_CONFIG_CACHE',
        'APP_EVENTS_CACHE',
        'APP_PACKAGES_CACHE',
        'APP_ROUTES_CACHE',
        'APP_SERVICES_CACHE',
    ] as $variable) {
        $path = getenv($variable);
        if (is_string($path) && $path !== '') {
            $paths[] = $path;
        }
    }

    foreach ($paths as $path) {
        $drive = substr($path, 0, 2);
        if (preg_match('/^[A-Za-z]:$/', $drive)
            && in_array(substr($path, 2, 1), ['\\', '/'], true)) {
            $app->addAbsoluteCachePathPrefix($drive);
        }
    }
}

return $app;
