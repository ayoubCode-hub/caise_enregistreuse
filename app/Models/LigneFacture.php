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

    public function retourner($motif, array $remboursement)
    {
        DB::transaction(function () use ($motif, $remboursement) {
            $ligne = self::whereKey($this->id)->lockForUpdate()->firstOrFail();
            if ($ligne->est_retourne) {
                throw new \LogicException('Cette ligne a déjà été retournée.');
            }

            $article = Article::whereKey($ligne->article_id)->lockForUpdate()->firstOrFail();
            $ligne->update([
                'est_retourne' => true,
                'retourne_at' => now(),
                'motif_retour' => $motif,
            ] + $remboursement);
            $article->incrementerStock($ligne->quantite);
        });
    }
}
