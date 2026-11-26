<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('categories', function (Blueprint $table) {
            $table->id();
            $table->string('nom', 100)->unique();
            $table->timestamps();
        });

        $existingCategories = DB::table('articles')
            ->whereNotNull('categorie')
            ->distinct()
            ->pluck('categorie');

        foreach ($existingCategories as $category) {
            $name = trim($category);
            if ($name !== '') {
                DB::table('categories')->insertOrIgnore([
                    'nom' => $name,
                    'created_at' => now(),
                    'updated_at' => now(),
                ]);
            }
        }
    }

    public function down(): void
    {
        Schema::dropIfExists('categories');
    }
};
