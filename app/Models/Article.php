<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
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

    public function getImageUrlAttribute(): ?string
    {
        if (! $this->image) {
            return null;
        }

        if (preg_match('#^https?://#i', $this->image)) {
            return $this->directRemoteImageUrl($this->image);
        }

        $path = ltrim(str_replace('\\', '/', $this->image), '/');
        if (str_starts_with($path, 'storage/')) {
            $path = substr($path, strlen('storage/'));
        }

        $encodedPath = implode('/', array_map('rawurlencode', explode('/', $path)));

        return request()->root().'/storage/'.$encodedPath;
    }

    private function directRemoteImageUrl(string $image): string
    {
        $host = parse_url($image, PHP_URL_HOST);

        if (! is_string($host) || ! preg_match('/(^|\.)images\.search\.yahoo\.com$/i', $host)) {
            return $image;
        }

        parse_str((string) parse_url($image, PHP_URL_QUERY), $query);
        $imageUrl = $query['imgurl'] ?? null;

        if (is_string($imageUrl)
            && filter_var($imageUrl, FILTER_VALIDATE_URL)
            && in_array(parse_url($imageUrl, PHP_URL_SCHEME), ['http', 'https'], true)) {
            return $imageUrl;
        }

        return $image;
    }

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
        if ($this->prix_achat == 0) {
            return 0;
        }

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

    public function scopeStockFaible(Builder $query): Builder
    {
        return $query->where(function (Builder $query) {
            $query->whereColumn('quantite_stock', '<=', 'stock_minimum')
                ->orWhere('quantite_stock', '<=', 5);
        });
    }

    public function decrementerStock($quantite, string $type = 'sortie', ?string $motif = null, ?string $reference = null)
    {
        $article = static::whereKey($this->id)->lockForUpdate()->firstOrFail();
        $stockAvant = (int) $article->quantite_stock;

        if ($stockAvant < $quantite) {
            throw \Illuminate\Validation\ValidationException::withMessages([
                'quantite' => __('Stock insuffisant pour « :article » (disponible : :disponible).', [
                    'article' => $article->nom,
                    'disponible' => $stockAvant,
                ]),
            ]);
        }

        $article->decrement('quantite_stock', $quantite);
        $this->quantite_stock = $article->fresh()->quantite_stock;

        StockMovement::create([
            'article_id' => $article->id,
            'type' => $type,
            'quantite' => -$quantite,
            'stock_avant' => $stockAvant,
            'stock_apres' => $stockAvant - $quantite,
            'motif' => $motif,
            'reference' => $reference,
            'user_id' => auth()->id(),
        ]);
    }

    public function incrementerStock($quantite, string $type = 'entree', ?string $motif = null, ?string $reference = null)
    {
        $article = static::whereKey($this->id)->lockForUpdate()->firstOrFail();
        $stockAvant = (int) $article->quantite_stock;

        $article->increment('quantite_stock', $quantite);
        $this->quantite_stock = $article->fresh()->quantite_stock;

        StockMovement::create([
            'article_id' => $article->id,
            'type' => $type,
            'quantite' => $quantite,
            'stock_avant' => $stockAvant,
            'stock_apres' => $stockAvant + $quantite,
            'motif' => $motif,
            'reference' => $reference,
            'user_id' => auth()->id(),
        ]);
    }
}
