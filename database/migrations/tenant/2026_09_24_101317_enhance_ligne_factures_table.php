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
        Schema::table('ligne_factures', function (Blueprint $table) {
            $table->decimal('remise', 10, 2)->default(0)->after('prix_total');
            $table->enum('type_remise', ['pourcentage', 'montant'])->default('montant')->after('remise');
            $table->decimal('prix_tva', 10, 2)->default(0)->after('type_remise');
            $table->decimal('prix_net', 10, 2)->default(0)->after('prix_tva');
            $table->boolean('est_retourne')->default(false)->after('prix_net');
            $table->timestamp('retourne_at')->nullable()->after('est_retourne');
            $table->text('motif_retour')->nullable()->after('retourne_at');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('ligne_factures', function (Blueprint $table) {
            $table->dropColumn([
                'remise', 'type_remise', 'prix_tva', 'prix_net',
                'est_retourne', 'retourne_at', 'motif_retour'
            ]);
        });
    }
};
