<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Models\CaisseSession;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;

class LoginController extends Controller
{
    public function showLoginForm()
    {
        if (Auth::check()) {
            return redirect()->route('dashboard');
        }

        return view('auth.login');
    }

    public function login(Request $request)
    {
        $credentials = $request->validate([
            'email' => ['required', 'email'],
            'password' => ['required', 'string'],
        ]);

        $defaultAdminEmail = 'admin@caisse.com';
        $defaultAdminPassword = 'admin123';

        if ($credentials['email'] !== $defaultAdminEmail || $credentials['password'] !== $defaultAdminPassword) {
            return back()->withErrors([
                'email' => 'Seul le compte administrateur autorisé peut accéder à la caisse.',
            ])->onlyInput('email');
        }

        $user = User::firstOrCreate(
            ['email' => $defaultAdminEmail],
            [
                'name' => 'Administrateur',
                'password' => Hash::make($defaultAdminPassword),
                'role' => 'administrateur',
                'is_active' => true,
            ]
        );

        if (! $user->is_active || ! $user->isAdministrateur()) {
            return back()->withErrors([
                'email' => 'Compte administrateur requis pour accéder à la caisse.',
            ])->onlyInput('email');
        }

        if (Auth::attempt([
            'email' => $user->email,
            'password' => $credentials['password'],
            'is_active' => true,
        ], $request->boolean('remember'))) {
            $request->session()->regenerate();

            $currentSession = CaisseSession::where('user_id', $user->id)
                ->where('statut', 'ouverte')
                ->latest()
                ->first();

            if (! $currentSession) {
                CaisseSession::create([
                    'user_id' => $user->id,
                    'fond_initial' => 0,
                    'fond_final' => 0,
                    'total_ventes' => 0,
                    'total_especes' => 0,
                    'total_carte' => 0,
                    'total_cheque' => 0,
                    'ecart' => 0,
                    'statut' => 'ouverte',
                    'ouverture_at' => now(),
                    'notes' => 'Session ouverte automatiquement après connexion',
                ]);
            }

            return redirect()->intended(route('dashboard'));
        }

        return back()->withErrors([
            'email' => 'Identifiants invalides.',
        ])->onlyInput('email');
    }

    public function logout(Request $request)
    {
        Auth::logout();

        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('login');
    }
}
