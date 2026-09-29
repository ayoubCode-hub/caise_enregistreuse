<?php

namespace App\Http\Controllers;

use App\Models\Fournisseur;
use App\Models\AuditLog;
use Illuminate\Http\Request;

class FournisseurController extends Controller
{
    public function index()
    {
        $fournisseurs = Fournisseur::withCount('articles')->latest()->paginate(10);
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

        return redirect()->route('fournisseurs.index')->with('success', 'Fournisseur créé avec succès');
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

        return redirect()->route('fournisseurs.index')->with('success', 'Fournisseur mis à jour avec succès');
    }

    public function destroy(Fournisseur $fournisseur)
    {
        $oldValues = $fournisseur->toArray();
        $fournisseur->delete();

        AuditLog::log('delete', 'fournisseurs', $fournisseur->id, $oldValues, null, 'Suppression fournisseur');

        return redirect()->route('fournisseurs.index')->with('success', 'Fournisseur supprimé avec succès');
    }

    public function search(Request $request)
    {
        $query = $request->get('q');
        $fournisseurs = Fournisseur::where('nom', 'like', "%{$query}%")
            ->orWhere('contact', 'like', "%{$query}%")
            ->orWhere('telephone', 'like', "%{$query}%")
            ->get();

        return response()->json($fournisseurs);
    }
}
