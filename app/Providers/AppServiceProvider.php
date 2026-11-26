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
        $forwardedHost = (string) request()->header('x-forwarded-host', '');

        if (
            request()->header('x-forwarded-proto') === 'https' ||
            str_contains($forwardedHost, 'devtunnels.ms') ||
            str_contains((string) request()->getHost(), 'devtunnels.ms')
        ) {
            URL::forceScheme('https');
        }
    }
}