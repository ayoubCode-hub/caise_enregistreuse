<?php

namespace App\Http\Controllers;

use App\Models\Client;
use App\Models\AuditLog;
use Illuminate\Http\Request;

class ClientController extends Controller
{
    public function index()
    {
        $clients = Client::latest()->paginate(10);
        return view('clients.index', compact('clients'));
    }

    public function create()
    {
        return view('clients.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'nom' => 'required|string|max:255',
            'email' => 'nullable|email|max:255|unique:clients',
            'telephone' => 'nullable|string|max:20',
            'adresse' => 'nullable|string',
            'numero_carte_fidelite' => 'nullable|string|unique:clients',
            'notes' => 'nullable|string',
        ]);

        $validated['date_inscription'] = now();
        $validated['points_fidelite'] = 0;
        $validated['credit'] = 0;

        $client = Client::create($validated);

        AuditLog::log('create', 'clients', $client->id, null, $client->toArray(), 'Création client');

        return redirect()->route('clients.index')->with('success', 'Client créé avec succès');
    }

    public function show(Client $client)
    {
        $client->load('factures');
        return view('clients.show', compact('client'));
    }

    public function edit(Client $client)
    {
        return view('clients.edit', compact('client'));
    }

    public function update(Request $request, Client $client)
    {
        $validated = $request->validate([
            'nom' => 'required|string|max:255',
            'email' => 'nullable|email|max:255|unique:clients,email,' . $client->id,
            'telephone' => 'nullable|string|max:20',
            'adresse' => 'nullable|string',
            'numero_carte_fidelite' => 'nullable|string|unique:clients,numero_carte_fidelite,' . $client->id,
            'notes' => 'nullable|string',
            'is_active' => 'boolean',
        ]);

        $oldValues = $client->toArray();
        $client->update($validated);

        AuditLog::log('update', 'clients', $client->id, $oldValues, $client->toArray(), 'Modification client');

        return redirect()->route('clients.index')->with('success', 'Client mis à jour avec succès');
    }

    public function destroy(Client $client)
    {
        $oldValues = $client->toArray();
        $client->delete();

        AuditLog::log('delete', 'clients', $client->id, $oldValues, null, 'Suppression client');

        return redirect()->route('clients.index')->with('success', 'Client supprimé avec succès');
    }

    public function ajouterPoints(Request $request, Client $client)
    {
        $validated = $request->validate([
            'points' => 'required|integer|min:1',
        ]);

        $client->ajouterPoints($validated['points']);

        AuditLog::log('ajouter_points', 'clients', $client->id, null, ['points' => $validated['points']], 'Ajout points fidélité');

        return back()->with('success', 'Points ajoutés avec succès');
    }

    public function deduirePoints(Request $request, Client $client)
    {
        $validated = $request->validate([
            'points' => 'required|integer|min:1',
        ]);

        if ($client->points_fidelite < $validated['points']) {
            return back()->with('error', 'Points insuffisants');
        }

        $client->deduirePoints($validated['points']);

        AuditLog::log('deduire_points', 'clients', $client->id, null, ['points' => $validated['points']], 'Déduction points fidélité');

        return back()->with('success', 'Points déduits avec succès');
    }

    public function ajouterCredit(Request $request, Client $client)
    {
        $validated = $request->validate([
            'montant' => 'required|numeric|min:0.01',
        ]);

        $client->ajouterCredit($validated['montant']);

        AuditLog::log('ajouter_credit', 'clients', $client->id, null, ['montant' => $validated['montant']], 'Ajout crédit client');

        return back()->with('success', 'Crédit ajouté avec succès');
    }

    public function search(Request $request)
    {
        $query = $request->get('q');
        $clients = Client::where('nom', 'like', "%{$query}%")
            ->orWhere('telephone', 'like', "%{$query}%")
            ->orWhere('numero_carte_fidelite', 'like', "%{$query}%")
            ->get();

        return response()->json($clients);
    }
}
