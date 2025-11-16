<?php

namespace App\Providers;

use Illuminate\Support\Facades\Route;
use Illuminate\Foundation\Support\Providers\RouteServiceProvider as ServiceProvider;

class RouteServiceProvider extends ServiceProvider
{
    /**
     * The path to the "home" route for your application.
     *
     * Laravel Breeze, Fortify, dll akan redirect ke sini setelah login.
     */
    public const HOME = '/dashboard'; // ubah dari '/home' ke '/dashboard'

    /**
     * Define your route model bindings, pattern filters, etc.
     */
    public function boot(): void
    {
        if ($this->app->environment('production')) {
            URL::forceScheme('https');
        }
    }
}
