<?php

namespace App\Http\Controllers;

use App\Models\AuditLog;
use App\Models\Client;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class ClientController extends Controller
{
    public function index(Request $request)
    {
        $validated = $request->validate([
            'q' => ['nullable', 'string', 'max:100'],
            'per_page' => ['nullable', 'in:10,25,50,100'],
        ]);
        $search = trim($validated['q'] ?? '');
        $perPage = (int) ($validated['per_page'] ?? 10);

        $clients = Client::when($search !== '', function ($query) use ($search) {
            $query->where(function ($query) use ($search) {
                $query->where('nom', 'like', "%{$search}%")
                    ->orWhere('email', 'like', "%{$search}%")
                    ->orWhere('telephone', 'like', "%{$search}%")
                    ->orWhere('numero_carte_fidelite', 'like', "%{$search}%");
            });
        })
            ->orderByDesc('created_at')
            ->paginate($perPage)
            ->withQueryString();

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
            'plafond_credit' => 'nullable|numeric|min:0',
            'notes' => 'nullable|string',
        ]);

        $validated['date_inscription'] = now();
        $validated['points_fidelite'] = 0;
        $validated['credit'] = 0;

        $client = Client::create($validated);

        AuditLog::log('create', 'clients', $client->id, null, $client->toArray(), 'Création client');

        return redirect()->route('clients.index')->with('success', __('Client créé avec succès'));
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
            'email' => 'nullable|email|max:255|unique:clients,email,'.$client->id,
            'telephone' => 'nullable|string|max:20',
            'adresse' => 'nullable|string',
            'numero_carte_fidelite' => 'nullable|string|unique:clients,numero_carte_fidelite,'.$client->id,
            'plafond_credit' => 'nullable|numeric|min:0',
            'notes' => 'nullable|string',
            'is_active' => 'boolean',
        ]);

        $oldValues = $client->toArray();
        $client->update($validated);

        AuditLog::log('update', 'clients', $client->id, $oldValues, $client->toArray(), 'Modification client');

        return redirect()->route('clients.index')->with('success', __('Client mis à jour avec succès'));
    }

    public function destroy(Client $client)
    {
        if ($client->factures()->exists()) {
            return back()->with('error', __('Ce client possède un historique de factures. Désactivez-le au lieu de le supprimer.'));
        }

        $oldValues = $client->toArray();
        $client->delete();

        AuditLog::log('delete', 'clients', $client->id, $oldValues, null, 'Suppression client');

        return redirect()->route('clients.index')->with('success', __('Client supprimé avec succès'));
    }

    public function ajouterPoints(Request $request, Client $client)
    {
        $validated = $request->validate([
            'points' => 'required|integer|min:1',
        ]);

        $pointsTotal = DB::transaction(function () use ($client, $validated) {
            $client = Client::whereKey($client->id)->lockForUpdate()->firstOrFail();
            $client->ajouterPoints($validated['points']);

            AuditLog::log('ajouter_points', 'clients', $client->id, null, ['points' => $validated['points']], 'Ajout points fidélité');

            return (int) $client->fresh()->points_fidelite;
        });

        if ($request->expectsJson()) {
            return response()->json([
                'success' => true,
                'message' => __('Points ajoutés avec succès.'),
                'points_fidelite' => $pointsTotal,
            ]);
        }

        return back()->with('success', __('Points ajoutés avec succès'));
    }

    public function deduirePoints(Request $request, Client $client)
    {
        $validated = $request->validate([
            'points' => 'required|integer|min:1',
        ]);

        $result = DB::transaction(function () use ($client, $validated) {
            $client = Client::whereKey($client->id)->lockForUpdate()->firstOrFail();

            if ($client->points_fidelite < $validated['points']) {
                return null;
            }

            $client->deduirePoints($validated['points']);
            AuditLog::log('deduire_points', 'clients', $client->id, null, ['points' => $validated['points']], 'Déduction points fidélité');

            return (int) $client->fresh()->points_fidelite;
        });

        if ($result === null) {
            if ($request->expectsJson()) {
                return response()->json([
                    'success' => false,
                    'message' => __('Points insuffisants.'),
                ], 422);
            }

            return back()->with('error', __('Points insuffisants'));
        }

        if ($request->expectsJson()) {
            return response()->json([
                'success' => true,
                'message' => __('Points déduits avec succès.'),
                'points_fidelite' => $result,
            ]);
        }

        return back()->with('success', __('Points déduits avec succès'));
    }

    public function ajouterCredit(Request $request, Client $client)
    {
        $validated = $request->validate([
            'montant' => 'required|numeric|min:0.01',
        ]);

        DB::transaction(function () use ($client, $validated) {
            $client = Client::whereKey($client->id)->lockForUpdate()->firstOrFail();
            if ($client->plafond_credit !== null
                && (float) $client->credit + (float) $validated['montant'] > (float) $client->plafond_credit) {
                throw ValidationException::withMessages([
                    'montant' => __('Le crédit de :client dépasserait le plafond autorisé (:plafond DH, crédit actuel :actuel DH).', [
                        'client' => $client->nom,
                        'plafond' => number_format((float) $client->plafond_credit, 2, ',', ' '),
                        'actuel' => number_format((float) $client->credit, 2, ',', ' '),
                    ]),
                ]);
            }
            $ancienCredit = $client->credit;
            $client->ajouterCredit($validated['montant']);
            AuditLog::log(
                'ajouter_credit',
                'clients',
                $client->id,
                ['credit' => $ancienCredit],
                ['credit' => $client->fresh()->credit, 'montant_ajoute' => $validated['montant']],
                'Ajout crédit client'
            );
        });

        return back()->with('success', __('Crédit ajouté avec succès'));
    }

    public function search(Request $request)
    {
        $validated = $request->validate([
            'q' => ['required', 'string', 'min:2', 'max:100'],
        ]);

        $query = $validated['q'];
        if (trim($query) === '') {
            return response()->json([]);
        }

        $clients = Client::query()
            ->where('is_active', true)
            ->where(function ($clientQuery) use ($query) {
                $clientQuery->where('nom', 'like', "%{$query}%")
                    ->orWhere('email', 'like', "%{$query}%")
                    ->orWhere('telephone', 'like', "%{$query}%")
                    ->orWhere('numero_carte_fidelite', 'like', "%{$query}%");
            })
            ->orderBy('nom')
            ->limit(10)
            ->get(['id', 'nom', 'email', 'telephone', 'points_fidelite', 'credit']);

        return response()->json($clients);
    }
}
