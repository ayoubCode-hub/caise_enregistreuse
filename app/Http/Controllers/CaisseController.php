<?php

namespace App\Http\Controllers;

use App\Models\Article;
use App\Models\AuditLog;
use App\Models\CaisseSession;
use App\Models\Category;
use App\Models\Client;
use App\Models\Facture;
use App\Models\LigneFacture;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;
use Illuminate\Validation\ValidationException;

class CaisseController extends Controller
{
    /**
     * Display the cash register interface.
     */
    public function index()
    {
        $articles = Article::where('quantite_stock', '>', 0)->where('is_actif', true)->get();
        $categories = Category::orderBy('nom')->get();
        $currentSession = CaisseSession::where('user_id', auth()->id())
            ->where('statut', 'ouverte')
            ->latest()
            ->first();

        return view('caisse.index', compact('articles', 'categories', 'currentSession'));
    }

    /**
     * Search articles by barcode or name.
     */
    public function search(Request $request)
    {
        $validated = $request->validate([
            'q' => ['nullable', 'string', 'max:100'],
        ]);
        $query = trim($validated['q'] ?? '');
        if ($query === '') {
            return response()->json([]);
        }

        $articles = Article::where('quantite_stock', '>', 0)
            ->where('is_actif', true)
            ->where(function ($q) use ($query) {
                $q->where('code_barre', 'like', "%{$query}%")
                    ->orWhere('nom', 'like', "%{$query}%");
            })
            ->orderBy('nom')
            ->limit(20)
            ->get();

        return response()->json($articles);
    }

    /**
     * Process the sale with multiple payment methods.
     */
    public function processSale(Request $request)
    {
        $validated = $request->validate([
            'client_id' => ['nullable', 'integer', Rule::exists('clients', 'id')->where('is_active', true)],
            'client_nom' => 'nullable|string|max:255',
            'client_email' => 'nullable|email|max:255',
            'client_telephone' => 'required_without:client_id|nullable|string|max:20',
            'notes' => 'nullable|string',
            'mode_vente' => 'nullable|in:cash,credit',
            'articles' => 'required|array',
            'articles.*.id' => 'required|exists:articles,id',
            'articles.*.quantite' => 'required|integer|min:1',
            'articles.*.remise' => 'nullable|numeric|min:0',
            'articles.*.type_remise' => 'nullable|in:montant,pourcentage',
            'remise_globale' => 'nullable|numeric|min:0',
            'type_remise_globale' => 'nullable|in:montant,pourcentage',
            'montant_especes' => 'nullable|numeric|min:0',
            'montant_carte' => 'nullable|numeric|min:0',
            'montant_cheque' => 'nullable|numeric|min:0',
            'est_mise_en_attente' => 'boolean',
        ]);

        try {
            DB::beginTransaction();
            $stockUpdates = [];
            $client = null;

            if (isset($validated['client_id'])) {
                $client = Client::query()
                    ->whereKey($validated['client_id'])
                    ->where('is_active', true)
                    ->lockForUpdate()
                    ->first();

                if (! $client) {
                    DB::rollBack();

                    return response()->json([
                        'success' => false,
                        'message' => __('Le client sélectionné est désactivé ou introuvable.'),
                    ], 422);
                }
            }

            // Get current cash session
            $currentSession = CaisseSession::where('user_id', auth()->id())
                ->where('statut', 'ouverte')
                ->lockForUpdate()
                ->latest()
                ->first();

            if (! $currentSession) {
                DB::rollBack();

                return response()->json([
                    'success' => false,
                    'message' => __('Aucune session de caisse ouverte. Veuillez ouvrir la caisse d\'abord.'),
                ], 400);
            }

            // Generate unique invoice number
            $numeroFacture = 'FAC-'.now()->format('Ymd-His').'-'.Str::upper(Str::random(6));

            // Create the invoice
            $facture = Facture::create([
                'numero_facture' => $numeroFacture,
                'user_id' => auth()->id(),
                'client_id' => $validated['client_id'] ?? null,
                'caisse_session_id' => $currentSession->id,
                'client_nom' => $client?->nom ?? $validated['client_nom'] ?? null,
                'client_email' => $client?->email ?? $validated['client_email'] ?? null,
                'client_telephone' => $client?->telephone ?? $validated['client_telephone'] ?? null,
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
                $article = Article::whereKey($articleData['id'])
                    ->where('is_actif', true)
                    ->lockForUpdate()
                    ->firstOrFail();

                if ($article->quantite_stock < $articleData['quantite']) {
                    DB::rollBack();

                    return response()->json([
                        'success' => false,
                        'message' => "Stock insuffisant pour l'article: {$article->nom}",
                    ], 400);
                }

                $prixTotal = $article->prix * $articleData['quantite'];

                $ligneFacture = LigneFacture::create([
                    'facture_id' => $facture->id,
                    'article_id' => $article->id,
                    'quantite' => $articleData['quantite'],
                    'prix_unitaire' => $article->prix,
                    'prix_achat_unitaire' => $article->prix_achat,
                    'prix_total' => $prixTotal,
                ]);

                // Apply item discount if provided
                if (isset($articleData['remise']) && $articleData['remise'] > 0) {
                    $typeRemise = $articleData['type_remise'] ?? 'montant';
                    if (($typeRemise === 'pourcentage' && $articleData['remise'] > 100)
                        || ($typeRemise === 'montant' && $articleData['remise'] > $prixTotal)) {
                        throw ValidationException::withMessages([
                            'articles' => "La remise dépasse le prix de l’article {$article->nom}.",
                        ]);
                    }
                    $ligneFacture->appliquerRemise($articleData['remise'], $articleData['type_remise'] ?? 'montant');
                } else {
                    $ligneFacture->recalculerPrix();
                }

                // Update stock (only if not on hold)
                if (! ($validated['est_mise_en_attente'] ?? false)) {
                    $article->decrementerStock($articleData['quantite'], 'vente', 'Vente POS');
                    $stockUpdates[$article->id] = [
                        'id' => $article->id,
                        'quantite_stock' => (int) $article->refresh()->quantite_stock,
                    ];
                }
            }

            // Apply global discount if provided
            if (isset($validated['remise_globale']) && $validated['remise_globale'] > 0) {
                $typeRemiseGlobale = $validated['type_remise_globale'] ?? 'montant';
                $sousTotalNet = (float) $facture->ligneFactures()->sum('prix_net');
                if (($typeRemiseGlobale === 'pourcentage' && $validated['remise_globale'] > 100)
                    || ($typeRemiseGlobale === 'montant' && $validated['remise_globale'] > $sousTotalNet)) {
                    throw ValidationException::withMessages([
                        'remise_globale' => 'La remise dépasse le montant de la facture.',
                    ]);
                }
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
                    'message' => __('Panier mis en attente avec succès'),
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
                    'message' => __('Montant payé insuffisant'),
                    'montant_requis' => $facture->montant_net,
                    'montant_paye' => $totalPaye,
                ], 400);
            }

            $monnaieRendue = $facture->traiterPaiement($especes, $carte, $cheque);

            $fidelite = null;
            if ($client) {
                $pointsGagnes = $facture->attribuerPointsFidelite();

                $fidelite = [
                    'client_id' => $client->id,
                    'points_gagnes' => $pointsGagnes,
                    'points_total' => (int) $client->fresh()->points_fidelite,
                    'paiement_confirme' => $facture->statut === 'payee',
                ];
            }

            AuditLog::log('create', 'factures', $facture->id, null, $facture->toArray(), 'Création facture caisse');

            DB::commit();

            return response()->json([
                'success' => true,
                'facture_id' => $facture->id,
                'numero_facture' => $facture->numero_facture,
                'montant_total' => $facture->montant_net,
                'monnaie_rendue' => $monnaieRendue,
                'stocks' => array_values($stockUpdates),
                'fidelite' => $fidelite,
            ]);

        } catch (ValidationException $e) {
            DB::rollBack();
            throw $e;
        } catch (\Throwable $e) {
            DB::rollBack();
            Log::error('Erreur de traitement d’une vente.', [
                'user_id' => auth()->id(),
                'exception' => $e,
            ]);

            return response()->json([
                'success' => false,
                'message' => __('La vente n’a pas pu être enregistrée. Vérifiez les données et réessayez.'),
            ], 500);
        }
    }

    /**
     * Get article details by ID.
     */
    public function getArticle($id)
    {
        $article = Article::where('is_actif', true)->findOrFail($id);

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
        abort_unless($facture->user_id === auth()->id(), 403);

        $heldCart = DB::transaction(function () use ($facture) {
            $heldCart = Facture::with('ligneFactures.article')
                ->whereKey($facture->id)
                ->where('user_id', auth()->id())
                ->lockForUpdate()
                ->firstOrFail();
            abort_unless($heldCart->est_mise_en_attente && $heldCart->statut === 'en_attente', 409);

            $data = $heldCart->toArray();
            $data['ligne_factures'] = $heldCart->ligneFactures->map(fn ($ligne) => array_merge(
                $ligne->toArray(),
                ['article' => $ligne->article?->toArray()]
            ))->all();
            AuditLog::log('delete', 'factures', $heldCart->id, $heldCart->toArray(), null, 'Reprise panier en attente');
            $heldCart->delete();

            return $data;
        });

        return response()->json([
            'success' => true,
            'facture' => $heldCart,
        ]);
    }

    /**
     * Cancel an invoice (requires manager/admin).
     */
    public function cancelInvoice(Request $request, Facture $facture)
    {
        if (! auth()->user()->peutAnnulerFacture()) {
            return response()->json(['success' => false, 'message' => __('Non autorisé')], 403);
        }

        $validated = $request->validate([
            'motif' => 'required|string',
        ]);

        DB::transaction(function () use ($facture, $validated, $request) {
            $facture = Facture::whereKey($facture->id)->lockForUpdate()->firstOrFail();
            abort_if($facture->statut !== 'en_attente', 409, __('Seule une facture en attente peut être annulée.'));
            $oldValues = $facture->toArray();
            $facture->annuler($validated['motif'], $request->user()->id);
            AuditLog::log('annuler', 'factures', $facture->id, $oldValues, $facture->toArray(), 'Annulation facture');
        });

        return response()->json(['success' => true, 'message' => __('Facture annulée avec succès')]);
    }

    /**
     * Return an item from invoice.
     */
    public function returnItem(Request $request, Facture $facture, LigneFacture $ligneFacture)
    {
        abort_unless($request->user()->peutAnnulerFacture(), 403);

        if ($ligneFacture->facture_id !== $facture->id) {
            return response()->json(['success' => false, 'message' => __('Article non trouvé dans cette facture')], 404);
        }

        $validated = $request->validate([
            'motif' => 'required|string|max:1000',
            'quantite' => 'nullable|integer|min:1',
        ]);

        $retour = DB::transaction(function () use ($facture, $ligneFacture, $validated, $request) {
            $facture = Facture::whereKey($facture->id)->lockForUpdate()->firstOrFail();
            abort_if($facture->statut !== 'payee', 409, __('Seuls les articles d’une facture payée peuvent être retournés.'));
            $ligne = LigneFacture::whereKey($ligneFacture->id)->lockForUpdate()->firstOrFail();
            abort_if($ligne->facture_id !== $facture->id || $ligne->quantiteRetournable() <= 0, 409, __('Cette ligne ne peut pas être retournée.'));
            $quantite = $validated['quantite'] ?? $ligne->quantiteRetournable();
            abort_if($quantite > $ligne->quantiteRetournable(), 422, __('La quantité retournée dépasse la quantité vendue restante.'));
            $sessionRemboursement = CaisseSession::where('user_id', $request->user()->id)
                ->where('statut', 'ouverte')
                ->lockForUpdate()
                ->first();
            abort_if(! $sessionRemboursement, 409, __('Ouvrez une session de caisse avant de rembourser un article.'));

            $oldValues = $ligne->toArray();
            $montantRembourseAvant = (float) $facture->ligneFactures()->sum('montant_rembourse');
            $remboursement = $facture->calculerRemboursementPourLigne($ligne, $quantite);
            $ligne->retourner($validated['motif'], $quantite, $remboursement + [
                'remboursement_caisse_session_id' => $sessionRemboursement->id,
            ]);
            AuditLog::log('retour', 'ligne_factures', $ligne->id, $oldValues, $ligne->fresh()->toArray(), 'Retour article');

            $pointsRetires = 0;
            $client = $facture->client_id
                ? Client::whereKey($facture->client_id)->lockForUpdate()->first()
                : null;

            if ($client && $facture->loyalty_points_awarded_at) {
                $montantRembourseApres = $montantRembourseAvant + (float) $remboursement['montant_rembourse'];
                $pointsConservesAvant = (int) floor(
                    max(0, (float) $facture->montant_net - $montantRembourseAvant)
                    / Client::MONTANT_PAR_POINT_FIDELITE
                );
                $pointsConservesApres = (int) floor(
                    max(0, (float) $facture->montant_net - $montantRembourseApres)
                    / Client::MONTANT_PAR_POINT_FIDELITE
                );
                $pointsARetirer = max(0, $pointsConservesAvant - $pointsConservesApres);
                $pointsRetires = min((int) $client->points_fidelite, $pointsARetirer);

                if ($pointsRetires > 0) {
                    $client->deduirePoints($pointsRetires);
                }
            }

            $sessionRemboursement->calculerTotals();

            return [
                'remboursement' => $remboursement,
                'points_retires' => $pointsRetires,
                'points_fidelite' => $client ? (int) $client->fresh()->points_fidelite : null,
            ];
        });

        if (! $request->expectsJson()) {
            $remboursement = $retour['remboursement'];
            $modes = collect([
                'espèces' => $remboursement['remboursement_especes'],
                'carte' => $remboursement['remboursement_carte'],
                'chèque' => $remboursement['remboursement_cheque'],
            ])->filter(fn (float $montant): bool => $montant > 0)
                ->map(fn (float $montant, string $mode): string => number_format($montant, 2, ',', ' ').' DH '.$mode)
                ->implode(', ');
            $message = 'Article retourné. Remboursement : '
                .number_format($remboursement['montant_rembourse'], 2, ',', ' ')
                .' DH'.($modes !== '' ? ' ('.$modes.')' : '')
                .'. Points fidélité retirés : '.$retour['points_retires'].'.';

            return redirect()->route('factures.show', $facture)->with('success', $message);
        }

        return response()->json([
            'success' => true,
            'message' => __('Article retourné avec succès'),
            ...$retour,
        ]);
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
        abort_unless(
            auth()->user()->isGerant()
                || auth()->user()->isAdministrateur()
                || $facture->user_id === auth()->id(),
            403
        );
        $facture->load(['ligneFactures.article', 'user', 'client']);

        return view('caisse.ticket', compact('facture'));
    }

    public function rapportZ(CaisseSession $session)
    {
        abort_unless(
            auth()->user()->isGerant()
                || auth()->user()->isAdministrateur()
                || $session->user_id === auth()->id(),
            403
        );
        $session->load(['mouvements', 'user', 'terminal']);
        $session->calculerTotals(); // Ensure totals are up to date

        return view('caisse.rapport_z', compact('session'));
    }
}
