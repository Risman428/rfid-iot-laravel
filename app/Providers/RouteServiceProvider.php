<?php

namespace App\Providers;

use Illuminate\Foundation\Support\Providers\RouteServiceProvider as ServiceProvider;
use Illuminate\Support\Facades\Route;

class RouteServiceProvider extends ServiceProvider
{
    /**
     * The path to the "home" route for your application.
     *
     * @var string
     */
    public const HOME = '/rfid';

    /**
     * Define your route model bindings, pattern filters, and other route configuration.
     */
    public function boot(): void
    {
        $this->routes(function () {

            // =========================
            // API ROUTES (ESP8266 / IoT)
            // =========================
            Route::middleware('api')
                ->prefix('api')
                ->group(base_path('routes/api.php'));

            // =========================
            // WEB ROUTES (BROWSER)
            // =========================
            Route::middleware('web')
                ->group(base_path('routes/web.php'));
        });
    }
}
