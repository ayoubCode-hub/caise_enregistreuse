<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        $driver = DB::getDriverName();

        if ($driver === 'mysql' || $driver === 'mariadb') {
            DB::statement("ALTER TABLE users MODIFY COLUMN role ENUM('caissier', 'gerant', 'administrateur', 'super_admin', 'superviseur', 'admin_systeme') NOT NULL DEFAULT 'caissier'");
            return;
        }

        Schema::table('users', function (Blueprint $table) {
            $table->string('role')->default('caissier')->change();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        $driver = DB::getDriverName();

        if ($driver === 'mysql' || $driver === 'mariadb') {
            DB::statement("ALTER TABLE users MODIFY COLUMN role ENUM('caissier', 'gerant', 'administrateur') NOT NULL DEFAULT 'caissier'");
            return;
        }

        Schema::table('users', function (Blueprint $table) {
            $table->string('role')->default('caissier')->change();
        });
    }
};
