<?php

namespace App\Providers;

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
        // Generate https:// links in production (no redirects)
        if ($this->app->environment('production')) {
            URL::forceScheme('https');
        }
    }
}