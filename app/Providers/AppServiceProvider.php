<?php

namespace App\Providers;

use App\Models\Article;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\View;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        //
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        if ($this->app->environment('testing')) {
            $this->loadMigrationsFrom(database_path('migrations/tenant'));
        }

        View::composer('layouts.app', function ($view) {
            if (! auth()->check()) {
                return;
            }

            if (auth()->user()->isPlatformAdministrator() && ! Schema::hasTable('articles')) {
                $view->with([
                    'lowStockCount' => 0,
                    'lowStockArticles' => collect(),
                ]);

                return;
            }

            $view->with([
                'lowStockCount' => Article::stockFaible()->count(),
                'lowStockArticles' => Article::stockFaible()
                    ->orderBy('quantite_stock')
                    ->limit(8)
                    ->get(['id', 'nom', 'quantite_stock', 'stock_minimum']),
            ]);
        });
    }
}
