<?php

namespace App\Providers;

use Carbon\Carbon;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        //
    }

    public function boot(): void
    {
        // Set PHP default timezone from config
        if (function_exists('date_default_timezone_set')) {
            date_default_timezone_set(config('app.timezone', 'UTC'));
        }

        // Set locale for strftime/translatedFormat
        // Try several locale variants for compatibility
        setlocale(LC_TIME, 'id_ID.UTF-8', 'id_ID', 'id', 'Indonesian');

        // Ensure Carbon uses the application locale
        Carbon::setLocale(config('app.locale', 'en'));
    }
}
