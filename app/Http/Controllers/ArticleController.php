<?php

namespace App\Http\Controllers;

use App\Models\Article;
use App\Models\AuditLog;
use App\Models\Category;
use App\Models\Fournisseur;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class ArticleController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        $validated = $request->validate([
            'q' => ['nullable', 'string', 'max:100'],
            'per_page' => ['nullable', 'in:10,25,50,100'],
        ]);
        $search = trim($validated['q'] ?? '');
        $perPage = (int) ($validated['per_page'] ?? 10);

        $articles = Article::with('fournisseur')
            ->when($search !== '', function ($query) use ($search) {
                $query->where(function ($query) use ($search) {
                    $query->where('nom', 'like', "%{$search}%")
                        ->orWhere('description', 'like', "%{$search}%")
                        ->orWhere('categorie', 'like', "%{$search}%")
                        ->orWhere('code_barre', 'like', "%{$search}%");
                });
            })
            ->orderBy('nom')
            ->paginate($perPage)
            ->withQueryString();

        return view('articles.index', compact('articles'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $fournisseurs = Fournisseur::where('is_actif', true)->get();
        $categories = Category::orderBy('nom')->get();

        return view('articles.create', compact('fournisseurs', 'categories'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $this->normalizeImageUrl($request);

        $validated = $request->validate([
            'nom' => 'required|string|max:255',
            'description' => 'nullable|string',
            'categorie' => 'nullable|string|exists:categories,nom',
            'prix' => 'required|numeric|min:0',
            'prix_achat' => 'nullable|numeric|min:0',
            'taux_tva' => 'required|numeric|min:0|max:100',
            'quantite_stock' => 'required|integer|min:0',
            'stock_minimum' => 'required|integer|min:0',
            'code_barre' => 'required|string|max:50|unique:articles,code_barre',
            'fournisseur_id' => 'nullable|exists:fournisseurs,id',
            'is_actif' => 'boolean',
            'image' => ['nullable', 'image', 'mimes:jpeg,jpg,png,webp', 'max:5120'],
            'image_url' => ['nullable', 'url:http,https', 'max:2048'],
        ]);

        $this->applyImageInput($request, $validated);

        $article = Article::create($validated);

        AuditLog::log('create', 'articles', $article->id, null, $article->toArray(), 'Création article');

        return redirect()->route('articles.index')
            ->with('success', __('Article créé avec succès.'));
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
        $fournisseurs = Fournisseur::where('is_actif', true)->get();
        $categories = Category::orderBy('nom')->get();
        $selectedCategory = $article->categorie;

        return view('articles.edit', compact('article', 'fournisseurs', 'categories', 'selectedCategory'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        $article = Article::findOrFail($id);

        $this->normalizeImageUrl($request);

        $validated = $request->validate([
            'nom' => 'required|string|max:255',
            'description' => 'nullable|string',
            'categorie' => 'nullable|string|exists:categories,nom',
            'prix' => 'required|numeric|min:0',
            'prix_achat' => 'nullable|numeric|min:0',
            'taux_tva' => 'required|numeric|min:0|max:100',
            'quantite_stock' => 'required|integer|min:0',
            'stock_minimum' => 'required|integer|min:0',
            'code_barre' => 'required|string|max:50|unique:articles,code_barre,'.$id,
            'fournisseur_id' => 'nullable|exists:fournisseurs,id',
            'is_actif' => 'boolean',
            'image' => ['nullable', 'image', 'mimes:jpeg,jpg,png,webp', 'max:5120'],
            'image_url' => ['nullable', 'url:http,https', 'max:2048'],
            'remove_image' => ['nullable', 'boolean'],
        ]);

        $oldValues = $article->toArray();
        $oldImage = $article->image;

        $this->applyImageInput($request, $validated, $article);
        unset($validated['remove_image']);

        $article->update($validated);

        if ($oldImage && $oldImage !== $article->image && ! preg_match('#^https?://#i', $oldImage)) {
            Storage::disk('public')->delete($this->storedImagePath($oldImage));
        }

        AuditLog::log('update', 'articles', $article->id, $oldValues, $article->toArray(), 'Modification article');

        return redirect()->route('articles.index')
            ->with('success', __('Article mis à jour avec succès.'));
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        $article = Article::findOrFail($id);
        if ($article->ligneFactures()->exists() || $article->commandeArticles()->exists()) {
            return back()->with('error', __('Cet article possède un historique de ventes ou de commandes. Désactivez-le au lieu de le supprimer.'));
        }
        $oldValues = $article->toArray();
        $article->delete();

        AuditLog::log('delete', 'articles', $article->id, $oldValues, null, 'Suppression article');

        return redirect()->route('articles.index')
            ->with('success', __('Article supprimé avec succès.'));
    }

    /**
     * Adjust stock manually.
     */
    public function ajusterStock(Request $request, string $id)
    {
        $article = Article::findOrFail($id);

        $validated = $request->validate([
            'quantite' => 'required|integer|min:0',
            'motif' => 'required|string',
        ]);

        $oldStock = DB::transaction(function () use ($article, $validated) {
            $article = Article::whereKey($article->id)->lockForUpdate()->firstOrFail();
            $oldStock = $article->quantite_stock;
            $article->update(['quantite_stock' => $validated['quantite']]);
            return $oldStock;
        });

        AuditLog::log('ajuster_stock', 'articles', $article->id,
            ['ancien_stock' => $oldStock],
            ['nouveau_stock' => $validated['quantite'], 'motif' => $validated['motif']],
            'Ajustement stock manuel'
        );

        return back()->with('success', __('Stock ajusté avec succès.'));
    }

    /**
     * Search articles.
     */
    public function search(Request $request)
    {
        $validated = $request->validate([
            'q' => ['required', 'string', 'min:1', 'max:100'],
        ]);
        $search = trim($validated['q']);
        if ($search === '') {
            return response()->json([]);
        }

        $articles = Article::where('is_actif', true)
            ->where(function ($query) use ($search) {
                $query->where('code_barre', 'like', "%{$search}%")
                    ->orWhere('nom', 'like', "%{$search}%")
                    ->orWhere('categorie', 'like', "%{$search}%");
            })
            ->orderBy('nom')
            ->limit(20)
            ->get();

        return response()->json($articles);
    }

    private function normalizeImageUrl(Request $request): void
    {
        $imageUrl = trim((string) $request->input('image_url'));

        if ($imageUrl !== '' && ! preg_match('#^https?://#i', $imageUrl)) {
            $request->merge(['image_url' => 'https://'.$imageUrl]);
        }
    }

    private function applyImageInput(Request $request, array &$validated, ?Article $article = null): void
    {
        $imageUrl = $validated['image_url'] ?? null;
        $removeImage = (bool) ($validated['remove_image'] ?? false);
        unset($validated['image_url']);

        if (($request->hasFile('image') && filled($imageUrl))
            || ($removeImage && ($request->hasFile('image') || filled($imageUrl)))) {
            throw ValidationException::withMessages([
                'image_url' => 'Choisissez une seule action pour l’image : fichier, URL distante ou suppression.',
            ]);
        }

        if ($removeImage) {
            $validated['image'] = null;
        } elseif ($request->hasFile('image')) {
            $imagePath = $request->file('image')->store('articles', 'public');
            if (! is_string($imagePath)) {
                throw new \RuntimeException(__('Le stockage de l’image de l’article a échoué.'));
            }
            $validated['image'] = $imagePath;
        } elseif (filled($imageUrl)) {
            $validated['image'] = $imageUrl;
        } elseif ($article) {
            unset($validated['image']);
        }
    }

    private function storedImagePath(string $image): string
    {
        $path = ltrim(str_replace('\\', '/', $image), '/');

        return str_starts_with($path, 'storage/')
            ? substr($path, strlen('storage/'))
            : $path;
    }
}
