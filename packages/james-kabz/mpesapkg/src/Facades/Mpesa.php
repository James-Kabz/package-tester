<?php


namespace JamesKabz\MpesaPkg\Facades;


use Illuminate\Support\Facades\Facade;
use JamesKabz\MpesaPkg\Services\MpesaService;


class Mpesa extends Facade
{
    protected static function getFacadeAccessor(): string
    {
        return MpesaService::class;
    }
}
