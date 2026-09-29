<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        if (! Schema::hasTable('factures')) {
            return;
        }

        $updates = [
            'montant_total' => 0,
            'montant_paye' => 0,
            'remise' => 0,
            'montant_tva' => 0,
            'montant_net' => 0,
            'montant_especes' => 0,
            'montant_carte' => 0,
            'montant_cheque' => 0,
            'monnaie_rendue' => 0,
        ];

        foreach ($updates as $column => $value) {
            DB::table('factures')
                ->whereNull($column)
                ->update([$column => $value]);
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        // Intentionally left blank: this is a data safety migration.
    }
};
