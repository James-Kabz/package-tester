<?php


namespace JamesKabz\MpesaPkg\Providers;


use Illuminate\Support\ServiceProvider;
use JamesKabz\MpesaPkg\Clients\MpesaHttpClient;
use JamesKabz\MpesaPkg\Services\B2CService;
use JamesKabz\MpesaPkg\Services\MpesaService;


class MpesaServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        $this->mergeConfigFrom(
            __DIR__ . '/../Config/mpesa.php',
            'mpesa'
        );


        $this->app->singleton(
            MpesaService::class,
            fn($app) =>
            new MpesaService($app->make(B2CService::class))
        );

        $this->app->singleton(
            B2CService::class,
            fn($app) =>
            new B2CService($app->make(MpesaHttpClient::class))
        );

        $this->app->singleton(MpesaHttpClient::class, fn() => new MpesaHttpClient());
    }


    public function boot(): void
    {
        $this->publishes([
            __DIR__ . '/../Config/mpesa.php' => config_path('mpesa.php'),
        ], 'mpesa-config');

        $this->loadMigrationsFrom(__DIR__ . '/../../database/migrations');

        $this->loadRoutesFrom(__DIR__ . '/../routes/mpesa.php');
    }
}
