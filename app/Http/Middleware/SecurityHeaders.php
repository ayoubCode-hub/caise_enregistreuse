<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

/**
 * Ajoute les en-têtes HTTP de sécurité à chaque réponse.
 *
 * En production, désactivez APP_DEBUG et activez HTTPS pour que l'en-tête
 * Strict-Transport-Security prenne effet.
 */
class SecurityHeaders
{
    public function handle(Request $request, Closure $next): Response
    {
        $response = $next($request);

        // Empêche le clickjacking : la page ne peut être incluse en iframe
        // que depuis la même origine.
        $response->headers->set('X-Frame-Options', 'SAMEORIGIN');

        // Empêche le navigateur de deviner (sniffer) le type MIME du contenu.
        $response->headers->set('X-Content-Type-Options', 'nosniff');

        // Contrôle les informations envoyées dans le Referer lors de la navigation.
        $response->headers->set('Referrer-Policy', 'strict-origin-when-cross-origin');

        // Restreint les fonctionnalités du navigateur accessibles par la page.
        $response->headers->set('Permissions-Policy', 'camera=(), microphone=(), geolocation=()');

        // Force HTTPS uniquement en production (quand APP_DEBUG est désactivé et HTTPS actif).
        if (! app()->isLocal() && $request->isSecure()) {
            $response->headers->set(
                'Strict-Transport-Security',
                'max-age=31536000; includeSubDomains'
            );
        }

        return $response;
    }
}
