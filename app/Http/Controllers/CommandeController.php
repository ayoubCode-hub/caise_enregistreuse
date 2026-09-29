<?php

namespace App\Http\Controllers;

use App\Models\Commande;
use App\Models\CommandeArticle;
use App\Models\Article;
use App\Models\AuditLog;
use Illuminate\Http\Request;

class CommandeController extends Controller
{
    public function index()
    {
        $commandes = Commande::with('fournisseur', 'user')->latest()->paginate(10);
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
            'montant_total' => 'nullable|numeric|min:0',
            'notes' => 'nullable|string',
            'articles' => 'required|array|min:1',
            'articles.*.article_id' => 'required|exists:articles,id',
            'articles.*.quantite' => 'required|integer|min:1',
        ]);

        try {
            \DB::beginTransaction();

            $numeroCommande = 'CMD-' . date('Ymd-His');

            $montantTotal = 0;
            foreach ($validated['articles'] as $articleData) {
                $article = Article::findOrFail($articleData['article_id']);
                $montantTotal += $article->prix * $articleData['quantite'];
            }

            if (isset($validated['montant_total']) && $validated['montant_total'] > 0) {
                $montantTotal = (float) $validated['montant_total'];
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
                $prixTotal = $article->prix * $quantite;

                $commande->commandeArticles()->create([
                    'article_id' => $article->id,
                    'quantite_commandee' => $quantite,
                    'quantite_recue' => 0,
                    'prix_unitaire' => $article->prix,
                    'prix_total' => $prixTotal,
                ]);
            }

            AuditLog::log('create', 'commandes', $commande->id, null, $commande->toArray(), 'Création commande');

            \DB::commit();

            return redirect()->route('commandes.show', $commande)->with('success', 'Commande créée avec succès');

        } catch (\Exception $e) {
            \DB::rollBack();
            return back()->with('error', 'Erreur lors de la création de la commande: ' . $e->getMessage());
        }
    }

    public function show(Commande $commande)
    {
        $commande->load('fournisseur', 'user', 'commandeArticles.article');
        return view('commandes.show', compact('commande'));
    }

    public function edit(Commande $commande)
    {
        if ($commande->statut !== 'en_attente') {
            return back()->with('error', 'Impossible de modifier une commande qui n\'est pas en attente');
        }

        $commande->load('commandeArticles.article');
        $fournisseurs = \App\Models\Fournisseur::where('is_actif', true)->get();
        $articles = Article::where('is_actif', true)->get();
        return view('commandes.edit', compact('commande', 'fournisseurs', 'articles'));
    }

    public function update(Request $request, Commande $commande)
    {
        if ($commande->statut !== 'en_attente') {
            return back()->with('error', 'Impossible de modifier une commande qui n\'est pas en attente');
        }

        $validated = $request->validate([
            'fournisseur_id' => 'required|exists:fournisseurs,id',
            'date_reception_prevue' => 'nullable|date',
            'notes' => 'nullable|string',
            'articles' => 'required|array|min:1',
            'articles.*.article_id' => 'required|exists:articles,id',
            'articles.*.quantite' => 'required|integer|min:1',
        ]);

        try {
            \DB::beginTransaction();

            $commande->update([
                'fournisseur_id' => $validated['fournisseur_id'],
                'date_reception_prevue' => $validated['date_reception_prevue'] ?? null,
                'notes' => $validated['notes'] ?? null,
            ]);

            $commande->commandeArticles()->delete();

            $montantTotal = 0;
            foreach ($validated['articles'] as $articleData) {
                $article = Article::findOrFail($articleData['article_id']);
                $quantite = (int) $articleData['quantite'];
                $prixTotal = $article->prix * $quantite;
                $montantTotal += $prixTotal;

                $commande->commandeArticles()->create([
                    'article_id' => $article->id,
                    'quantite_commandee' => $quantite,
                    'quantite_recue' => 0,
                    'prix_unitaire' => $article->prix,
                    'prix_total' => $prixTotal,
                ]);
            }

            $commande->update(['montant_total' => $montantTotal]);

            $oldValues = $commande->getOriginal();
            AuditLog::log('update', 'commandes', $commande->id, $oldValues, $commande->fresh()->toArray(), 'Modification commande');

            \DB::commit();
            return redirect()->route('commandes.show', $commande)->with('success', 'Commande mise à jour avec succès');
        } catch (\Exception $e) {
            \DB::rollBack();
            return back()->with('error', 'Erreur lors de la modification de la commande: ' . $e->getMessage());
        }
    }

    public function confirmer(Commande $commande)
    {
        if ($commande->statut !== 'en_attente') {
            return back()->with('error', 'Impossible de confirmer une commande qui n\'est pas en attente');
        }

        $commande->confirmer();

        AuditLog::log('confirmer', 'commandes', $commande->id, null, $commande->toArray(), 'Confirmation commande');

        return back()->with('success', 'Commande confirmée avec succès');
    }

    public function recevoir(Commande $commande)
    {
        if ($commande->statut !== 'confirmee') {
            return back()->with('error', 'Impossible de recevoir une commande qui n\'est pas confirmée');
        }

        try {
            \DB::beginTransaction();

            $commande->recevoir();

            AuditLog::log('recevoir', 'commandes', $commande->id, null, $commande->toArray(), 'Réception commande');

            \DB::commit();

            return back()->with('success', 'Commande reçue avec succès');

        } catch (\Exception $e) {
            \DB::rollBack();
            return back()->with('error', 'Erreur lors de la réception de la commande: ' . $e->getMessage());
        }
    }

    public function annuler(Commande $commande)
    {
        if ($commande->statut === 'recue') {
            return back()->with('error', 'Impossible d\'annuler une commande déjà reçue');
        }

        $commande->annuler();

        AuditLog::log('annuler', 'commandes', $commande->id, null, $commande->toArray(), 'Annulation commande');

        return back()->with('success', 'Commande annulée avec succès');
    }

    public function destroy(Commande $commande)
    {
        if ($commande->statut !== 'en_attente') {
            return back()->with('error', 'Impossible de supprimer une commande qui n\'est pas en attente');
        }

        $oldValues = $commande->toArray();
        $commande->delete();

        AuditLog::log('delete', 'commandes', $commande->id, $oldValues, null, 'Suppression commande');

        return redirect()->route('commandes.index')->with('success', 'Commande supprimée avec succès');
    }
}
