<?php

namespace App\Http\Controllers;

use App\Models\Article;
use App\Models\AuditLog;
use App\Models\Client;
use App\Models\Facture;
use App\Models\LigneFacture;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;

class FactureController extends Controller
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

        $factures = Facture::with('ligneFactures.article')
            ->when(! $request->user()->isGerant() && ! $request->user()->isAdministrateur(), function ($query) use ($request) {
                $query->where('user_id', $request->user()->id);
            })
            ->when($search !== '', function ($query) use ($search) {
                $query->where(function ($query) use ($search) {
                    $query->where('numero_facture', 'like', "%{$search}%")
                        ->orWhere('client_nom', 'like', "%{$search}%")
                        ->orWhere('client_email', 'like', "%{$search}%")
                        ->orWhere('client_telephone', 'like', "%{$search}%")
                        ->orWhere('statut', 'like', "%{$search}%");
                });
            })
            ->latest()
            ->paginate($perPage)
            ->withQueryString();

        return view('factures.index', compact('factures'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $articles = Article::where('quantite_stock', '>', 0)->get();
        $clients = Client::where('is_active', true)->orderBy('nom')->get();

        return view('factures.create', compact('articles', 'clients'));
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
            'client_id' => ['nullable', 'integer', 'exists:clients,id'],
            'notes' => 'nullable|string',
            'articles' => 'required|array|min:1',
            'articles.*.id' => 'required|exists:articles,id',
            'articles.*.quantite' => 'required|integer|min:1',
        ]);

        $facture = DB::transaction(function () use ($validated) {
            $client = isset($validated['client_id'])
                ? Client::whereKey($validated['client_id'])->where('is_active', true)->firstOrFail()
                : null;
            $facture = Facture::create([
                'numero_facture' => 'FAC-'.now()->format('Ymd-His').'-'.Str::upper(Str::random(6)),
                'user_id' => request()->user()->id,
                'client_id' => $client?->id,
                'client_nom' => $client?->nom ?? ($validated['client_nom'] ?? null),
                'client_email' => $client?->email ?? ($validated['client_email'] ?? null),
                'client_telephone' => $client?->telephone ?? ($validated['client_telephone'] ?? null),
                'montant_total' => 0,
                'montant_paye' => 0,
                'statut' => 'en_attente',
                'notes' => $validated['notes'] ?? null,
            ]);

            foreach ($validated['articles'] as $articleData) {
                $article = Article::whereKey($articleData['id'])
                    ->where('is_actif', true)
                    ->lockForUpdate()
                    ->firstOrFail();
                $quantite = (int) $articleData['quantite'];

                if ($article->quantite_stock < $quantite) {
                    throw ValidationException::withMessages([
                        'articles' => "Stock insuffisant pour l'article : {$article->nom}.",
                    ]);
                }

                $ligne = LigneFacture::create([
                    'facture_id' => $facture->id,
                    'article_id' => $article->id,
                    'quantite' => $quantite,
                    'prix_unitaire' => $article->prix,
                    'prix_achat_unitaire' => $article->prix_achat,
                    'prix_total' => $article->prix * $quantite,
                ]);
                $ligne->recalculerPrix();
                $article->decrementerStock($quantite, 'vente', 'Création facture');
            }

            $facture->recalculerMontants();
            AuditLog::log('create', 'factures', $facture->id, null, $facture->toArray(), 'Création facture hors caisse');
            return $facture;
        });

        return redirect()->route('factures.show', $facture->id)
            ->with('success', __('Facture créée avec succès.'));
    }

    /**
     * Display the specified resource.
     */
    public function show(Request $request, string $id)
    {
        $facture = Facture::with(['ligneFactures.article', 'paiements.user'])->findOrFail($id);
        $this->authorizeInvoice($request, $facture);

        return view('factures.show', compact('facture'));
    }

    public function pdf(Request $request, string $id)
    {
        $facture = Facture::with(['ligneFactures.article', 'client', 'user'])->findOrFail($id);
        $this->authorizeInvoice($request, $facture);

        $pdf = \Barryvdh\DomPDF\Facade\Pdf::loadView('factures.pdf', compact('facture'))
            ->setPaper('a4');

        return $pdf->download('facture-'.$facture->id.'-'.now()->format('Ymd').'.pdf');
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        $facture = Facture::with(['ligneFactures.article', 'paiements.user'])->findOrFail($id);
        abort_if($facture->statut === 'annulee', 409, __('Une facture annulée ne peut pas être modifiée.'));

        return view('factures.edit', compact('facture'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        $validated = $request->validate([
            'client_nom' => 'nullable|string|max:255',
            'client_email' => 'nullable|email|max:255',
            'client_telephone' => 'nullable|string|max:20',
            'notes' => 'nullable|string',
            'montant_paye' => 'required|numeric|min:0',
            'statut' => 'required|in:en_attente,payee',
            'mode_paiement' => 'nullable|in:especes,carte,cheque',
        ]);

        DB::transaction(function () use ($id, $validated) {
            $facture = Facture::whereKey($id)->lockForUpdate()->firstOrFail();
            if ($facture->statut === 'annulee') {
                throw ValidationException::withMessages([
                    'statut' => 'Une facture annulée ne peut pas être modifiée.',
                ]);
            }
            if ($facture->statut === 'payee' && $validated['statut'] !== 'payee') {
                throw ValidationException::withMessages([
                    'statut' => 'Une facture payée ne peut pas repasser en attente.',
                ]);
            }
            validator($validated, [
                'montant_paye' => ['required', 'numeric', 'min:0', 'max:'.max((float) $facture->montant_paye, (float) $facture->montant_net)],
            ])->validate();

            if ($validated['statut'] === 'payee' && (float) $validated['montant_paye'] < (float) $facture->montant_net) {
                throw ValidationException::withMessages([
                    'montant_paye' => 'Le montant payé doit couvrir le montant net avant de marquer la facture comme payée.',
                ]);
            }

            $oldValues = $facture->toArray();
            $nouveauMontantPaye = (float) $validated['montant_paye'];
            if ($nouveauMontantPaye < (float) $facture->montant_paye) {
                throw ValidationException::withMessages([
                    'montant_paye' => 'Le montant déjà payé ne peut pas être diminué.',
                ]);
            }
            $montantAjoute = $nouveauMontantPaye - (float) $facture->montant_paye;
            $facture->update(collect($validated)->only([
                'client_nom',
                'client_email',
                'client_telephone',
                'notes',
            ])->all());

            if ($montantAjoute > 0) {
                $facture->enregistrerPaiement((float) $montantAjoute, $validated['mode_paiement'] ?? 'especes');
            } elseif ($validated['statut'] === 'payee' && $facture->statut !== 'payee') {
                throw ValidationException::withMessages([
                    'montant_paye' => 'Le paiement doit être enregistré avant de marquer la facture comme payée.',
                ]);
            }

            if ($validated['statut'] === 'payee' && $facture->fresh()->statut !== 'payee') {
                throw ValidationException::withMessages([
                    'montant_paye' => 'Le paiement doit couvrir le montant net de la facture.',
                ]);
            }

            if ($facture->fresh()->statut === 'payee') {
                $facture->fresh()->attribuerPointsFidelite();
            }
            AuditLog::log('update', 'factures', $facture->id, $oldValues, $facture->fresh()->toArray(), 'Modification facture');
        });

        return redirect()->route('factures.show', $id)
            ->with('success', __('Facture mise à jour avec succès.'));
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        DB::transaction(function () use ($id) {
            $facture = Facture::with('ligneFactures.article')
                ->whereKey($id)
                ->lockForUpdate()
                ->firstOrFail();
            abort_if($facture->statut !== 'en_attente', 409, __('Seules les factures en attente peuvent être supprimées.'));

            if (! $facture->est_mise_en_attente) {
                foreach ($facture->ligneFactures as $ligne) {
                    $article = Article::whereKey($ligne->article_id)->lockForUpdate()->first();
                    $article?->incrementerStock($ligne->quantite, 'annulation', 'Annulation facture');
                }
            }

            $oldValues = $facture->toArray();
            $facture->delete();
            AuditLog::log('delete', 'factures', $facture->id, $oldValues, null, 'Suppression facture en attente');
        });

        return redirect()->route('factures.index')
            ->with('success', __('Facture supprimée avec succès.'));
    }

    /**
     * Marquer la facture comme payée
     */
    public function markAsPaid(Request $request, string $id)
    {
        $validated = $request->validate([
            'mode_paiement' => ['nullable', 'in:especes,carte,cheque'],
        ]);

        DB::transaction(function () use ($id, $validated) {
            $facture = Facture::whereKey($id)->lockForUpdate()->firstOrFail();
            $this->authorizeInvoice(request(), $facture);
            abort_if($facture->statut === 'annulee', 409, __('Une facture annulée ne peut pas être payée.'));
            $oldValues = $facture->toArray();

            if ($facture->statut !== 'payee') {
                $reste = max(0, (float) $facture->montant_net - (float) $facture->montant_paye);
                if ($reste > 0) {
                    $facture->enregistrerPaiement($reste, $validated['mode_paiement'] ?? 'especes');
                }
            } elseif ((float) $facture->montant_paye < (float) $facture->montant_net) {
                $reste = (float) $facture->montant_net - (float) $facture->montant_paye;
                $facture->enregistrerPaiement($reste, $validated['mode_paiement'] ?? 'especes');
            }

            $facture->fresh()->attribuerPointsFidelite();
            AuditLog::log('payer', 'factures', $facture->id, $oldValues, $facture->fresh()->toArray(), 'Paiement facture');
        });

        return redirect()->route('factures.show', $id)
            ->with('success', __('Facture marquée comme payée.'));
    }

    private function authorizeInvoice(Request $request, Facture $facture): void
    {
        abort_unless(
            $request->user()->isGerant()
                || $request->user()->isAdministrateur()
                || $facture->user_id === $request->user()->id,
            403
        );
    }
}
