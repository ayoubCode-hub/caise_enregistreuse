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
        'motif_ecart',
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

    public function montantEspecesAttendu(): float
    {
        $totalEntrees = $this->mouvements()->where('type_mouvement', 'entree')->sum('montant');
        $totalSorties = $this->mouvements()->where('type_mouvement', 'sortie')->sum('montant');

        return (float) $this->fond_initial + (float) $this->total_especes + (float) $totalEntrees - (float) $totalSorties;
    }

    public function fermer($fondFinal, ?string $motifEcart = null)
    {
        $expectedCash = $this->montantEspecesAttendu();
        $ecart = $fondFinal - $expectedCash;

        $this->update([
            'fond_final' => $fondFinal,
            'ecart' => $ecart,
            'motif_ecart' => $motifEcart,
            'statut' => 'fermee',
            'fermeture_at' => now(),
        ]);
    }

    public function calculerTotals()
    {
        $factures = $this->factures()
            ->where('statut', 'payee')
            ->get();
        $remboursements = LigneFacture::where('remboursement_caisse_session_id', $this->id)
            ->selectRaw('COALESCE(SUM(montant_rembourse), 0) as montant_total')
            ->selectRaw('COALESCE(SUM(remboursement_especes), 0) as montant_especes')
            ->selectRaw('COALESCE(SUM(remboursement_carte), 0) as montant_carte')
            ->selectRaw('COALESCE(SUM(remboursement_cheque), 0) as montant_cheque')
            ->first();

        $this->update([
            'total_ventes' => $factures->sum('montant_net') - (float) $remboursements->montant_total,
            'total_especes' => $factures->sum('montant_especes') - (float) $remboursements->montant_especes,
            'total_carte' => $factures->sum('montant_carte') - (float) $remboursements->montant_carte,
            'total_cheque' => $factures->sum('montant_cheque') - (float) $remboursements->montant_cheque,
        ]);
    }
}
