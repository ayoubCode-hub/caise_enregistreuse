<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Client extends Model
{
    protected $fillable = [
        'nom',
        'email',
        'telephone',
        'adresse',
        'points_fidelite',
        'credit',
        'numero_carte_fidelite',
        'date_inscription',
        'is_active',
        'notes',
    ];

    protected $casts = [
        'points_fidelite' => 'integer',
        'credit' => 'decimal:2',
        'date_inscription' => 'date',
        'is_active' => 'boolean',
    ];

    public function factures()
    {
        return $this->hasMany(Facture::class);
    }

    public function ajouterPoints($points)
    {
        $this->increment('points_fidelite', $points);
    }

    public function deduirePoints($points)
    {
        $this->decrement('points_fidelite', $points);
    }

    public function ajouterCredit($montant)
    {
        $this->increment('credit', $montant);
    }

    public function deduireCredit($montant)
    {
        $this->decrement('credit', $montant);
    }
}
