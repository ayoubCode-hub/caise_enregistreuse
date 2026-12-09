<?php

namespace App\Http\Controllers;

use App\Models\Article;
use App\Models\AuditLog;
use App\Models\Inventaire;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;

class InventaireController extends Controller
{
    public function index()
    {
        $inventaires = Inventaire::with('user')->latest()->paginate(20);

        return view('inventaires.index', compact('inventaires'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'notes' => ['nullable', 'string', 'max:1000'],
        ]);

        $inventaire = DB::transaction(function () use ($validated, $request) {
            $inventaire = Inventaire::create([
                'numero' => 'INV-'.now()->format('Ymd').'-'.strtoupper(Str::random(6)),
                'statut' => 'brouillon',
                'notes' => $validated['notes'] ?? null,
                'user_id' => $request->user()->id,
            ]);

            $articles = Article::orderBy('nom')->get(['id', 'quantite_stock']);
            foreach ($articles as $article) {
                $inventaire->lignes()->create([
                    'article_id' => $article->id,
                    'quantite_theorique' => (int) $article->quantite_stock,
                ]);
            }

            AuditLog::log('create', 'inventaires', $inventaire->id, null, $inventaire->toArray(), 'Création inventaire');

            return $inventaire;
        });

        return redirect()->route('inventaires.show', $inventaire)
            ->with('success', __('Inventaire :numero créé. Saisissez les quantités comptées puis validez.', ['numero' => $inventaire->numero]));
    }

    public function show(Inventaire $inventaire)
    {
        $inventaire->load(['lignes.article', 'user']);

        return view('inventaires.show', compact('inventaire'));
    }

    public function saisir(Request $request, Inventaire $inventaire)
    {
        abort_if($inventaire->estValide(), 409, __('Cet inventaire est déjà validé.'));

        $validated = $request->validate([
            'quantites' => ['required', 'array'],
            'quantites.*' => ['nullable', 'integer', 'min:0'],
        ]);

        DB::transaction(function () use ($inventaire, $validated) {
            $inventaire = Inventaire::whereKey($inventaire->id)->lockForUpdate()->firstOrFail();
            abort_if($inventaire->estValide(), 409, __('Cet inventaire est déjà validé.'));

            foreach ($validated['quantites'] as $ligneId => $quantite) {
                if ($quantite === null || $quantite === '') {
                    continue;
                }
                $inventaire->lignes()->whereKey($ligneId)->update(['quantite_comptee' => (int) $quantite]);
            }
        });

        return back()->with('success', __('Quantités enregistrées.'));
    }

    public function valider(Request $request, Inventaire $inventaire)
    {
        abort_if($inventaire->estValide(), 409, __('Cet inventaire est déjà validé.'));

        DB::transaction(function () use ($inventaire, $request) {
            $inventaire = Inventaire::with('lignes')->whereKey($inventaire->id)->lockForUpdate()->firstOrFail();
            abort_if($inventaire->estValide(), 409, __('Cet inventaire est déjà validé.'));

            $aSaisir = $inventaire->lignes->filter(fn ($l) => $l->quantite_comptee === null);
            if ($aSaisir->isNotEmpty()) {
                throw ValidationException::withMessages([
                    'inventaire' => __('Certaines lignes n’ont pas de quantité comptée (:count ligne(s) restante(s)).', ['count' => $aSaisir->count()]),
                ]);
            }

            $ajustements = 0;
            foreach ($inventaire->lignes as $ligne) {
                $article = Article::whereKey($ligne->article_id)->lockForUpdate()->firstOrFail();
                $stockActuel = (int) $article->quantite_stock;
                $difference = (int) $ligne->quantite_comptee - $stockActuel;

                if ($difference > 0) {
                    $article->incrementerStock($difference, 'ajustement', 'Inventaire '.$inventaire->numero, $inventaire->numero);
                    $ajustements++;
                } elseif ($difference < 0) {
                    $article->decrementerStock(-$difference, 'ajustement', 'Inventaire '.$inventaire->numero, $inventaire->numero);
                    $ajustements++;
                }
            }

            $oldValues = $inventaire->toArray();
            $inventaire->update([
                'statut' => 'valide',
                'validated_at' => now(),
            ]);
            AuditLog::log('valider', 'inventaires', $inventaire->id, $oldValues, $inventaire->fresh()->toArray(), 'Validation inventaire ('.$ajustements.' ajustement(s))');
        });

        return redirect()->route('inventaires.show', $inventaire)
            ->with('success', __('Inventaire validé et stock ajusté.'));
    }
}
