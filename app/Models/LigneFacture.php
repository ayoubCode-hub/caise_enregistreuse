<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class LigneFacture extends Model
{
    protected $fillable = [
        'facture_id',
        'article_id',
        'quantite',
        'prix_unitaire',
        'prix_total',
        'remise',
        'type_remise',
        'prix_tva',
        'prix_net',
        'est_retourne',
        'retourne_at',
        'motif_retour',
    ];

    protected $casts = [
        'quantite' => 'integer',
        'prix_unitaire' => 'decimal:2',
        'prix_total' => 'decimal:2',
        'remise' => 'decimal:2',
        'prix_tva' => 'decimal:2',
        'prix_net' => 'decimal:2',
        'est_retourne' => 'boolean',
        'retourne_at' => 'datetime',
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

    public function retourner($motif)
    {
        $this->update([
            'est_retourne' => true,
            'retourne_at' => now(),
            'motif_retour' => $motif,
        ]);

        // Restore stock
        $this->article->incrementerStock($this->quantite);
    }
}
