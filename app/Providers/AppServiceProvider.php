<?php

namespace App\Providers;

use App\Models\ResourceCategory;
use App\Support\SiteSettings;
use Illuminate\Support\Facades\URL;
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
        // Cloudflare Flexible terminates HTTPS in front of Nginx (port 80).
        // Force generated URLs (canonical, OG, JSON-LD, sitemap, RSS, redirects)
        // to the public https origin so they never depend on the internal scheme.
        if (config('app.env') === 'production') {
            URL::forceScheme('https');
            URL::forceRootUrl((string) config('app.url'));
        }

        // Composer callbacks run only when a view is rendered, so artisan can
        // bootstrap (and run migrations) before any application table exists.
        View::composer('*', function ($view) {
            $view->with('settings', SiteSettings::safeAll());
        });

        View::composer('layouts.app', function ($view) {
            try {
                $navCategories = ResourceCategory::where('type', 'article')
                    ->orderBy('sort_order')->get(['name', 'slug', 'module']);
            } catch (\Throwable $e) {
                $navCategories = collect();
            }
            $view->with('navCategories', $navCategories);
        });
    }
}
