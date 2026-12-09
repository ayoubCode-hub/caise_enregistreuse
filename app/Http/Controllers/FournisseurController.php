<?php

namespace App\Http\Controllers;

use App\Models\Fournisseur;
use App\Models\AuditLog;
use Illuminate\Http\Request;

class FournisseurController extends Controller
{
    public function index(Request $request)
    {
        $validated = $request->validate([
            'q' => ['nullable', 'string', 'max:100'],
            'per_page' => ['nullable', 'in:10,25,50,100'],
        ]);
        $search = trim($validated['q'] ?? '');
        $perPage = (int) ($validated['per_page'] ?? 10);

        $fournisseurs = Fournisseur::withCount('articles')
            ->when($search !== '', function ($query) use ($search) {
                $query->where(function ($query) use ($search) {
                    $query->where('nom', 'like', "%{$search}%")
                        ->orWhere('contact', 'like', "%{$search}%")
                        ->orWhere('telephone', 'like', "%{$search}%")
                        ->orWhere('email', 'like', "%{$search}%");
                });
            })
            ->orderByDesc('created_at')
            ->paginate($perPage)
            ->withQueryString();

        return view('fournisseurs.index', compact('fournisseurs'));
    }

    public function create()
    {
        return view('fournisseurs.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'nom' => 'required|string|max:255',
            'contact' => 'nullable|string|max:255',
            'telephone' => 'nullable|string|max:20',
            'email' => 'nullable|email|max:255',
            'adresse' => 'nullable|string',
            'notes' => 'nullable|string',
        ]);

        $fournisseur = Fournisseur::create($validated);

        AuditLog::log('create', 'fournisseurs', $fournisseur->id, null, $fournisseur->toArray(), 'Création fournisseur');

        return redirect()->route('fournisseurs.index')->with('success', __('Fournisseur créé avec succès'));
    }

    public function show(Fournisseur $fournisseur)
    {
        $fournisseur->load('articles', 'commandes');
        return view('fournisseurs.show', compact('fournisseur'));
    }

    public function edit(Fournisseur $fournisseur)
    {
        return view('fournisseurs.edit', compact('fournisseur'));
    }

    public function update(Request $request, Fournisseur $fournisseur)
    {
        $validated = $request->validate([
            'nom' => 'required|string|max:255',
            'contact' => 'nullable|string|max:255',
            'telephone' => 'nullable|string|max:20',
            'email' => 'nullable|email|max:255',
            'adresse' => 'nullable|string',
            'notes' => 'nullable|string',
            'is_actif' => 'boolean',
        ]);

        $oldValues = $fournisseur->toArray();
        $fournisseur->update($validated);

        AuditLog::log('update', 'fournisseurs', $fournisseur->id, $oldValues, $fournisseur->toArray(), 'Modification fournisseur');

        return redirect()->route('fournisseurs.index')->with('success', __('Fournisseur mis à jour avec succès'));
    }

    public function destroy(Fournisseur $fournisseur)
    {
        if ($fournisseur->articles()->exists() || $fournisseur->commandes()->exists()) {
            return back()->with('error', __('Ce fournisseur possède un historique. Désactivez-le au lieu de le supprimer.'));
        }

        $oldValues = $fournisseur->toArray();
        $fournisseur->delete();

        AuditLog::log('delete', 'fournisseurs', $fournisseur->id, $oldValues, null, 'Suppression fournisseur');

        return redirect()->route('fournisseurs.index')->with('success', __('Fournisseur supprimé avec succès'));
    }

    public function search(Request $request)
    {
        $validated = $request->validate([
            'q' => ['required', 'string', 'min:1', 'max:100'],
        ]);
        $search = trim($validated['q']);
        if ($search === '') {
            return response()->json([]);
        }

        $fournisseurs = Fournisseur::where('is_actif', true)
            ->where(function ($query) use ($search) {
                $query->where('nom', 'like', "%{$search}%")
                    ->orWhere('contact', 'like', "%{$search}%")
                    ->orWhere('telephone', 'like', "%{$search}%")
                    ->orWhere('email', 'like', "%{$search}%");
            })
            ->orderBy('nom')
            ->limit(20)
            ->get();

        return response()->json($fournisseurs);
    }
}
