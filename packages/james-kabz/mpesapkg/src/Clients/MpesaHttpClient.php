<?php

namespace JamesKabz\MpesaPkg\Clients;

use Illuminate\Support\Facades\Http;
use JamesKabz\MpesaPkg\Services\MpesaService;

class MpesaHttpClient
{
    public function post(string $endpoint, array $payload): array
    {
        $token = app(MpesaService::class)->getAccessToken();

        // Remove null values
        $payload = array_filter($payload, fn($v) => !is_null($v));

        $response = Http::withToken($token)
            ->withHeaders(['Content-Type' => 'application/json'])
            ->post(config('mpesa.base_url') . $endpoint, $payload);

        return $response->json();
    }

}
