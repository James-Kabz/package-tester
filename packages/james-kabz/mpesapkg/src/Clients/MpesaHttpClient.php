<?php

namespace JamesKabz\MpesaPkg\Clients;

use Illuminate\Support\Facades\Http;

class MpesaHttpClient
{
    public function post(string $endpoint, array $payload): array
    {
        $token = app(\JamesKabz\MpesaPkg\MpesaService::class)->getAccessToken();

        $response = Http::withToken($token)
            ->post(config('mpesa.base_url') . $endpoint, $payload);

        $response->throw();

        return $response->json();
    }
}
