<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Fournisseur extends Model
{
    protected $fillable = [
        'nom',
        'contact',
        'telephone',
        'email',
        'adresse',
        'notes',
        'is_actif',
    ];

    protected $casts = [
        'is_actif' => 'boolean',
    ];

    public function articles()
    {
        return $this->hasMany(Article::class);
    }

    public function commandes()
    {
        return $this->hasMany(Commande::class);
    }
}
