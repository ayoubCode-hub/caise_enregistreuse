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
        Schema::create('organizations', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->string('slug')->unique();
            $table->string('email')->unique();
            $table->string('phone')->nullable();
            $table->string('address')->nullable();
            $table->string('city')->nullable();
            $table->string('country')->default('Maroc');
            $table->string('domain')->unique()->nullable();
            $table->enum('plan', ['trial', 'starter', 'pro', 'enterprise'])->default('trial');
            $table->date('trial_ends_at')->nullable();
            $table->date('subscription_ends_at')->nullable();
            $table->enum('status', ['pending', 'active', 'suspended', 'cancelled', 'rejected'])->default('pending');
            $table->integer('max_users')->default(2);
            $table->integer('max_terminals')->default(1);
            $table->integer('current_users')->default(0);
            $table->integer('current_terminals')->default(0);
            $table->boolean('is_super_admin')->default(false);
            $table->string('logo_path')->nullable();
            $table->string('primary_color')->default('#3b82f6');
            $table->text('settings')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('organizations');
    }
};
