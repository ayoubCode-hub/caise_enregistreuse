<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        if (! Schema::hasTable('caisse_sessions')) {
            return;
        }

        $driver = DB::getDriverName();

        if (in_array($driver, ['mysql', 'mariadb'], true)) {
            $column = DB::selectOne("SHOW COLUMNS FROM caisse_sessions WHERE Field = 'user_id'");

            if (! $column || strtolower($column->Null) === 'yes') {
                return;
            }

            DB::statement('ALTER TABLE caisse_sessions MODIFY COLUMN user_id BIGINT UNSIGNED NULL');

            return;
        }

        if ($driver === 'sqlite') {
            $columns = DB::select("PRAGMA table_info('caisse_sessions')");
            $userIdColumn = collect($columns)->firstWhere('name', 'user_id');

            if (! $userIdColumn || $userIdColumn->notnull === 0) {
                return;
            }

            DB::statement('ALTER TABLE caisse_sessions RENAME TO caisse_sessions_old');

            Schema::create('caisse_sessions', function (Blueprint $table) {
                $table->id();
                $table->foreignId('user_id')->nullable()->constrained()->onDelete('set null');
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

            DB::statement('INSERT INTO caisse_sessions (id, user_id, fond_initial, fond_final, total_ventes, total_especes, total_carte, total_cheque, ecart, statut, ouverture_at, fermeture_at, notes, created_at, updated_at)
                SELECT id, user_id, fond_initial, fond_final, total_ventes, total_especes, total_carte, total_cheque, ecart, statut, ouverture_at, fermeture_at, notes, created_at, updated_at
                FROM caisse_sessions_old');

            DB::statement('DROP TABLE caisse_sessions_old');
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        if (! Schema::hasTable('caisse_sessions')) {
            return;
        }

        $driver = DB::getDriverName();

        if (in_array($driver, ['mysql', 'mariadb'], true)) {
            $column = DB::selectOne("SHOW COLUMNS FROM caisse_sessions WHERE Field = 'user_id'");

            if (! $column || strtolower($column->Null) === 'no') {
                return;
            }

            DB::statement('ALTER TABLE caisse_sessions MODIFY COLUMN user_id BIGINT UNSIGNED NOT NULL');

            return;
        }

        if ($driver === 'sqlite') {
            DB::statement('ALTER TABLE caisse_sessions RENAME TO caisse_sessions_old');

            Schema::create('caisse_sessions', function (Blueprint $table) {
                $table->id();
                $table->foreignId('user_id')->constrained()->onDelete('cascade');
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

            DB::statement('INSERT INTO caisse_sessions (id, user_id, fond_initial, fond_final, total_ventes, total_especes, total_carte, total_cheque, ecart, statut, ouverture_at, fermeture_at, notes, created_at, updated_at)
                SELECT id, user_id, fond_initial, fond_final, total_ventes, total_especes, total_carte, total_cheque, ecart, statut, ouverture_at, fermeture_at, notes, created_at, updated_at
                FROM caisse_sessions_old');

            DB::statement('DROP TABLE caisse_sessions_old');
        }
    }
};
