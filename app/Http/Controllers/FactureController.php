<?php

namespace App\Http\Controllers;

use App\Models\Article;
use App\Models\Facture;
use App\Models\LigneFacture;
use Illuminate\Http\Request;

class FactureController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $factures = Facture::with('ligneFactures.article')->latest()->paginate(10);
        return view('factures.index', compact('factures'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $articles = Article::where('quantite_stock', '>', 0)->get();
        return view('factures.create', compact('articles'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'client_nom' => 'nullable|string|max:255',
            'client_email' => 'nullable|email|max:255',
            'client_telephone' => 'nullable|string|max:20',
            'notes' => 'nullable|string',
            'articles' => 'required|array',
            'articles.*.id' => 'required|exists:articles,id',
            'articles.*.quantite' => 'required|integer|min:1',
        ]);

        // Générer un numéro de facture unique
        $numeroFacture = 'FAC-' . date('Ymd-His');

        // Calculer le montant total
        $montantTotal = 0;
        foreach ($validated['articles'] as $articleData) {
            $article = Article::findOrFail($articleData['id']);
            $montantTotal += $article->prix * $articleData['quantite'];
        }

        // Créer la facture
        $facture = Facture::create([
            'numero_facture' => $numeroFacture,
            'client_nom' => $validated['client_nom'] ?? null,
            'client_email' => $validated['client_email'] ?? null,
            'client_telephone' => $validated['client_telephone'] ?? null,
            'montant_total' => $montantTotal,
            'montant_paye' => 0,
            'statut' => 'en_attente',
            'notes' => $validated['notes'] ?? null,
        ]);

        // Créer les lignes de facture et mettre à jour le stock
        foreach ($validated['articles'] as $articleData) {
            $article = Article::findOrFail($articleData['id']);
            $prixTotal = $article->prix * $articleData['quantite'];

            LigneFacture::create([
                'facture_id' => $facture->id,
                'article_id' => $article->id,
                'quantite' => $articleData['quantite'],
                'prix_unitaire' => $article->prix,
                'prix_total' => $prixTotal,
            ]);

            // Mettre à jour le stock
            $article->decrement('quantite_stock', $articleData['quantite']);
        }

        return redirect()->route('factures.show', $facture->id)
            ->with('success', 'Facture créée avec succès.');
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        $facture = Facture::with('ligneFactures.article')->findOrFail($id);
        return view('factures.show', compact('facture'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        $facture = Facture::with('ligneFactures.article')->findOrFail($id);
        return view('factures.edit', compact('facture'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        $facture = Facture::findOrFail($id);

        $validated = $request->validate([
            'client_nom' => 'nullable|string|max:255',
            'client_email' => 'nullable|email|max:255',
            'client_telephone' => 'nullable|string|max:20',
            'notes' => 'nullable|string',
            'montant_paye' => 'required|numeric|min:0|max:' . $facture->montant_total,
            'statut' => 'required|in:en_attente,payee,annulee',
        ]);

        $facture->update($validated);

        return redirect()->route('factures.show', $facture->id)
            ->with('success', 'Facture mise à jour avec succès.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        $facture = Facture::with('ligneFactures')->findOrFail($id);

        // Restaurer le stock avant suppression
        foreach ($facture->ligneFactures as $ligne) {
            $ligne->article->increment('quantite_stock', $ligne->quantite);
        }

        $facture->delete();

        return redirect()->route('factures.index')
            ->with('success', 'Facture supprimée avec succès.');
    }

    /**
     * Marquer la facture comme payée
     */
    public function markAsPaid(string $id)
    {
        $facture = Facture::findOrFail($id);
        $facture->update([
            'montant_paye' => $facture->montant_total,
            'statut' => 'payee',
        ]);

        return redirect()->route('factures.show', $facture->id)
            ->with('success', 'Facture marquée comme payée.');
    }
}
