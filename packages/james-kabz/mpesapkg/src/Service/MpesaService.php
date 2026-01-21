<?php


namespace JamesKabz\MpesaPkg;


use Illuminate\Support\Facades\Http;
use JamesKabz\MpesaPkg\Services\B2CService;


class MpesaService
{
    protected string $consumerKey;
    protected string $consumerSecret;
    protected string $baseUrl;
    protected string $shortCode;
    protected string $passkey;


    public function __construct(protected B2CService $b2c)
    {
        $this->consumerKey = config('mpesa.consumer_key');
        $this->consumerSecret = config('mpesa.consumer_secret');
        $this->baseUrl = config('mpesa.base_url');
        $this->shortCode = config('mpesa.short_code');
        $this->passkey = config('mpesa.passkey');
    }

    public function b2c(): B2CService
    {
        return $this->b2c;
    }


    public function getAccessToken(): string
    {
        $response = Http::withBasicAuth(
            $this->consumerKey,
            $this->consumerSecret
        )->get("{$this->baseUrl}/oauth/v1/generate?grant_type=client_credentials");


        $response->throw();


        return $response->json('access_token');
    }


    public function stkPush(array $payload): array
    {
        $timestamp = now()->format('YmdHis');
        $password = base64_encode($this->shortCode . $this->passkey . $timestamp);


        $token = $this->getAccessToken();


        $response = Http::withToken($token)
            ->post("{$this->baseUrl}/mpesa/stkpush/v1/processrequest", array_merge([
                'BusinessShortCode' => $this->shortCode,
                'Password' => $password,
                'Timestamp' => $timestamp,
                'TransactionType' => 'CustomerPayBillOnline',
            ], $payload));


        $response->throw();


        return $response->json();
    }
}
