<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Commande extends Model
{
    protected $fillable = [
        'numero_commande',
        'fournisseur_id',
        'statut',
        'montant_total',
        'date_commande',
        'date_reception_prevue',
        'date_reception',
        'notes',
        'user_id',
    ];

    protected $casts = [
        'montant_total' => 'decimal:2',
        'date_commande' => 'date',
        'date_reception_prevue' => 'date',
        'date_reception' => 'date',
    ];

    public function fournisseur()
    {
        return $this->belongsTo(Fournisseur::class);
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function commandeArticles()
    {
        return $this->hasMany(CommandeArticle::class);
    }

    public function articles()
    {
        return $this->belongsToMany(Article::class, 'commande_articles')
            ->withPivot('quantite_commandee', 'quantite_recue', 'prix_unitaire', 'prix_total');
    }

    public function confirmer()
    {
        $this->update([
            'statut' => 'confirmee',
            'date_commande' => now(),
        ]);
    }

    public function recevoir(array $quantites = [])
    {
        foreach ($this->commandeArticles as $ligne) {
            $ligne->recevoir($quantites[$ligne->id] ?? null);
        }

        $this->load('commandeArticles');
        $complete = $this->commandeArticles->every(fn ($ligne) => $ligne->estComplet());

        $this->update([
            'statut' => $complete ? 'recue' : 'confirmee',
            'date_reception' => $complete ? now() : $this->date_reception,
        ]);
    }

    public function annuler()
    {
        $this->update(['statut' => 'annulee']);
    }

    public function calculerMontantTotal()
    {
        $total = $this->commandeArticles()->sum('prix_total');
        $this->update(['montant_total' => $total]);
    }
}
