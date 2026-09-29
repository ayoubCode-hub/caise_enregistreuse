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
        Schema::create('caisse_sessions', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->nullable();
            $table->foreign('user_id')->references('id')->on('users')->onDelete('set null');
            $table->decimal('fond_initial', 10, 2)->default(0);
            $table->decimal('fond_final', 10, 2)->nullable();
            $table->decimal('total_ventes', 10, 2)->default(0);
            $table->decimal('total_especes', 10, 2)->default(0);
            $table->decimal('total_carte', 10, 2)->default(0);
            $table->decimal('total_cheque', 10, 2)->default(0);
            $table->decimal('ecart', 10, 2)->nullable();
            $table->enum('statut', ['ouverte', 'fermee'])->default('ouverte');
            $table->timestamp('ouverture_at')->useCurrent();
            $table->timestamp('fermeture_at')->nullable();
            $table->text('notes')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('caisse_sessions');
    }
};
