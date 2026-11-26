<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        DB::table('factures')
            ->where('statut', 'payee')
            ->whereNotNull('client_id')
            ->whereNull('loyalty_points_awarded_at')
            ->whereColumn('montant_paye', '>=', 'montant_net')
            ->update([
                'loyalty_points_awarded_at' => DB::raw('COALESCE(updated_at, created_at, CURRENT_TIMESTAMP)'),
            ]);
    }

    public function down(): void
    {
        // Historical award markers must not be removed when rolling back.
    }
};
