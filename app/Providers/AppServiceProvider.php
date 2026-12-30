<?php

namespace App\Providers;

use App\Models\ResourceCategory;
use App\Support\SiteSettings;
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
        View::share('settings', SiteSettings::all());
        View::composer('layouts.app', function ($view) {
            $navCategories = ResourceCategory::where('type', 'article')
                ->orderBy('sort_order')->get(['name', 'slug', 'module']);
            $view->with('navCategories', $navCategories);
        });
    }
}
