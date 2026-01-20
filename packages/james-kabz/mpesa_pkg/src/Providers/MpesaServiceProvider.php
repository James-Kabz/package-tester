<?php


namespace JamesKabz\MpesaPkg\Providers;


use Illuminate\Support\ServiceProvider;
use JamesKabz\MpesaPkg\MpesaService;


class MpesaServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        $this->mergeConfigFrom(
            __DIR__ . '/../Config/mpesa.php',
            'mpesa'
        );


        $this->app->singleton(MpesaService::class, function () {
            return new MpesaService();
        });
    }


    public function boot(): void
    {
        $this->publishes([
            __DIR__ . '/../Config/mpesa.php' => config_path('mpesa.php'),
        ], 'mpesa-config');
    }
}
