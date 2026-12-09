<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Inventaire extends Model
{
    protected $fillable = [
        'numero',
        'statut',
        'notes',
        'user_id',
        'validated_at',
    ];

    protected $casts = [
        'validated_at' => 'datetime',
    ];

    public function lignes(): HasMany
    {
        return $this->hasMany(InventaireLigne::class);
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function estValide(): bool
    {
        return $this->statut === 'valide';
    }
}
