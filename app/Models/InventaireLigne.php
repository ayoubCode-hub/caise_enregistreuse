<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class InventaireLigne extends Model
{
    protected $fillable = [
        'inventaire_id',
        'article_id',
        'quantite_theorique',
        'quantite_comptee',
    ];

    protected $casts = [
        'quantite_theorique' => 'integer',
        'quantite_comptee' => 'integer',
    ];

    public function inventaire(): BelongsTo
    {
        return $this->belongsTo(Inventaire::class);
    }

    public function article(): BelongsTo
    {
        return $this->belongsTo(Article::class);
    }

    public function ecart(): ?int
    {
        return $this->quantite_comptee === null
            ? null
            : $this->quantite_comptee - $this->quantite_theorique;
    }
}
