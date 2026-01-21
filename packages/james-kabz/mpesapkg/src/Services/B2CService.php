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

        // Normalize phone
        $phone = $data['phone'];
        if (str_starts_with($phone, '0')) {
            $phone = '254' . substr($phone, 1);
        }

        // Build payload
        $payload = [
            'InitiatorName' => $config['initiator_name'],
            'SecurityCredential' => $config['security_credential'],
            'CommandID' => $config['command_id'] ?: 'BusinessPayment',
            'Amount' => $data['amount'],
            'PartyA' => $config['short_code'],
            'PartyB' => $phone,
            'Remarks' => $data['remarks'] ?? 'Payment',
            'QueueTimeOutURL' => $config['timeout_url'],
            'ResultURL' => $config['result_url'],
        ];

        // Only include Occasion if not null
        if (!empty($data['occasion'])) {
            $payload['Occasion'] = $data['occasion'];
        }

        // Send request
        $response = $this->client->post('/mpesa/b2c/v3/paymentrequest', $payload);

        // dump the response
        dump($response);

        // Determine status
        $status = isset($response['errorCode']) ? 'failed' : 'sent';

        // Save to DB
        DB::table('mpesa_b2c_requests')->insert([
            'conversation_id' => $response['ConversationID'] ?? null,
            'originator_conversation_id' => $response['OriginatorConversationID'] ?? null,
            'transaction_id' => $response['TransactionID'] ?? null,
            'phone' => $phone,
            'amount' => $data['amount'],
            'status' => $status,
            'request_payload' => json_encode($payload),
            'response_payload' => json_encode($response),
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        return $response;
    }

}
