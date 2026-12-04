<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;
use App\Services\Gateways\Contracts\PaymentGatewayInterface;
use App\Services\Gateways\JuntosSeFazGateway;

class AppServiceProvider extends ServiceProvider
{

    /**
     * Register any application services.
     */
    public function register(): void
    {
        $this->app->bind(
            PaymentGatewayInterface::class,
            JuntosSeFazGateway::class
        );
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        //
    }
}
