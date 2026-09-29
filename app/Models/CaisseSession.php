<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class CaisseSession extends Model
{
    protected $fillable = [
        'user_id',
        'terminal_id',
        'fond_initial',
        'fond_final',
        'total_ventes',
        'total_especes',
        'total_carte',
        'total_cheque',
        'ecart',
        'statut',
        'ouverture_at',
        'fermeture_at',
        'notes',
    ];

    protected $casts = [
        'fond_initial' => 'decimal:2',
        'fond_final' => 'decimal:2',
        'total_ventes' => 'decimal:2',
        'total_especes' => 'decimal:2',
        'total_carte' => 'decimal:2',
        'total_cheque' => 'decimal:2',
        'ecart' => 'decimal:2',
        'ouverture_at' => 'datetime',
        'fermeture_at' => 'datetime',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function terminal()
    {
        return $this->belongsTo(Terminal::class);
    }

    public function factures()
    {
        return $this->hasMany(Facture::class);
    }

    public function mouvements()
    {
        return $this->hasMany(MouvementCaisse::class);
    }

    public function ouvrir($fondInitial)
    {
        $this->update([
            'fond_initial' => $fondInitial,
            'statut' => 'ouverte',
            'ouverture_at' => now(),
        ]);
    }

    public function fermer($fondFinal)
    {
        $totalEntrees = $this->mouvements()->where('type_mouvement', 'entree')->sum('montant');
        $totalSorties = $this->mouvements()->where('type_mouvement', 'sortie')->sum('montant');
        
        // Ecart = Argent réel - (Fond initial + Ventes en espèces + Entrées manuelles - Sorties manuelles)
        $expectedCash = $this->fond_initial + $this->total_especes + $totalEntrees - $totalSorties;
        $ecart = $fondFinal - $expectedCash;

        $this->update([
            'fond_final' => $fondFinal,
            'ecart' => $ecart,
            'statut' => 'fermee',
            'fermeture_at' => now(),
        ]);
    }

    public function calculerTotals()
    {
        $this->update([
            'total_ventes' => $this->factures()->where('statut', 'payee')->sum('montant_net'),
            'total_especes' => $this->factures()->where('statut', 'payee')->sum('montant_especes'),
            'total_carte' => $this->factures()->where('statut', 'payee')->sum('montant_carte'),
            'total_cheque' => $this->factures()->where('statut', 'payee')->sum('montant_cheque'),
        ]);
    }
}
