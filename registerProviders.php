<?php

use Illuminate\Foundation\Application;

return function (Application $app) {
    $providers = [
        App\Providers\AppServiceProvider::class,
        App\Providers\AuthServiceProvider::class,
        App\Providers\EventServiceProvider::class,
        App\Providers\RouteServiceProvider::class,
        // Add custom providers here
    ];

    foreach ($providers as $provider) {
        $app->register($provider);
    }
};
