<?php

namespace App\Http\Controllers;

use App\Models\CaisseSession;
use App\Models\AuditLog;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;
use Illuminate\Validation\ValidationException;

class CaisseSessionController extends Controller
{
    public function index(Request $request)
    {
        $validated = $request->validate([
            'q' => ['nullable', 'string', 'max:100'],
            'per_page' => ['nullable', 'in:10,25,50,100'],
        ]);
        $search = trim($validated['q'] ?? '');
        $perPage = (int) ($validated['per_page'] ?? 10);

        $sessions = CaisseSession::with('user')
            ->when(! $request->user()->isGerant() && ! $request->user()->isAdministrateur(), function ($query) use ($request) {
                $query->where('user_id', $request->user()->id);
            })
            ->when($search !== '', function ($query) use ($search) {
                $query->where(function ($query) use ($search) {
                    $query->where('statut', 'like', "%{$search}%")
                        ->orWhere('notes', 'like', "%{$search}%")
                        ->orWhereHas('user', function ($userQuery) use ($search) {
                            $userQuery->where('name', 'like', "%{$search}%");
                        });
                });
            })
            ->latest()
            ->paginate($perPage)
            ->withQueryString();

        return view('caisse_sessions.index', compact('sessions'));
    }

    public function create()
    {
        $terminals = \App\Models\Terminal::where('is_active', true)->get();
        return view('caisse_sessions.create', compact('terminals'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'fond_initial' => 'required|numeric|min:0',
            'terminal_id' => ['nullable', Rule::exists('terminals', 'id')->where('is_active', true)],
            'notes' => 'nullable|string',
        ]);

        $session = DB::transaction(function () use ($request, $validated) {
            User::whereKey($request->user()->id)->lockForUpdate()->firstOrFail();
            $hasOpenSession = CaisseSession::where('user_id', $request->user()->id)
                ->where('statut', 'ouverte')
                ->lockForUpdate()
                ->exists();

            if ($hasOpenSession) {
                throw ValidationException::withMessages([
                    'fond_initial' => 'Vous avez déjà une session de caisse ouverte.',
                ]);
            }

            return CaisseSession::create([
                'user_id' => $request->user()->id,
                'terminal_id' => $validated['terminal_id'] ?? null,
                'fond_initial' => $validated['fond_initial'],
                'statut' => 'ouverte',
                'ouverture_at' => now(),
                'notes' => $validated['notes'] ?? null,
            ]);
        });

        AuditLog::log('create', 'caisse_sessions', $session->id, null, $session->toArray(), 'Ouverture caisse');

        return redirect()->route('caisse-sessions.show', $session)->with('success', __('Caisse ouverte avec succès'));
    }

    public function show(CaisseSession $session)
    {
        $this->authorizeSession(request(), $session);
        $session->load('user', 'factures');
        return view('caisse_sessions.show', compact('session'));
    }

    public function fermer(Request $request, CaisseSession $session)
    {
        $this->authorizeSession($request, $session);

        $validated = $request->validate([
            'fond_final' => 'required|numeric|min:0',
            'motif_ecart' => 'nullable|string|max:500',
            'notes' => 'nullable|string',
        ]);

        DB::transaction(function () use ($session, $validated) {
            $session = CaisseSession::whereKey($session->id)->lockForUpdate()->firstOrFail();
            abort_if($session->statut !== 'ouverte', 409, __('Cette session est déjà fermée.'));

            $session->calculerTotals();

            $ecartEstime = $validated['fond_final'] - $session->montantEspecesAttendu();
            if (abs($ecartEstime) > 0.01 && blank($validated['motif_ecart'] ?? null)) {
                throw ValidationException::withMessages([
                    'motif_ecart' => __('Un motif est obligatoire pour justifier l’écart de caisse.'),
                ]);
            }

            $session->fermer($validated['fond_final'], $validated['motif_ecart'] ?? null);

            if (! empty($validated['notes'])) {
                $session->update(['notes' => $validated['notes']]);
            }

            AuditLog::log('update', 'caisse_sessions', $session->id, null, $session->toArray(), 'Fermeture caisse');
        });

        return redirect()->route('caisse-sessions.show', $session)->with('success', __('Caisse fermée avec succès'));
    }

    public function rapport(CaisseSession $session)
    {
        $this->authorizeSession(request(), $session);
        return redirect()->route('caisse.rapport-z', $session);
    }

    public function getCurrentSession()
    {
        $session = CaisseSession::where('user_id', auth()->id())
            ->where('statut', 'ouverte')
            ->latest()
            ->first();

        return response()->json($session);
    }

    public function ajouterMouvement(Request $request, CaisseSession $session)
    {
        $this->authorizeSession($request, $session);

        $validated = $request->validate([
            'type_mouvement' => 'required|in:entree,sortie',
            'montant' => 'required|numeric|min:0.01',
            'motif' => 'required|string|max:255',
        ]);

        DB::transaction(function () use ($session, $request, $validated) {
            $session = CaisseSession::whereKey($session->id)->lockForUpdate()->firstOrFail();
            abort_if($session->statut !== 'ouverte', 409, __('La session de caisse est fermée.'));

            $mouvement = $session->mouvements()->create([
                'user_id' => $request->user()->id,
                'type_mouvement' => $validated['type_mouvement'],
                'montant' => $validated['montant'],
                'motif' => $validated['motif'],
            ]);
            AuditLog::log('create', 'mouvement_caisses', $mouvement->id, null, $mouvement->toArray(), 'Mouvement de caisse');
        });

        return response()->json(['success' => true, 'message' => __('Mouvement enregistré avec succès.')]);
    }

    private function authorizeSession(Request $request, CaisseSession $session): void
    {
        abort_unless(
            $request->user()->isGerant()
                || $request->user()->isAdministrateur()
                || $session->user_id === $request->user()->id,
            403
        );
    }
}
