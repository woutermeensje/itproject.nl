<?php

namespace App\Providers;

use Illuminate\Pagination\Paginator;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\URL;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        //
    }

    public function boot(): void
    {
        Carbon::setLocale('nl');

        // In productie altijd URL's op basis van APP_URL (https://cablemanagement.nl):
        // canonical, sitemap, og:url en schema wijzen dan nooit naar een andere variant van het domein.
        if ($this->app->isProduction() && config('app.url')) {
            URL::forceRootUrl(config('app.url'));
            if (str_starts_with(config('app.url'), 'https://')) {
                URL::forceScheme('https');
            }
        }

        // Paginalinks in WordPress-stijl: /shop/?page=2 (met slash), zodat er geen extra redirect nodig is.
        Paginator::currentPathResolver(fn () => rtrim(url()->current(), '/').'/');
    }
}
