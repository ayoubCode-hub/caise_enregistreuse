<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Symfony\Component\HttpFoundation\Response;

class EnsureAccountIsActive
{
    public function handle(Request $request, Closure $next): Response
    {
        $user = $request->user();

        if ($user) {
            $organization = $user->organization;

            if ($organization && $organization->status === 'pending') {
                return $this->denyAccess($request, 'Votre organisation est en attente de validation par le superviseur.');
            }

            if ($organization && $organization->status === 'rejected') {
                return $this->denyAccess($request, 'La demande d’activation de votre organisation a été refusée.');
            }

            if ($organization && $organization->status === 'suspended') {
                return $this->denyAccess($request, 'Votre organisation est actuellement suspendue. Veuillez contacter l’administrateur de la plateforme.');
            }

            if (! $user->is_active) {
                return $this->denyAccess($request, 'Ce compte a été désactivé.');
            }

            if ($organization && ! $organization->isSubscriptionActive()) {
                if ($organization->isInGracePeriod()) {
                    $request->session()->flash('subscription_grace', __('Votre abonnement a expiré. Vous êtes en période de grâce — renouvelez rapidement pour éviter toute interruption.'));
                } else {
                    $allowedWhenExpired = $user->isAdministrateur()
                        && $request->routeIs('subscription.*', 'logout', 'password.change', 'password.change.update', 'locale.update');

                    if (! $allowedWhenExpired) {
                        if ($user->isAdministrateur() && ! $request->expectsJson()) {
                            return redirect()->route('subscription.index')
                                ->with('error', __('Votre abonnement a expiré. Veuillez le renouveler pour continuer.'));
                        }

                        return $this->denyAccess($request, 'L’abonnement de votre organisation a expiré. Veuillez contacter votre administrateur.', 403);
                    }
                }
            }
        }

        return $next($request);
    }

    private function denyAccess(Request $request, string $message, int $jsonStatus = 401): Response
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        if ($request->expectsJson()) {
            return response()->json(['message' => $message], $jsonStatus);
        }

        return redirect()->route('login')->withErrors([
            'email' => $message,
        ]);
    }
}
