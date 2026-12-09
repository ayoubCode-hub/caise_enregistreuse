<?php

namespace App\Http\Controllers;

use App\Models\Commande;
use App\Models\CommandeArticle;
use App\Models\Article;
use App\Models\AuditLog;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;
use Illuminate\Support\Str;

class CommandeController extends Controller
{
    public function index(Request $request)
    {
        $validated = $request->validate([
            'q' => ['nullable', 'string', 'max:100'],
            'per_page' => ['nullable', 'in:10,25,50,100'],
        ]);
        $search = trim($validated['q'] ?? '');
        $perPage = (int) ($validated['per_page'] ?? 10);

        $commandes = Commande::with('fournisseur', 'user')
            ->when($search !== '', function ($query) use ($search) {
                $query->where(function ($query) use ($search) {
                    $query->where('numero_commande', 'like', "%{$search}%")
                        ->orWhere('statut', 'like', "%{$search}%")
                        ->orWhereHas('fournisseur', function ($fournisseurQuery) use ($search) {
                            $fournisseurQuery->where('nom', 'like', "%{$search}%");
                        });
                });
            })
            ->latest()
            ->paginate($perPage)
            ->withQueryString();

        return view('commandes.index', compact('commandes'));
    }

    public function create()
    {
        $fournisseurs = \App\Models\Fournisseur::where('is_actif', true)->get();
        $articles = Article::where('is_actif', true)->get();
        return view('commandes.create', compact('fournisseurs', 'articles'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'fournisseur_id' => 'required|exists:fournisseurs,id',
            'date_commande' => 'nullable|date',
            'date_reception_prevue' => 'nullable|date',
            'notes' => 'nullable|string',
            'articles' => 'required|array|min:1',
            'articles.*.article_id' => 'required|distinct|exists:articles,id',
            'articles.*.quantite' => 'required|integer|min:1',
            'articles.*.prix_unitaire' => 'nullable|numeric|min:0',
        ]);

        $commande = DB::transaction(function () use ($validated) {
            $numeroCommande = 'CMD-'.now()->format('Ymd-His').'-'.Str::upper(Str::random(6));

            $montantTotal = 0;
            foreach ($validated['articles'] as $articleData) {
                $article = Article::whereKey($articleData['article_id'])->lockForUpdate()->firstOrFail();
                $prixUnitaire = $articleData['prix_unitaire'] ?? $article->prix_achat ?? 0;
                $montantTotal += $prixUnitaire * $articleData['quantite'];
            }

            $commande = Commande::create([
                'numero_commande' => $numeroCommande,
                'fournisseur_id' => $validated['fournisseur_id'],
                'statut' => 'en_attente',
                'date_commande' => $validated['date_commande'] ?? now(),
                'date_reception_prevue' => $validated['date_reception_prevue'] ?? null,
                'montant_total' => $montantTotal,
                'notes' => $validated['notes'] ?? null,
                'user_id' => auth()->id(),
            ]);

            foreach ($validated['articles'] as $articleData) {
                $article = Article::findOrFail($articleData['article_id']);
                $quantite = (int) $articleData['quantite'];
                $prixUnitaire = $articleData['prix_unitaire'] ?? $article->prix_achat ?? 0;
                $prixTotal = $prixUnitaire * $quantite;

                $commande->commandeArticles()->create([
                    'article_id' => $article->id,
                    'quantite_commandee' => $quantite,
                    'quantite_recue' => 0,
                    'prix_unitaire' => $prixUnitaire,
                    'prix_total' => $prixTotal,
                ]);
            }

            AuditLog::log('create', 'commandes', $commande->id, null, $commande->toArray(), 'Création commande');

            return $commande;
        });

        return redirect()->route('commandes.show', $commande)->with('success', __('Commande créée avec succès'));
    }

    public function show(Commande $commande)
    {
        $commande->load('fournisseur', 'user', 'commandeArticles.article');
        return view('commandes.show', compact('commande'));
    }

    public function edit(Commande $commande)
    {
        if ($commande->statut !== 'en_attente') {
            return back()->with('error', __('Impossible de modifier une commande qui n\'est pas en attente'));
        }

        $commande->load('commandeArticles.article');
        $fournisseurs = \App\Models\Fournisseur::where('is_actif', true)->get();
        $articles = Article::where('is_actif', true)->get();
        return view('commandes.edit', compact('commande', 'fournisseurs', 'articles'));
    }

    public function update(Request $request, Commande $commande)
    {
        if ($commande->statut !== 'en_attente') {
            return back()->with('error', __('Impossible de modifier une commande qui n\'est pas en attente'));
        }

        $validated = $request->validate([
            'fournisseur_id' => 'required|exists:fournisseurs,id',
            'date_reception_prevue' => 'nullable|date',
            'notes' => 'nullable|string',
            'articles' => 'required|array|min:1',
            'articles.*.article_id' => 'required|distinct|exists:articles,id',
            'articles.*.quantite' => 'required|integer|min:1',
            'articles.*.prix_unitaire' => 'nullable|numeric|min:0',
        ]);

        DB::transaction(function () use ($validated, $commande) {
            $commande = Commande::whereKey($commande->id)->lockForUpdate()->firstOrFail();
            abort_if($commande->statut !== 'en_attente', 409, __('Cette commande ne peut plus être modifiée.'));

            $commande->update([
                'fournisseur_id' => $validated['fournisseur_id'],
                'date_reception_prevue' => $validated['date_reception_prevue'] ?? null,
                'notes' => $validated['notes'] ?? null,
            ]);

            $commande->commandeArticles()->delete();

            $montantTotal = 0;
            foreach ($validated['articles'] as $articleData) {
                $article = Article::whereKey($articleData['article_id'])->lockForUpdate()->firstOrFail();
                $quantite = (int) $articleData['quantite'];
                $prixUnitaire = $articleData['prix_unitaire'] ?? $article->prix_achat ?? 0;
                $prixTotal = $prixUnitaire * $quantite;
                $montantTotal += $prixTotal;

                $commande->commandeArticles()->create([
                    'article_id' => $article->id,
                    'quantite_commandee' => $quantite,
                    'quantite_recue' => 0,
                    'prix_unitaire' => $prixUnitaire,
                    'prix_total' => $prixTotal,
                ]);
            }

            $commande->update(['montant_total' => $montantTotal]);

            $oldValues = $commande->getOriginal();
            AuditLog::log('update', 'commandes', $commande->id, $oldValues, $commande->fresh()->toArray(), 'Modification commande');
        });

        return redirect()->route('commandes.show', $commande)->with('success', __('Commande mise à jour avec succès'));
    }

    public function confirmer(Commande $commande)
    {
        DB::transaction(function () use ($commande) {
            $commande = Commande::whereKey($commande->id)->lockForUpdate()->firstOrFail();
            abort_if($commande->statut !== 'en_attente', 409, __('Seule une commande en attente peut être confirmée.'));
            $oldValues = $commande->toArray();
            $commande->confirmer();
            AuditLog::log('confirmer', 'commandes', $commande->id, $oldValues, $commande->fresh()->toArray(), 'Confirmation commande');
        });

        return back()->with('success', __('Commande confirmée avec succès'));
    }

    public function recevoir(Request $request, Commande $commande)
    {
        $validated = $request->validate([
            'quantites' => ['nullable', 'array'],
            'quantites.*' => ['nullable', 'integer', 'min:0'],
        ]);

        DB::transaction(function () use ($commande, $validated) {
            $commande = Commande::with('commandeArticles')
                ->whereKey($commande->id)
                ->lockForUpdate()
                ->firstOrFail();
            abort_if($commande->statut !== 'confirmee', 409, __('Seule une commande confirmée peut être reçue.'));

            foreach ($commande->commandeArticles as $ligne) {
                $quantite = $validated['quantites'][$ligne->id] ?? null;
                if ($quantite !== null && $quantite > $ligne->quantite_commandee - $ligne->quantite_recue) {
                    throw ValidationException::withMessages([
                        'quantites.'.$ligne->id => __('La quantité reçue dépasse le reste à recevoir pour « :article ».', ['article' => $ligne->article->nom]),
                    ]);
                }
            }

            $oldValues = $commande->toArray();
            $commande->recevoir($validated['quantites'] ?? []);
            AuditLog::log('recevoir', 'commandes', $commande->id, $oldValues, $commande->fresh()->toArray(), 'Réception commande');
        });

        $message = $commande->fresh()->statut === 'recue'
            ? __('Commande reçue avec succès')
            : __('Réception partielle enregistrée. Le reliquat reste à recevoir.');

        return back()->with('success', $message);
    }

    public function annuler(Commande $commande)
    {
        DB::transaction(function () use ($commande) {
            $commande = Commande::whereKey($commande->id)->lockForUpdate()->firstOrFail();
            abort_if(in_array($commande->statut, ['recue', 'annulee'], true), 409, 'Cette commande ne peut plus être annulée.');
            $oldValues = $commande->toArray();
            $commande->annuler();
            AuditLog::log('annuler', 'commandes', $commande->id, $oldValues, $commande->fresh()->toArray(), 'Annulation commande');
        });

        return back()->with('success', __('Commande annulée avec succès'));
    }

    public function destroy(Commande $commande)
    {
        DB::transaction(function () use ($commande) {
            $commande = Commande::whereKey($commande->id)->lockForUpdate()->firstOrFail();
            abort_if($commande->statut !== 'en_attente', 409, __('Seule une commande en attente peut être supprimée.'));
            $oldValues = $commande->toArray();
            $commande->delete();
            AuditLog::log('delete', 'commandes', $commande->id, $oldValues, null, 'Suppression commande');
        });

        return redirect()->route('commandes.index')->with('success', __('Commande supprimée avec succès'));
    }
}
