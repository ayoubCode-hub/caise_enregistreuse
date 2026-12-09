<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('caisse_sessions', function (Blueprint $table) {
            $table->string('motif_ecart', 500)->nullable()->after('ecart');
        });
    }

    public function down(): void
    {
        Schema::table('caisse_sessions', function (Blueprint $table) {
            $table->dropColumn('motif_ecart');
        });
    }
};
