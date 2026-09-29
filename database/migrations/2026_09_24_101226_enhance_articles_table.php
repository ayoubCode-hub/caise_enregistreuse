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
        Schema::table('articles', function (Blueprint $table) {
            $table->string('categorie')->nullable()->after('description');
            $table->decimal('prix_achat', 10, 2)->nullable()->after('prix');
            $table->decimal('taux_tva', 5, 2)->default(20.00)->after('prix_achat');
            $table->integer('stock_minimum')->default(5)->after('quantite_stock');
            $table->boolean('is_actif')->default(true)->after('code_barre');
            $table->string('image')->nullable()->after('is_actif');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('articles', function (Blueprint $table) {
            $table->dropColumn(['categorie', 'prix_achat', 'taux_tva', 'stock_minimum', 'is_actif', 'image']);
        });
    }
};
