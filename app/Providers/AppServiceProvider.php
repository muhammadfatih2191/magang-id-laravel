<?php

namespace App\Providers;

use Illuminate\Support\Facades\URL;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        if (!function_exists('t')) {
            function t(string $key): string
            {
                $locale = app()->getLocale();
                return config("translations.{$locale}.{$key}")
                    ?? config("translations.id.{$key}")
                    ?? $key;
            }
        }
    }

    public function boot(): void
    {
        if (config('app.env') === 'production') {
            URL::forceScheme('https');
        }
    }
}