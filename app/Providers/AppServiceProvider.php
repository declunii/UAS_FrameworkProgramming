<?php

namespace App\Providers;

use App\Models\Category;
use Illuminate\Support\Facades\View;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        //
    }

    public function boot(): void
    {
        // Zona waktu Sulawesi Utara (WITA)
        config(['app.timezone' => 'Asia/Makassar']);
        date_default_timezone_set('Asia/Makassar');

        // Data kategori untuk menu navigasi
        View::composer('layouts.front', function ($view) {
            $view->with('navCategories', Category::orderBy('name')->get());
        });
    }
}
