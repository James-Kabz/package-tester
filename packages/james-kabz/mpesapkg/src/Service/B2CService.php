<?php

namespace JamesKabz\MpesaPkg\Services;

use Illuminate\Support\Facades\DB;
use JamesKabz\MpesaPkg\Clients\MpesaHttpClient;

class B2CService
{
    public function __construct(
        protected MpesaHttpClient $client
    ) {
    }

    public function send(array $data): array
    {
        $config = config('mpesa.credentials.b2c');

        $payload = [
            'InitiatorName' => $config['initiator_name'],
            'SecurityCredential' => $config['security_credential'],
            'CommandID' => $config['command_id'],
            'Amount' => $data['amount'],
            'PartyA' => $config['short_code'],
            'PartyB' => $data['phone'],
            'Remarks' => $data['remarks'] ?? 'Payment',
            'QueueTimeOutURL' => $config['timeout_url'],
            'ResultURL' => $config['result_url'],
            'Occasion' => $data['occasion'] ?? null,
        ];

        $response = $this->client->post('/mpesa/b2c/v1/paymentrequest', $payload);

        DB::table('mpesa_b2c_requests')->insert([
            'conversation_id' => $response['ConversationID'] ?? null,
            'originator_conversation_id' => $response['OriginatorConversationID'] ?? null,
            'transaction_id' => $response['TransactionID'] ?? null,
            'phone' => $data['phone'],
            'amount' => $data['amount'],
            'status' => 'sent',
            'request_payload' => json_encode($payload),
            'response_payload' => json_encode($response),
            'created_at' => now(),
            'updated_at' => now(),
        ]);


        return $response;

    }
}
