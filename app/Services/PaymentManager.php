<?php

namespace App\Services;

use InvalidArgumentException;

class PaymentManager
{
    private array $gateways = [];

    public function __construct()
    {
        $this->registerBuiltInGateways();
    }

    public function gateway(?string $name = null): PaymentGateway
    {
        $name = $name ?? config('payments.default', 'mtn_momo');

        if (!isset($this->gateways[$name])) {
            throw new InvalidArgumentException("Payment gateway [{$name}] is not registered.");
        }

        return $this->gateways[$name];
    }

    public function register(string $name, PaymentGateway $gateway): void
    {
        $this->gateways[$name] = $gateway;
    }

    public function available(): array
    {
        return array_filter($this->gateways, fn (PaymentGateway $g) => $g->isEnabled());
    }

    private function registerBuiltInGateways(): void
    {
        $configs = config('payments.gateways', []);

        $map = [
            'mtn_momo' => MtnMoMoGateway::class,
            'vodafone_cash' => VodafoneCashGateway::class,
            'airtel_tigo' => AirtelTigoGateway::class,
        ];

        foreach ($map as $name => $class) {
            $cfg = $configs[$name] ?? [];
            if ($cfg['enabled'] ?? false) {
                $this->gateways[$name] = new $class($cfg);
            }
        }
    }
}
