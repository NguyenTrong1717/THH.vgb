<?php

namespace App\Providers;

use App\Http\View\Composers\HeaderComposer;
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
        View::composer('layouts.partials.header', HeaderComposer::class);

        View::composer('layouts.partials.footer', function ($view) {
            $categories = \App\Models\Category::withCount('products')
                ->orderBy('products_count', 'desc')
                ->take(5)
                ->get();
            $view->with('footerCategories', $categories);
        });
    }
}
