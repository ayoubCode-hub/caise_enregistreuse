<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\DB;

class LigneFacture extends Model
{
    protected $fillable = [
        'facture_id',
        'article_id',
        'quantite',
        'quantite_retournee',
        'prix_unitaire',
        'prix_achat_unitaire',
        'prix_total',
        'remise',
        'type_remise',
        'prix_tva',
        'prix_net',
        'est_retourne',
        'retourne_at',
        'motif_retour',
        'montant_rembourse',
        'remboursement_especes',
        'remboursement_carte',
        'remboursement_cheque',
        'remboursement_caisse_session_id',
    ];

    protected $casts = [
        'quantite' => 'integer',
        'quantite_retournee' => 'integer',
        'prix_unitaire' => 'decimal:2',
        'prix_achat_unitaire' => 'decimal:2',
        'prix_total' => 'decimal:2',
        'remise' => 'decimal:2',
        'prix_tva' => 'decimal:2',
        'prix_net' => 'decimal:2',
        'est_retourne' => 'boolean',
        'retourne_at' => 'datetime',
        'montant_rembourse' => 'decimal:2',
        'remboursement_especes' => 'decimal:2',
        'remboursement_carte' => 'decimal:2',
        'remboursement_cheque' => 'decimal:2',
    ];

    public function facture()
    {
        return $this->belongsTo(Facture::class);
    }

    public function article()
    {
        return $this->belongsTo(Article::class);
    }

    public function appliquerRemise($montant, $type = 'montant')
    {
        if (! is_numeric($montant) || $montant < 0 || ! in_array($type, ['montant', 'pourcentage'], true)) {
            throw new \InvalidArgumentException('La remise de l’article est invalide.');
        }

        $montantTotal = (float) $this->prix_unitaire * $this->quantite;
        if (($type === 'pourcentage' && $montant > 100)
            || ($type === 'montant' && $montant > $montantTotal)) {
            throw new \InvalidArgumentException('La remise de l’article dépasse son prix total.');
        }

        $this->update([
            'remise' => $montant,
            'type_remise' => $type,
        ]);
        $this->recalculerPrix();
    }

    public function recalculerPrix()
    {
        $prixTotal = $this->prix_unitaire * $this->quantite;

        // Apply discount
        if ($this->type_remise === 'pourcentage') {
            $montantRemise = $prixTotal * ($this->remise / 100);
        } else {
            $montantRemise = $this->remise;
        }

        $prixNet = $prixTotal - $montantRemise;

        // Calculate TVA
        $article = $this->article;
        $prixTva = $prixNet * ($article->taux_tva / 100);

        $this->update([
            'prix_total' => $prixTotal,
            'prix_net' => $prixNet,
            'prix_tva' => $prixTva,
        ]);
    }

    public function quantiteRetournable(): int
    {
        return max(0, (int) $this->quantite - (int) $this->quantite_retournee);
    }

    public function retourner($motif, int $quantite, array $remboursement)
    {
        DB::transaction(function () use ($motif, $quantite, $remboursement) {
            $ligne = self::whereKey($this->id)->lockForUpdate()->firstOrFail();
            $retournable = $ligne->quantiteRetournable();

            if ($quantite <= 0 || $quantite > $retournable) {
                throw new \LogicException(sprintf(
                    'Quantité retournable invalide (%d demandée, %d restante).',
                    $quantite,
                    $retournable
                ));
            }

            $article = Article::whereKey($ligne->article_id)->lockForUpdate()->firstOrFail();
            $quantiteRetournee = (int) $ligne->quantite_retournee + $quantite;

            $ligne->update([
                'quantite_retournee' => $quantiteRetournee,
                'est_retourne' => $quantiteRetournee >= (int) $ligne->quantite,
                'retourne_at' => $ligne->retourne_at ?? now(),
                'motif_retour' => $motif,
                'montant_rembourse' => (float) $ligne->montant_rembourse + (float) $remboursement['montant_rembourse'],
                'remboursement_especes' => (float) $ligne->remboursement_especes + (float) $remboursement['remboursement_especes'],
                'remboursement_carte' => (float) $ligne->remboursement_carte + (float) $remboursement['remboursement_carte'],
                'remboursement_cheque' => (float) $ligne->remboursement_cheque + (float) $remboursement['remboursement_cheque'],
            ] + array_intersect_key($remboursement, ['remboursement_caisse_session_id' => true]));

            $article->incrementerStock($quantite, 'retour', 'Retour client');
        });
    }
}
