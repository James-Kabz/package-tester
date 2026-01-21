<?php


namespace JamesKabz\MpesaPkg\Services;


use Illuminate\Support\Facades\Http;
use JamesKabz\MpesaPkg\Services\B2CService;
use RuntimeException;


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

        $this->shortCode = $this->require('credentials.b2c.short_code');
        $this->initiatorName = $this->require('credentials.b2c.initiator_name');
        $this->securityCredential = $this->require('credentials.b2c.security_credential');
        $this->commandId = config('mpesa.credentials.b2c.command_id', 'BusinessPayment');
        $this->timeoutUrl = $this->require('credentials.b2c.timeout_url');
        $this->resultUrl = $this->require('credentials.b2c.result_url');
        $this->passkey = $this->require('credentials.b2c.passkey');
    }

    protected function require(string $key): string
    {
        $value = config("mpesa.$key");

        if (!$value) {
            throw new RuntimeException("Mpesa config [$key] is missing.");
        }

        return (string) $value;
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
