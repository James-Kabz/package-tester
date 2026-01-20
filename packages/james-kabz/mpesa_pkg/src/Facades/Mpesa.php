<?php


namespace JamesKabz\MpesaPkg\Facades;


use Illuminate\Support\Facades\Facade;


class Mpesa extends Facade
{
    protected static function getFacadeAccessor(): string
    {
        return \JamesKabz\MpesaPkg\MpesaService::class;
    }
}
