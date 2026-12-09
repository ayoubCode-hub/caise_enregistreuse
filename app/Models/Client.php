<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Client extends Model
{
    public const MONTANT_PAR_POINT_FIDELITE = 100;

    protected $fillable = [
        'nom',
        'email',
        'telephone',
        'adresse',
        'points_fidelite',
        'credit',
        'plafond_credit',
        'numero_carte_fidelite',
        'date_inscription',
        'is_active',
        'notes',
    ];

    protected $casts = [
        'points_fidelite' => 'integer',
        'credit' => 'decimal:2',
        'plafond_credit' => 'decimal:2',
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

    public function ajouterPointsPourAchat(float $montant): int
    {
        $points = max(0, (int) floor($montant / self::MONTANT_PAR_POINT_FIDELITE));

        if ($points > 0) {
            $this->ajouterPoints($points);
        }

        return $points;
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
