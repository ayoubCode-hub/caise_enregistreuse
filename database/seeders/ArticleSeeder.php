<?php

namespace Database\Seeders;

use App\Models\Article;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class ArticleSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $articles = [
            [
                'nom' => 'Pain Baguette',
                'description' => 'Pain frais de la journée',
                'prix' => 1.20,
                'quantite_stock' => 50,
                'code_barre' => '1234567890123',
            ],
            [
                'nom' => 'Lait 1L',
                'description' => 'Lait entier UHT',
                'prix' => 1.50,
                'quantite_stock' => 30,
                'code_barre' => '1234567890124',
            ],
            [
                'nom' => 'Beurre 250g',
                'description' => 'Beurre doux',
                'prix' => 2.30,
                'quantite_stock' => 25,
                'code_barre' => '1234567890125',
            ],
            [
                'nom' => 'Oeufs (x12)',
                'description' => 'Oeufs frais',
                'prix' => 3.50,
                'quantite_stock' => 20,
                'code_barre' => '1234567890126',
            ],
            [
                'nom' => 'Jus d\'orange 1L',
                'description' => 'Jus d\'orange 100% pur',
                'prix' => 2.80,
                'quantite_stock' => 15,
                'code_barre' => '1234567890127',
            ],
            [
                'nom' => 'Pommes (kg)',
                'description' => 'Pommes Golden',
                'prix' => 2.50,
                'quantite_stock' => 40,
                'code_barre' => '1234567890128',
            ],
            [
                'nom' => 'Café 250g',
                'description' => 'Café moulu arabica',
                'prix' => 5.90,
                'quantite_stock' => 18,
                'code_barre' => '1234567890129',
            ],
            [
                'nom' => 'Chocolat 100g',
                'description' => 'Chocolat noir 70%',
                'prix' => 2.50,
                'quantite_stock' => 35,
                'code_barre' => '1234567890130',
            ],
        ];

        foreach ($articles as $article) {
            Article::create($article);
        }
    }
}
