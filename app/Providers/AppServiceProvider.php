<?php

declare(strict_types=1);

namespace App\Providers;

use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\URL;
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
        // Prevent MySQL/MariaDB 1071 "Specified key was too long" errors on shared hosting
        Schema::defaultStringLength(191);

        // Enforce HTTPS URL generation whenever APP_URL uses https:// (e.g. behind Anymhost/Cloudflare proxy)
        if (str_starts_with((string) config('app.url'), 'https://')) {
            URL::forceScheme('https');
        }
    }
}
