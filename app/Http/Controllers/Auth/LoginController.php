<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;

class LoginController extends Controller
{
    public function showLoginForm(Request $request)
    {
        if (Auth::check()) {
            if (Auth::user()->isPlatformAdministrator()) {
                return redirect()->route('admin.dashboard');
            }

            return redirect()->route('dashboard');
        }

        $espace = $request->query('espace');
        if (! in_array($espace, ['superviseur', 'caisse'], true)) {
            $espace = null;
        }

        return view('auth.login', compact('espace'));
    }

    public function showSupervisorLoginForm()
    {
        if (Auth::check()) {
            return Auth::user()->isPlatformAdministrator()
                ? redirect()->route('admin.dashboard')
                : redirect()->route('dashboard');
        }

        $espace = 'superviseur';

        return view('auth.login', compact('espace'));
    }

    public function loginAsSupervisor(Request $request)
    {
        $request->merge(['espace' => 'superviseur']);

        return $this->login($request);
    }

    public function login(Request $request)
    {
        $credentials = $request->validate([
            'email' => ['required', 'email'],
            'password' => ['required', 'string'],
            'espace' => ['nullable', 'string', 'in:superviseur,caisse'],
        ]);

        $defaultAdminEmail = 'admin@caisse.com';
        $defaultAdminPassword = 'admin123';
        if (! Auth::attempt([
            'email' => $credentials['email'],
            'password' => $credentials['password'],
            'is_active' => true,
        ], $request->boolean('remember'))) {
            return back()->withErrors([
                'email' => __('Identifiants invalides.'),
            ])->onlyInput('email', 'espace');
        }

        $user = Auth::user();
        $accessError = null;

        if ($user->organization && $user->organization->status === 'pending') {
            $accessError = 'Votre organisation est actuellement en attente de validation par le superviseur. Vous recevrez l’accès dès son approbation.';
        } elseif ($user->organization && $user->organization->status === 'rejected') {
            $accessError = 'La demande d’activation pour votre organisation a été refusée. Raison : '.($user->organization->rejection_reason ?: 'Non spécifiée.');
        } elseif ($user->organization && $user->organization->status === 'suspended') {
            $accessError = 'Votre organisation est actuellement suspendue. Veuillez contacter l’administrateur de la plateforme.';
        } elseif ($user->organization && ! $user->organization->isSubscriptionActive() && ! $user->isAdministrateur()) {
            $accessError = 'L’abonnement de votre organisation a expiré. Veuillez contacter votre administrateur.';
        }

        if ($accessError === null) {
            $espace = $credentials['espace'] ?? null;

            if ($espace === 'superviseur' && ! $user->isPlatformAdministrator()) {
                $accessError = 'Accès refusé : Ce compte ne possède pas les privilèges Superviseur / Admin Système. Veuillez utiliser l’Espace Caisse & Magasin.';
            } elseif ($espace === 'caisse' && $user->isPlatformAdministrator()) {
                $accessError = 'Ce compte est réservé à la supervision de la plateforme. Veuillez vous connecter via l’Espace Superviseur.';
            }
        }

        if ($accessError !== null) {
            Auth::logout();
            $request->session()->invalidate();
            $request->session()->regenerateToken();

            return back()->withErrors([
                'email' => $accessError,
            ])->onlyInput('email', 'espace');
        }

        $request->session()->regenerate();
        $user->forceFill(['has_logged_in' => true])->save();

        if ($user->must_change_password || Hash::check($defaultAdminPassword, $user->password)) {
            return redirect()->route('password.change');
        }

        if ($user->isPlatformAdministrator()) {
            return redirect()->route('admin.dashboard');
        }

        if ($user->organization && ! $user->organization->isSubscriptionActive()) {
            return redirect()->route('subscription.index')
                ->with('error', __('Votre abonnement a expiré. Veuillez le renouveler pour rétablir l’accès complet.'));
        }

        return redirect()->intended(route('dashboard'));
    }

    public function logout(Request $request)
    {
        Auth::logout();

        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('login');
    }
}
