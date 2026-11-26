<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('ligne_factures', function (Blueprint $table) {
            $table->decimal('montant_rembourse', 10, 2)->default(0)->after('motif_retour');
            $table->decimal('remboursement_especes', 10, 2)->default(0)->after('montant_rembourse');
            $table->decimal('remboursement_carte', 10, 2)->default(0)->after('remboursement_especes');
            $table->decimal('remboursement_cheque', 10, 2)->default(0)->after('remboursement_carte');
            $table->foreignId('remboursement_caisse_session_id')
                ->nullable()
                ->after('remboursement_cheque')
                ->constrained('caisse_sessions')
                ->nullOnDelete();
        });
    }

    public function down(): void
    {
        Schema::table('ligne_factures', function (Blueprint $table) {
            $table->dropConstrainedForeignId('remboursement_caisse_session_id');
            $table->dropColumn([
                'montant_rembourse',
                'remboursement_especes',
                'remboursement_carte',
                'remboursement_cheque',
            ]);
        });
    }
};
