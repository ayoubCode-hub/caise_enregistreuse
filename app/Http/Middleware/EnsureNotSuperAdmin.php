<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class EnsureNotSuperAdmin
{
    public function handle(Request $request, Closure $next): Response
    {
        $user = $request->user();

        if ($user && $user->isPlatformSupervisor()) {
            abort(403, __('Les comptes de supervision n’ont pas accès à l’espace commercial.'));
        }

        return $next($request);
    }
}
