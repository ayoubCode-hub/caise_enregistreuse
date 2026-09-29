<?php

namespace App\Http\Controllers;

use App\Models\Article;
use App\Models\AuditLog;
use Illuminate\Http\Request;

class ArticleController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $articles = Article::with('fournisseur')->paginate(10);
        return view('articles.index', compact('articles'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $fournisseurs = \App\Models\Fournisseur::where('is_actif', true)->get();
        return view('articles.create', compact('fournisseurs'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'nom' => 'required|string|max:255',
            'description' => 'nullable|string',
            'categorie' => 'nullable|string|max:255',
            'prix' => 'required|numeric|min:0',
            'prix_achat' => 'nullable|numeric|min:0',
            'taux_tva' => 'required|numeric|min:0|max:100',
            'quantite_stock' => 'required|integer|min:0',
            'stock_minimum' => 'required|integer|min:0',
            'code_barre' => 'nullable|string|max:50|unique:articles,code_barre',
            'fournisseur_id' => 'nullable|exists:fournisseurs,id',
            'is_actif' => 'boolean',
            'image' => 'nullable|image|max:2048',
        ]);

        if ($request->hasFile('image')) {
            $imagePath = $request->file('image')->store('articles', 'public');
            $validated['image'] = $imagePath;
        }

        $article = Article::create($validated);

        AuditLog::log('create', 'articles', $article->id, null, $article->toArray(), 'Création article');

        return redirect()->route('articles.index')
            ->with('success', 'Article créé avec succès.');
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        $article = Article::with('fournisseur', 'ligneFactures')->findOrFail($id);
        return view('articles.show', compact('article'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        $article = Article::with('fournisseur')->findOrFail($id);
        $fournisseurs = \App\Models\Fournisseur::where('is_actif', true)->get();
        return view('articles.edit', compact('article', 'fournisseurs'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        $article = Article::findOrFail($id);

        $validated = $request->validate([
            'nom' => 'required|string|max:255',
            'description' => 'nullable|string',
            'categorie' => 'nullable|string|max:255',
            'prix' => 'required|numeric|min:0',
            'prix_achat' => 'nullable|numeric|min:0',
            'taux_tva' => 'required|numeric|min:0|max:100',
            'quantite_stock' => 'required|integer|min:0',
            'stock_minimum' => 'required|integer|min:0',
            'code_barre' => 'nullable|string|max:50|unique:articles,code_barre,' . $id,
            'fournisseur_id' => 'nullable|exists:fournisseurs,id',
            'is_actif' => 'boolean',
            'image' => 'nullable|image|max:2048',
        ]);

        $oldValues = $article->toArray();

        if ($request->hasFile('image')) {
            $imagePath = $request->file('image')->store('articles', 'public');
            $validated['image'] = $imagePath;
        }

        $article->update($validated);

        AuditLog::log('update', 'articles', $article->id, $oldValues, $article->toArray(), 'Modification article');

        return redirect()->route('articles.index')
            ->with('success', 'Article mis à jour avec succès.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        $article = Article::findOrFail($id);
        $oldValues = $article->toArray();
        $article->delete();

        AuditLog::log('delete', 'articles', $article->id, $oldValues, null, 'Suppression article');

        return redirect()->route('articles.index')
            ->with('success', 'Article supprimé avec succès.');
    }

    /**
     * Adjust stock manually.
     */
    public function ajusterStock(Request $request, string $id)
    {
        $article = Article::findOrFail($id);

        $validated = $request->validate([
            'quantite' => 'required|integer',
            'motif' => 'required|string',
        ]);

        $oldStock = $article->quantite_stock;
        $article->update(['quantite_stock' => $validated['quantite']]);

        AuditLog::log('ajuster_stock', 'articles', $article->id,
            ['ancien_stock' => $oldStock],
            ['nouveau_stock' => $validated['quantite'], 'motif' => $validated['motif']],
            'Ajustement stock manuel'
        );

        return back()->with('success', 'Stock ajusté avec succès.');
    }

    /**
     * Search articles.
     */
    public function search(Request $request)
    {
        $query = $request->get('q');
        $articles = Article::where('is_actif', true)
            ->where(function($q) use ($query) {
                $q->where('code_barre', 'like', "%{$query}%")
                  ->orWhere('nom', 'like', "%{$query}%")
                  ->orWhere('categorie', 'like', "%{$query}%");
            })
            ->get();

        return response()->json($articles);
    }
}
