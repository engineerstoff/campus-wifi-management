<?php

namespace App\Services;

use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

class MtnMoMoGateway extends PaymentGateway
{
    protected string $name = 'mtn_momo';

    public function requestPayment(float $amount, string $phone, string $reference, array $metadata = []): array
    {
        $transactionId = $this->generateTransactionId();

        try {
            $token = $this->getAccessToken();
            $response = Http::withToken($token)
                ->withHeaders([
                    'X-Reference-Id' => $transactionId,
                    'X-Target-Environment' => $this->config['environment'],
                ])
                ->post("{$this->config['api_base_url']}/collection/v1_0/requesttopay", [
                    'amount' => $amount,
                    'currency' => $this->currency,
                    'externalId' => $reference,
                    'payer' => [
                        'partyIdType' => 'MSISDN',
                        'partyId' => ltrim($phone, '+'),
                    ],
                    'payerMessage' => "Payment for WiFi - {$reference}",
                    'payeeNote' => 'University WiFi Payment',
                ]);

            if ($response->successful()) {
                return [
                    'success' => true,
                    'transaction_id' => $transactionId,
                    'reference' => $reference,
                    'message' => 'Payment request submitted. Check your phone to confirm.',
                ];
            }

            Log::error('MTN MoMo payment request failed', [
                'response' => $response->body(),
                'reference' => $reference,
            ]);

            return [
                'success' => false,
                'transaction_id' => $transactionId,
                'message' => 'Payment request failed. Please try again.',
            ];
        } catch (\Exception $e) {
            Log::error('MTN MoMo exception: ' . $e->getMessage());
            return [
                'success' => false,
                'transaction_id' => $transactionId,
                'message' => 'Service unavailable. Please try later.',
            ];
        }
    }

    public function verifyPayment(string $transactionId): array
    {
        try {
            $token = $this->getAccessToken();
            $response = Http::withToken($token)
                ->withHeaders(['X-Target-Environment' => $this->config['environment']])
                ->get("{$this->config['api_base_url']}/collection/v1_0/requesttopay/{$transactionId}");

            if ($response->successful()) {
                $status = $response->json('status');
                return [
                    'success' => $status === 'SUCCESSFUL',
                    'status' => $status,
                    'data' => $response->json(),
                ];
            }

            return ['success' => false, 'status' => 'FAILED', 'data' => []];
        } catch (\Exception $e) {
            return ['success' => false, 'status' => 'ERROR', 'data' => []];
        }
    }

    public function processCallback(array $payload): array
    {
        $transactionId = $payload['id'] ?? $payload['transactionId'] ?? null;
        $status = $payload['status'] ?? 'FAILED';

        return [
            'success' => $status === 'SUCCESSFUL',
            'transaction_id' => $transactionId,
            'status' => $status,
            'reference' => $payload['externalId'] ?? null,
            'amount' => $payload['amount'] ?? null,
            'phone' => $payload['payer']['partyId'] ?? null,
        ];
    }

    private function getAccessToken(): string
    {
        $response = Http::withBasicAuth(
            $this->config['api_user'],
            $this->config['api_key']
        )->post("{$this->config['api_base_url']}/collection/token/");

        return $response->json('access_token', '');
    }
}
