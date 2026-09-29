<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Article extends Model
{
    protected $fillable = [
        'nom',
        'description',
        'categorie',
        'prix',
        'prix_achat',
        'taux_tva',
        'quantite_stock',
        'stock_minimum',
        'code_barre',
        'fournisseur_id',
        'is_actif',
        'image',
    ];

    protected $casts = [
        'prix' => 'decimal:2',
        'prix_achat' => 'decimal:2',
        'taux_tva' => 'decimal:2',
        'quantite_stock' => 'integer',
        'stock_minimum' => 'integer',
        'is_actif' => 'boolean',
    ];

    public function ligneFactures()
    {
        return $this->hasMany(LigneFacture::class);
    }

    public function fournisseur()
    {
        return $this->belongsTo(Fournisseur::class);
    }

    public function commandeArticles()
    {
        return $this->hasMany(CommandeArticle::class);
    }

    public function getMargeAttribute(): float
    {
        return (float) $this->prix - (float) $this->prix_achat;
    }

    public function getTauxMargeAttribute(): float
    {
        if ($this->prix_achat == 0) return 0;
        return (($this->prix - $this->prix_achat) / $this->prix_achat) * 100;
    }

    public function getPrixAvecTvaAttribute(): float
    {
        return (float) $this->prix * (1 + $this->taux_tva / 100);
    }

    public function estEnRupture(): bool
    {
        return $this->quantite_stock <= $this->stock_minimum;
    }

    public function decrementerStock($quantite)
    {
        $this->decrement('quantite_stock', $quantite);
    }

    public function incrementerStock($quantite)
    {
        $this->increment('quantite_stock', $quantite);
    }
}
