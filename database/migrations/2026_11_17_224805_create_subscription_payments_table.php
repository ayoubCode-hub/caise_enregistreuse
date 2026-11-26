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
        Schema::create('subscription_payments', function (Blueprint $table) {
            $table->id();
            $table->foreignId('organization_id')->constrained('organizations')->onDelete('cascade');
            $table->string('reference')->unique();
            $table->enum('plan', ['trial', 'starter', 'pro', 'enterprise']);
            $table->decimal('amount', 10, 2);
            $table->string('currency', 10)->default('MAD');
            $table->string('payment_method')->default('carte'); // carte, virement, especes, cheque
            $table->enum('status', ['completed', 'pending', 'failed', 'refunded'])->default('completed');
            $table->integer('duration_months')->default(1);
            $table->date('period_start');
            $table->date('period_end');
            $table->text('notes')->nullable();
            $table->foreignId('created_by_user_id')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('subscription_payments');
    }
};
