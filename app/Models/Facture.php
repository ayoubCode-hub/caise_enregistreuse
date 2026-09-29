<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Facture extends Model
{
    protected $fillable = [
        'numero_facture',
        'user_id',
        'client_id',
        'caisse_session_id',
        'client_nom',
        'client_email',
        'client_telephone',
        'montant_total',
        'montant_paye',
        'remise',
        'type_remise',
        'montant_tva',
        'montant_net',
        'montant_especes',
        'montant_carte',
        'montant_cheque',
        'monnaie_rendue',
        'statut',
        'est_mise_en_attente',
        'mise_en_attente_at',
        'motif_annulation',
        'annule_par',
        'notes',
    ];

    protected $casts = [
        'montant_total' => 'decimal:2',
        'montant_paye' => 'decimal:2',
        'remise' => 'decimal:2',
        'montant_tva' => 'decimal:2',
        'montant_net' => 'decimal:2',
        'montant_especes' => 'decimal:2',
        'montant_carte' => 'decimal:2',
        'montant_cheque' => 'decimal:2',
        'monnaie_rendue' => 'decimal:2',
        'est_mise_en_attente' => 'boolean',
        'mise_en_attente_at' => 'datetime',
    ];

    public function ligneFactures()
    {
        return $this->hasMany(LigneFacture::class);
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function client()
    {
        return $this->belongsTo(Client::class);
    }

    public function caisseSession()
    {
        return $this->belongsTo(CaisseSession::class);
    }

    public function annulePar()
    {
        return $this->belongsTo(User::class, 'annule_par');
    }

    public function getMontantRestantAttribute(): float
    {
        return (float) $this->montant_net - (float) $this->montant_paye;
    }

    public function appliquerRemise($montant, $type = 'montant')
    {
        $this->update([
            'remise' => $montant,
            'type_remise' => $type,
        ]);
        $this->recalculerMontants();
    }

    public function recalculerMontants()
    {
        $montantTotal = $this->ligneFactures()->sum('prix_total');

        // Apply discount
        if ($this->type_remise === 'pourcentage') {
            $montantRemise = $montantTotal * ($this->remise / 100);
        } else {
            $montantRemise = $this->remise;
        }

        $montantNet = $montantTotal - $montantRemise;

        // Calculate TVA
        $montantTva = $this->ligneFactures()->sum('prix_tva');

        $this->update([
            'montant_total' => $montantTotal,
            'montant_tva' => $montantTva,
            'montant_net' => $montantNet,
        ]);
    }

    public function mettreEnAttente()
    {
        $this->update([
            'est_mise_en_attente' => true,
            'mise_en_attente_at' => now(),
            'statut' => 'en_attente',
        ]);
    }

    public function reprendreDuAttente()
    {
        $this->update([
            'est_mise_en_attente' => false,
            'statut' => 'en_attente',
        ]);
    }

    public function annuler($motif, $userId)
    {
        $this->update([
            'statut' => 'annulee',
            'motif_annulation' => $motif,
            'annule_par' => $userId,
        ]);

        // Restore stock
        foreach ($this->ligneFactures as $ligne) {
            $ligne->article->incrementerStock($ligne->quantite);
        }
    }

    public function traiterPaiement($especes = 0, $carte = 0, $cheque = 0)
    {
        $totalPaye = $especes + $carte + $cheque;
        $monnaieARendre = max(0, $especes - $this->montant_net);

        $this->update([
            'montant_especes' => $especes,
            'montant_carte' => $carte,
            'montant_cheque' => $cheque,
            'montant_paye' => $totalPaye,
            'monnaie_rendue' => $monnaieARendre,
            'statut' => $totalPaye >= $this->montant_net ? 'payee' : 'en_attente',
        ]);

        return $monnaieARendre;
    }
}
