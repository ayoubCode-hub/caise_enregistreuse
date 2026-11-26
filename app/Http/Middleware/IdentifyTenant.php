<?php

namespace App\Http\Middleware;

use App\Models\Organization;
use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cache;
use Symfony\Component\HttpFoundation\Response;

class IdentifyTenant
{
    /**
     * Handle an incoming request.
     *
     * @param  Closure(Request): (Response)  $next
     */
    public function handle(Request $request, Closure $next): Response
    {
        // Récupérer le tenant via le sous-domaine ou le slug dans l'URL
        $tenant = $this->identifyTenant($request);

        if ($tenant) {
            // Vérifier si l'abonnement est actif
            if (!$tenant->isSubscriptionActive()) {
                if ($request->expectsJson()) {
                    return response()->json([
                        'error' => 'Subscription expired or inactive',
                        'message' => 'Votre abonnement a expiré. Veuillez le renouveler.'
                    ], 403);
                }

                return redirect()->route('subscription.expired');
            }

            // Stocker le tenant dans la session pour utilisation ultérieure
            session(['tenant_id' => $tenant->id]);
        }

        return $next($request);
    }

    protected function identifyTenant(Request $request): ?Organization
    {
        $host = $request->getHost();
        $slug = null;

        // Vérifier si c'est un sous-domaine (ex: monmagasin.caisse-saas.com)
        $domainParts = explode('.', $host);

        if (count($domainParts) > 2) {
            $slug = $domainParts[0];
        }

        // Sinon, vérifier le premier segment de l'URL (ex: caisse-saas.com/monmagasin)
        if (!$slug && $request->segment(1)) {
            $slug = $request->segment(1);
        }

        if (!$slug) {
            return null;
        }

        // Récupérer l'organisation avec cache
        return Cache::remember("tenant_{$slug}", 3600, function () use ($slug) {
            return Organization::where('slug', $slug)->first();
        });
    }
}
