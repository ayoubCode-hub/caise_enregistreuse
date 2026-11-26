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
        $tables = [
            'articles',
            'factures',
            'ligne_factures',
            'caisse_sessions',
            'clients',
            'fournisseurs',
            'commandes',
            'commande_articles',
            'audit_logs',
            'terminals',
            'mouvement_caisses',
            'categories',
        ];

        foreach ($tables as $table) {
            if (Schema::hasTable($table)) {
                Schema::table($table, function (Blueprint $tableSchema) use ($table) {
                    if (!Schema::hasColumn($table, 'organization_id')) {
                        $tableSchema->foreignId('organization_id')->nullable()->after('id')->constrained()->onDelete('cascade');
                    }
                });
            }
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        $tables = [
            'articles',
            'factures',
            'ligne_factures',
            'caisse_sessions',
            'clients',
            'fournisseurs',
            'commandes',
            'commande_articles',
            'audit_logs',
            'terminals',
            'mouvement_caisses',
            'categories',
        ];

        foreach ($tables as $table) {
            if (Schema::hasTable($table)) {
                Schema::table($table, function (Blueprint $tableSchema) use ($table) {
                    if (Schema::hasColumn($table, 'organization_id')) {
                        $tableSchema->dropForeign(['organization_id']);
                        $tableSchema->dropColumn('organization_id');
                    }
                });
            }
        }
    }
};
