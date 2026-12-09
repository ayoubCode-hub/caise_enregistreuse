<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class CommandeArticle extends Model
{
    protected $fillable = [
        'commande_id',
        'article_id',
        'quantite_commandee',
        'quantite_recue',
        'prix_unitaire',
        'prix_total',
    ];

    protected $casts = [
        'quantite_commandee' => 'integer',
        'quantite_recue' => 'integer',
        'prix_unitaire' => 'decimal:2',
        'prix_total' => 'decimal:2',
    ];

    public function commande()
    {
        return $this->belongsTo(Commande::class);
    }

    public function article()
    {
        return $this->belongsTo(Article::class);
    }

    public function mettreAJourQuantiteRecue($quantite)
    {
        if (! is_numeric($quantite) || (int) $quantite < 0) {
            throw new \InvalidArgumentException('La quantité reçue doit être un nombre positif.');
        }

        $quantite = (int) $quantite;

        if ($quantite > $this->quantite_commandee) {
            throw new \RuntimeException(
                sprintf(
                    'La quantité reçue (%d) ne peut pas dépasser la quantité commandée (%d).',
                    $quantite,
                    $this->quantite_commandee
                )
            );
        }

        $this->update(['quantite_recue' => $quantite]);

        return $this;
    }

    public function recevoir(?int $quantite = null): void
    {
        $article = $this->article()->lockForUpdate()->firstOrFail();
        $quantiteRestante = $this->quantite_commandee - $this->quantite_recue;

        if ($quantite === null) {
            $quantite = $quantiteRestante;
        }

        if ($quantite <= 0) {
            return;
        }

        if ($quantite > $quantiteRestante) {
            throw new \RuntimeException(sprintf(
                'La quantité reçue (%d) dépasse le reste à recevoir (%d) pour « %s ».',
                $quantite,
                $quantiteRestante,
                $article->nom
            ));
        }

        $article->incrementerStock($quantite, 'reception', 'Réception commande fournisseur', 'CMD-'.$this->commande_id);
        $article->forceFill(['prix_achat' => $this->prix_unitaire])->save();
        $this->increment('quantite_recue', $quantite);
    }

    public function estComplet(): bool
    {
        return $this->quantite_recue >= $this->quantite_commandee;
    }
}
