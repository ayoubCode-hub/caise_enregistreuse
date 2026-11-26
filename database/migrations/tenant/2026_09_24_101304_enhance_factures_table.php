<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::table('factures', function (Blueprint $table) {
            $table->foreignId('user_id')->nullable()->after('id');
            $table->foreign('user_id')->references('id')->on('users')->onDelete('set null');

            $table->foreignId('client_id')->nullable()->after('numero_facture');
            $table->foreign('client_id')->references('id')->on('clients')->onDelete('set null');

            $table->foreignId('caisse_session_id')->nullable()->after('client_id');
            $table->foreign('caisse_session_id')->references('id')->on('caisse_sessions')->onDelete('set null');

            $table->decimal('remise', 10, 2)->default(0)->after('montant_total');
            $table->enum('type_remise', ['pourcentage', 'montant'])->default('montant')->after('remise');
            $table->decimal('montant_tva', 10, 2)->default(0)->after('type_remise');
            $table->decimal('montant_net', 10, 2)->default(0)->after('montant_tva');
            $table->decimal('montant_especes', 10, 2)->default(0)->after('montant_paye');
            $table->decimal('montant_carte', 10, 2)->default(0)->after('montant_especes');
            $table->decimal('montant_cheque', 10, 2)->default(0)->after('montant_carte');
            $table->decimal('monnaie_rendue', 10, 2)->default(0)->after('montant_cheque');
            $table->boolean('est_mise_en_attente')->default(false)->after('notes');
            $table->timestamp('mise_en_attente_at')->nullable()->after('est_mise_en_attente');
            $table->text('motif_annulation')->nullable()->after('mise_en_attente_at');
            $table->foreignId('annule_par')->nullable()->after('motif_annulation');
            $table->foreign('annule_par')->references('id')->on('users')->onDelete('set null');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('factures', function (Blueprint $table) {
            $table->dropForeign(['user_id']);
            $table->dropForeign(['client_id']);
            $table->dropForeign(['caisse_session_id']);
            $table->dropForeign(['annule_par']);
            $table->dropColumn([
                'user_id', 'client_id', 'caisse_session_id', 'remise', 'type_remise',
                'montant_tva', 'montant_net', 'montant_especes', 'montant_carte',
                'montant_cheque', 'monnaie_rendue', 'est_mise_en_attente',
                'mise_en_attente_at', 'motif_annulation', 'annule_par'
            ]);
        });
    }
};
