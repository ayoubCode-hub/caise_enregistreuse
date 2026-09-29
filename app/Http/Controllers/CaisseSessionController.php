<?php

namespace App\Http\Controllers;

use App\Models\CaisseSession;
use App\Models\AuditLog;
use Illuminate\Http\Request;

class CaisseSessionController extends Controller
{
    public function index()
    {
        $sessions = CaisseSession::with('user')->latest()->paginate(10);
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
            'terminal_id' => 'nullable|exists:terminals,id',
            'notes' => 'nullable|string',
        ]);

        $session = CaisseSession::create([
            'user_id' => auth()->id() ?? \App\Models\User::query()->value('id'),
            'terminal_id' => $validated['terminal_id'] ?? null,
            'fond_initial' => $validated['fond_initial'],
            'statut' => 'ouverte',
            'ouverture_at' => now(),
            'notes' => $validated['notes'] ?? null,
        ]);

        AuditLog::log('create', 'caisse_sessions', $session->id, null, $session->toArray(), 'Ouverture caisse');

        return redirect()->route('caisse-sessions.show', $session)->with('success', 'Caisse ouverte avec succès');
    }

    public function show(CaisseSession $session)
    {
        $session->load('user', 'factures');
        return view('caisse_sessions.show', compact('session'));
    }

    public function fermer(Request $request, CaisseSession $session)
    {
        $validated = $request->validate([
            'fond_final' => 'required|numeric|min:0',
            'notes' => 'nullable|string',
        ]);

        // Calculate totals before closing
        $session->calculerTotals();

        // Close the session
        $session->fermer($validated['fond_final']);

        if (!empty($validated['notes'])) {
            $session->update(['notes' => $validated['notes']]);
        }

        AuditLog::log('update', 'caisse_sessions', $session->id, null, $session->toArray(), 'Fermeture caisse');

        return redirect()->route('caisse-sessions.show', $session)->with('success', 'Caisse fermée avec succès');
    }

    public function rapport(CaisseSession $session)
    {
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
        $validated = $request->validate([
            'type_mouvement' => 'required|in:entree,sortie',
            'montant' => 'required|numeric|min:0.01',
            'motif' => 'required|string|max:255',
        ]);

        if ($session->statut !== 'ouverte') {
            return response()->json(['error' => 'La session de caisse est fermée.'], 403);
        }

        $session->mouvements()->create([
            'user_id' => auth()->id() ?? \App\Models\User::query()->value('id'),
            'type_mouvement' => $validated['type_mouvement'],
            'montant' => $validated['montant'],
            'motif' => $validated['motif'],
        ]);

        return response()->json(['success' => true, 'message' => 'Mouvement enregistré avec succès.']);
    }
}
