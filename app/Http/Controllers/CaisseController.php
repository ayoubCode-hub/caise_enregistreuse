<?php

namespace App\Http\Controllers;

use App\Models\Article;
use App\Models\Facture;
use App\Models\LigneFacture;
use App\Models\Client;
use App\Models\CaisseSession;
use App\Models\AuditLog;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class CaisseController extends Controller
{
    /**
     * Display the cash register interface.
     */
    public function index()
    {
        $articles = Article::where('quantite_stock', '>', 0)->where('is_actif', true)->get();
        $currentSession = CaisseSession::where('user_id', auth()->id())
            ->where('statut', 'ouverte')
            ->latest()
            ->first();

        return view('caisse.index', compact('articles', 'currentSession'));
    }

    /**
     * Search articles by barcode or name.
     */
    public function search(Request $request)
    {
        $query = $request->get('q');
        $articles = Article::where('quantite_stock', '>', 0)
            ->where('is_actif', true)
            ->where(function($q) use ($query) {
                $q->where('code_barre', 'like', "%{$query}%")
                  ->orWhere('nom', 'like', "%{$query}%");
            })
            ->get();

        return response()->json($articles);
    }

    /**
     * Process the sale with multiple payment methods.
     */
    public function processSale(Request $request)
    {
        $validated = $request->validate([
            'client_id' => 'nullable|exists:clients,id',
            'client_nom' => 'nullable|string|max:255',
            'client_email' => 'nullable|email|max:255',
            'client_telephone' => 'required|string|max:20',
            'notes' => 'nullable|string',
            'mode_vente' => 'nullable|in:cash,credit',
            'articles' => 'required|array',
            'articles.*.id' => 'required|exists:articles,id',
            'articles.*.quantite' => 'required|integer|min:1',
            'articles.*.remise' => 'nullable|numeric',
            'articles.*.type_remise' => 'nullable|in:montant,pourcentage',
            'remise_globale' => 'nullable|numeric',
            'type_remise_globale' => 'nullable|in:montant,pourcentage',
            'montant_especes' => 'nullable|numeric|min:0',
            'montant_carte' => 'nullable|numeric|min:0',
            'montant_cheque' => 'nullable|numeric|min:0',
            'est_mise_en_attente' => 'boolean',
        ]);

        try {
            DB::beginTransaction();

            // Get current cash session
            $currentSession = CaisseSession::where('user_id', auth()->id())
                ->where('statut', 'ouverte')
                ->latest()
                ->first();

            if (!$currentSession) {
                return response()->json([
                    'success' => false,
                    'message' => 'Aucune session de caisse ouverte. Veuillez ouvrir la caisse d\'abord.'
                ], 400);
            }

            // Generate unique invoice number
            $numeroFacture = 'FAC-' . date('Ymd-His');

            // Create the invoice
            $facture = Facture::create([
                'numero_facture' => $numeroFacture,
                'user_id' => auth()->id(),
                'client_id' => $validated['client_id'] ?? null,
                'caisse_session_id' => $currentSession->id,
                'client_nom' => $validated['client_nom'] ?? null,
                'client_email' => $validated['client_email'] ?? null,
                'client_telephone' => $validated['client_telephone'] ?? null,
                'montant_total' => 0,
                'montant_paye' => 0,
                'remise' => 0,
                'type_remise' => 'montant',
                'montant_tva' => 0,
                'montant_net' => 0,
                'montant_especes' => 0,
                'montant_carte' => 0,
                'montant_cheque' => 0,
                'monnaie_rendue' => 0,
                'statut' => 'en_attente',
                'est_mise_en_attente' => false,
                'notes' => $validated['notes'] ?? null,
            ]);

            // Create invoice lines and update stock
            foreach ($validated['articles'] as $articleData) {
                $article = Article::findOrFail($articleData['id']);

                if ($article->quantite_stock < $articleData['quantite']) {
                    DB::rollBack();
                    return response()->json([
                        'success' => false,
                        'message' => "Stock insuffisant pour l'article: {$article->nom}"
                    ], 400);
                }

                $prixTotal = $article->prix * $articleData['quantite'];

                $ligneFacture = LigneFacture::create([
                    'facture_id' => $facture->id,
                    'article_id' => $article->id,
                    'quantite' => $articleData['quantite'],
                    'prix_unitaire' => $article->prix,
                    'prix_total' => $prixTotal,
                ]);

                // Apply item discount if provided
                if (isset($articleData['remise']) && $articleData['remise'] > 0) {
                    $ligneFacture->appliquerRemise($articleData['remise'], $articleData['type_remise'] ?? 'montant');
                } else {
                    $ligneFacture->recalculerPrix();
                }

                // Update stock (only if not on hold)
                if (!($validated['est_mise_en_attente'] ?? false)) {
                    $article->decrementerStock($articleData['quantite']);
                }
            }

            // Apply global discount if provided
            if (isset($validated['remise_globale']) && $validated['remise_globale'] > 0) {
                $facture->appliquerRemise($validated['remise_globale'], $validated['type_remise_globale'] ?? 'montant');
            } else {
                $facture->recalculerMontants();
            }

            // Handle hold cart
            if ($validated['est_mise_en_attente'] ?? false) {
                $facture->mettreEnAttente();

                DB::commit();

                return response()->json([
                    'success' => true,
                    'facture_id' => $facture->id,
                    'numero_facture' => $facture->numero_facture,
                    'message' => 'Panier mis en attente avec succès',
                ]);
            }

            // Process payment
            $modeVente = $validated['mode_vente'] ?? 'cash';
            $especes = $validated['montant_especes'] ?? 0;
            $carte = $validated['montant_carte'] ?? 0;
            $cheque = $validated['montant_cheque'] ?? 0;

            if ($modeVente === 'cash') {
                $especes = $facture->montant_net;
                $carte = 0;
                $cheque = 0;
            } else {
                $especes = 0;
                $carte = 0;
                $cheque = 0;
            }

            $totalPaye = $especes + $carte + $cheque;

            if ($modeVente === 'cash' && $totalPaye < $facture->montant_net) {
                DB::rollBack();
                return response()->json([
                    'success' => false,
                    'message' => 'Montant payé insuffisant',
                    'montant_requis' => $facture->montant_net,
                    'montant_paye' => $totalPaye,
                ], 400);
            }

            $monnaieRendue = $facture->traiterPaiement($especes, $carte, $cheque);

            // Add loyalty points if client
            if ($facture->client_id) {
                $client = Client::find($facture->client_id);
                $points = floor($facture->montant_net / 10);
                $client->ajouterPoints($points);
            }

            AuditLog::log('create', 'factures', $facture->id, null, $facture->toArray(), 'Création facture caisse');

            DB::commit();

            return response()->json([
                'success' => true,
                'facture_id' => $facture->id,
                'numero_facture' => $facture->numero_facture,
                'montant_total' => $facture->montant_net,
                'monnaie_rendue' => $monnaieRendue,
            ]);

        } catch (\Exception $e) {
            DB::rollBack();
            return response()->json([
                'success' => false,
                'message' => 'Erreur lors du traitement de la vente: ' . $e->getMessage()
            ], 500);
        }
    }

    /**
     * Get article details by ID.
     */
    public function getArticle($id)
    {
        $article = Article::findOrFail($id);
        return response()->json($article);
    }

    /**
     * Get held carts for current user.
     */
    public function getHeldCarts()
    {
        $heldCarts = Facture::where('user_id', auth()->id())
            ->where('est_mise_en_attente', true)
            ->where('statut', 'en_attente')
            ->with('ligneFactures.article')
            ->latest()
            ->get();

        return response()->json($heldCarts);
    }

    /**
     * Resume a held cart.
     */
    public function resumeCart(Facture $facture)
    {
        if ($facture->user_id !== auth()->id()) {
            return response()->json(['success' => false, 'message' => 'Non autorisé'], 403);
        }

        if (!$facture->est_mise_en_attente) {
            return response()->json(['success' => false, 'message' => 'Ce panier n\'est pas en attente'], 400);
        }

        $facture->reprendreDuAttente();

        return response()->json([
            'success' => true,
            'facture' => $facture->load('ligneFactures.article'),
        ]);
    }

    /**
     * Cancel an invoice (requires manager/admin).
     */
    public function cancelInvoice(Request $request, Facture $facture)
    {
        if (!auth()->user()->peutAnnulerFacture()) {
            return response()->json(['success' => false, 'message' => 'Non autorisé'], 403);
        }

        $validated = $request->validate([
            'motif' => 'required|string',
        ]);

        $facture->annuler($validated['motif'], auth()->id());

        AuditLog::log('annuler', 'factures', $facture->id, null, $facture->toArray(), 'Annulation facture');

        return response()->json(['success' => true, 'message' => 'Facture annulée avec succès']);
    }

    /**
     * Return an item from invoice.
     */
    public function returnItem(Request $request, Facture $facture, LigneFacture $ligneFacture)
    {
        if ($ligneFacture->facture_id !== $facture->id) {
            return response()->json(['success' => false, 'message' => 'Article non trouvé dans cette facture'], 404);
        }

        if ($ligneFacture->est_retourne) {
            return response()->json(['success' => false, 'message' => 'Article déjà retourné'], 400);
        }

        $validated = $request->validate([
            'motif' => 'required|string',
        ]);

        $ligneFacture->retourner($validated['motif']);

        AuditLog::log('retour', 'ligne_factures', $ligneFacture->id, null, $ligneFacture->toArray(), 'Retour article');

        return response()->json(['success' => true, 'message' => 'Article retourné avec succès']);
    }

    /**
     * Get current session info.
     */
    public function getCurrentSession()
    {
        $session = CaisseSession::where('user_id', auth()->id())
            ->where('statut', 'ouverte')
            ->latest()
            ->first();

        return response()->json($session);
    }

    public function ticket(Facture $facture)
    {
        $facture->load(['ligneFactures.article', 'user', 'client']);
        return view('caisse.ticket', compact('facture'));
    }

    public function rapportZ(CaisseSession $session)
    {
        $session->load(['mouvements', 'user', 'terminal']);
        $session->calculerTotals(); // Ensure totals are up to date
        return view('caisse.rapport_z', compact('session'));
    }
}
