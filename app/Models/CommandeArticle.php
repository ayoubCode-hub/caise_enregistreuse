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

    public function recevoir(): void
    {
        $article = $this->article()->lockForUpdate()->firstOrFail();
        $quantiteRestante = $this->quantite_commandee - $this->quantite_recue;

        if ($quantiteRestante <= 0) {
            return;
        }

        $article->incrementerStock($quantiteRestante);
        $article->forceFill(['prix_achat' => $this->prix_unitaire])->save();
        $this->update(['quantite_recue' => $this->quantite_commandee]);
    }
}
