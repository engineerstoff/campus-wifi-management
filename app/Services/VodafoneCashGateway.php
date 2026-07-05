<?php

namespace App\Services;

use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

class VodafoneCashGateway extends PaymentGateway
{
    protected string $name = 'vodafone_cash';

    public function requestPayment(float $amount, string $phone, string $reference, array $metadata = []): array
    {
        $transactionId = $this->generateTransactionId();

        try {
            $token = $this->getAccessToken();
            $response = Http::withToken($token)
                ->post("{$this->config['api_base_url']}/merchant/payment", [
                    'merchant_id' => $this->config['merchant_id'],
                    'transaction_id' => $transactionId,
                    'amount' => $amount,
                    'currency' => $this->currency,
                    'customer_msisdn' => ltrim($phone, '+'),
                    'description' => "WiFi Payment - {$reference}",
                    'callback_url' => $this->config['callback_url'],
                ]);

            if ($response->successful()) {
                return [
                    'success' => true,
                    'transaction_id' => $transactionId,
                    'reference' => $reference,
                    'message' => 'Vodafone Cash payment initiated. Check your phone.',
                ];
            }

            Log::error('Vodafone Cash payment failed', ['response' => $response->body()]);
            return ['success' => false, 'transaction_id' => $transactionId, 'message' => 'Payment failed.'];
        } catch (\Exception $e) {
            Log::error('Vodafone Cash exception: ' . $e->getMessage());
            return ['success' => false, 'transaction_id' => $transactionId, 'message' => 'Service unavailable.'];
        }
    }

    public function verifyPayment(string $transactionId): array
    {
        try {
            $token = $this->getAccessToken();
            $response = Http::withToken($token)
                ->get("{$this->config['api_base_url']}/merchant/payment/status/{$transactionId}");

            if ($response->successful()) {
                return [
                    'success' => ($response->json('status') === 'SUCCESS'),
                    'status' => $response->json('status'),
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
        return [
            'success' => ($payload['status'] ?? '') === 'SUCCESS',
            'transaction_id' => $payload['transaction_id'] ?? null,
            'status' => $payload['status'] ?? 'FAILED',
            'reference' => $payload['external_reference'] ?? null,
            'amount' => $payload['amount'] ?? null,
            'phone' => $payload['customer_msisdn'] ?? null,
        ];
    }

    private function getAccessToken(): string
    {
        $response = Http::withHeaders([
            'api-key' => $this->config['api_key'],
            'api-secret' => $this->config['api_secret'],
        ])->post("{$this->config['api_base_url']}/auth/token");

        return $response->json('access_token', '');
    }
}
