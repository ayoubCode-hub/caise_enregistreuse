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
        'loyalty_points_awarded_at',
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
        'loyalty_points_awarded_at' => 'datetime',
    ];

    public function paiements()
    {
        return $this->hasMany(FacturePaiement::class);
    }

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
        if (! is_numeric($montant) || $montant < 0 || ! in_array($type, ['montant', 'pourcentage'], true)) {
            throw new \InvalidArgumentException('La remise est invalide.');
        }

        $sousTotalNet = (float) $this->ligneFactures()->sum('prix_net');
        if (($type === 'pourcentage' && $montant > 100)
            || ($type === 'montant' && $montant > $sousTotalNet)) {
            throw new \InvalidArgumentException('La remise ne peut pas dépasser le montant de la facture.');
        }

        $this->update([
            'remise' => $montant,
            'type_remise' => $type,
        ]);
        $this->recalculerMontants();
    }

    public function recalculerMontants()
    {
        $montantTotal = (float) $this->ligneFactures()->sum('prix_total');
        $sousTotalNet = (float) $this->ligneFactures()->sum('prix_net');

        if ($this->type_remise === 'pourcentage') {
            $montantRemise = $sousTotalNet * ($this->remise / 100);
        } else {
            $montantRemise = $this->remise;
        }

        $montantNet = max(0, $sousTotalNet - $montantRemise);

        $montantTva = (float) $this->ligneFactures()->sum('prix_tva');
        if ($sousTotalNet > 0 && $montantRemise > 0) {
            $montantTva *= $montantNet / $sousTotalNet;
        }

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
        if ($this->statut !== 'en_attente') {
            throw new \LogicException('Seule une facture en attente peut être annulée.');
        }

        $this->update([
            'statut' => 'annulee',
            'motif_annulation' => $motif,
            'annule_par' => $userId,
        ]);

        if (! $this->est_mise_en_attente) {
            foreach ($this->ligneFactures as $ligne) {
                $article = Article::whereKey($ligne->article_id)->lockForUpdate()->first();
                $article?->incrementerStock($ligne->quantite, 'annulation', 'Annulation facture');
            }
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

        foreach (['especes' => $especes, 'carte' => $carte, 'cheque' => $cheque] as $mode => $montant) {
            if ($montant > 0) {
                $this->paiements()->create([
                    'montant' => $montant,
                    'mode_paiement' => $mode,
                    'user_id' => auth()->id(),
                ]);
            }
        }

        return $monnaieARendre;
    }

    public function enregistrerPaiement(float $montant, string $mode): void
    {
        if ($montant <= 0 || ! in_array($mode, ['especes', 'carte', 'cheque'], true)) {
            throw new \InvalidArgumentException('Le paiement est invalide.');
        }

        $champMontant = match ($mode) {
            'especes' => 'montant_especes',
            'carte' => 'montant_carte',
            'cheque' => 'montant_cheque',
        };
        $totalPaye = (float) $this->montant_paye + $montant;
        $this->update([
            $champMontant => (float) $this->{$champMontant} + $montant,
            'montant_paye' => $totalPaye,
            'statut' => $totalPaye >= (float) $this->montant_net ? 'payee' : 'en_attente',
        ]);

        $this->paiements()->create([
            'montant' => $montant,
            'mode_paiement' => $mode,
            'user_id' => auth()->id(),
        ]);
    }

    public function calculerRemboursementPourLigne(LigneFacture $ligne, ?int $quantite = null): array
    {
        if ($ligne->facture_id !== $this->id) {
            throw new \InvalidArgumentException('La ligne ne correspond pas à cette facture.');
        }

        $sousTotalNet = (float) $this->ligneFactures()->sum('prix_net');
        if ($sousTotalNet <= 0) {
            throw new \LogicException('Le montant de remboursement ne peut pas être calculé.');
        }

        $quantite = $quantite ?? $ligne->quantiteRetournable();
        if ($quantite <= 0 || $quantite > $ligne->quantiteRetournable()) {
            throw new \LogicException('Quantité retournable invalide pour cette ligne.');
        }

        $ratioQuantite = (float) $quantite / max(1, (int) $ligne->quantite);
        $montantLigne = round((float) $ligne->prix_net * $ratioQuantite * ((float) $this->montant_net / $sousTotalNet), 2);
        $montantsPayes = [
            'especes' => max(0, (float) $this->montant_especes - (float) $this->monnaie_rendue),
            'carte' => (float) $this->montant_carte,
            'cheque' => (float) $this->montant_cheque,
        ];
        $totalPaye = array_sum($montantsPayes);

        if ($totalPaye <= 0) {
            throw new \LogicException('Aucun paiement initial ne permet de déterminer le mode de remboursement.');
        }

        $dejaRembourse = (float) $this->ligneFactures()->sum('montant_rembourse');
        $montantRembourse = min($montantLigne, max(0, $totalPaye - $dejaRembourse));
        $modesPayes = array_filter($montantsPayes, fn (float $montant): bool => $montant > 0);
        $dernierMode = array_key_last($modesPayes);
        $resteARembourser = $montantRembourse;
        $remboursements = [
            'montant_rembourse' => $montantRembourse,
            'remboursement_especes' => 0,
            'remboursement_carte' => 0,
            'remboursement_cheque' => 0,
        ];

        foreach ($modesPayes as $mode => $montantMode) {
            $montantModeRembourse = $mode === $dernierMode
                ? $resteARembourser
                : min($resteARembourser, round($montantRembourse * ($montantMode / $totalPaye), 2));
            $remboursements['remboursement_'.$mode] = $montantModeRembourse;
            $resteARembourser = round($resteARembourser - $montantModeRembourse, 2);
        }

        return $remboursements;
    }

    public function attribuerPointsFidelite(): int
    {
        if ($this->statut !== 'payee'
            || (float) $this->montant_paye < (float) $this->montant_net
            || ! $this->client_id
            || $this->loyalty_points_awarded_at) {
            return 0;
        }

        $client = Client::whereKey($this->client_id)->lockForUpdate()->first();

        if (! $client) {
            return 0;
        }

        $points = $client->ajouterPointsPourAchat((float) $this->montant_net);
        $this->forceFill(['loyalty_points_awarded_at' => now()])->save();

        return $points;
    }
}
