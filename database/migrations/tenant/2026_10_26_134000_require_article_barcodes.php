<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        $articlesWithoutBarcode = DB::table('articles')
            ->whereNull('code_barre')
            ->orWhere('code_barre', '')
            ->select('id')
            ->get();

        foreach ($articlesWithoutBarcode as $article) {
            $barcode = 'AUTO-'.$article->id;
            $suffix = 1;
            while (DB::table('articles')->where('code_barre', $barcode)->exists()) {
                $barcode = 'AUTO-'.$article->id.'-'.$suffix++;
            }

            DB::table('articles')
                ->where('id', $article->id)
                ->update(['code_barre' => $barcode]);
        }

        Schema::table('articles', function (Blueprint $table) {
            $table->string('code_barre')->nullable(false)->change();
        });
    }

    public function down(): void
    {
        Schema::table('articles', function (Blueprint $table) {
            $table->string('code_barre')->nullable()->change();
        });
    }
};
