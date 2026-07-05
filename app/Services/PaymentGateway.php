<?php

namespace App\Services;

abstract class PaymentGateway
{
    protected string $name;
    protected array $config;
    protected string $currency;

    public function __construct(array $config)
    {
        $this->config = $config;
        $this->currency = config('payments.currency', 'GHS');
    }

    abstract public function requestPayment(float $amount, string $phone, string $reference, array $metadata = []): array;

    abstract public function verifyPayment(string $transactionId): array;

    abstract public function processCallback(array $payload): array;

    public function name(): string
    {
        return $this->name;
    }

    public function isEnabled(): bool
    {
        return $this->config['enabled'] ?? false;
    }

    protected function generateTransactionId(): string
    {
        return strtoupper(substr($this->name, 0, 3)) . '-' . now()->format('YmdHis') . '-' . strtoupper(substr(uniqid(), -6));
    }
}
