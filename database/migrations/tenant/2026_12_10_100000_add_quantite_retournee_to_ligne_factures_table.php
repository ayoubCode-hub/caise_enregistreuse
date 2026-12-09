<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('ligne_factures', function (Blueprint $table) {
            $table->unsignedInteger('quantite_retournee')->default(0)->after('quantite');
        });
    }

    public function down(): void
    {
        Schema::table('ligne_factures', function (Blueprint $table) {
            $table->dropColumn('quantite_retournee');
        });
    }
};
