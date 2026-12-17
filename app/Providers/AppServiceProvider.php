<?php

namespace App\Providers;

use App\Models\Category;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\View;
use Illuminate\Support\ServiceProvider;
use Illuminate\View\View as ViewInstance;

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
        View::composer('layouts.navigation', function (ViewInstance $view): void {
            $view->with(
                'navigationCategories',
                Schema::hasTable('categories')
                    ? Category::query()->where('is_active', true)->orderBy('sort_order')->orderBy('id')->get(['name', 'slug'])
                    : collect()
            );
        });
    }
}
