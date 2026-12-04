<?php

namespace App\Providers;

use App\Models\Category;
use App\Services\CartService;
use Illuminate\Support\Facades\View;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        $this->app->singleton(CartService::class);
    }

    public function boot(): void
    {
        View::composer('storefront.*', function ($view) {
            $view->with('cartCount', app(CartService::class)->count());
            $view->with('navCategories', Category::query()
                ->where('is_active', true)
                ->orderBy('sort_order')
                ->get());
            $view->with('isRtl', app()->getLocale() === 'ar');
        });
    }
}
