<?php

namespace App\Providers;

use App\Models\Category;
use App\Models\Product;
use App\Models\Slide;
use Illuminate\Support\ServiceProvider;
use Illuminate\Support\Facades\View;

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
   public function boot()
{
    View::composer('layouts.app', function ($view) {
        $view->with([
            'slides'    => Slide::all(),
            // remove or replace this line:
            // 'sproducts' => Product::someScope()->get(),
            'fproducts' => Product::where('featured', 1)->get(),
        ]);
    });
}
}