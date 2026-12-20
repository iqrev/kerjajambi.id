<?php

namespace App\Services\Payment;

use App\Enums\PaymentGateway;
use InvalidArgumentException;

class PaymentManager
{
    public function driver(?string $provider = null): PaymentGatewayInterface
    {
        $resolved = strtolower(trim($provider ?? (string) config('kerjajambi.payment.provider', 'mock')));

        return match ($resolved) {
            PaymentGateway::Midtrans->value => app(MidtransService::class),
            PaymentGateway::Xendit->value => app(XenditService::class),
            PaymentGateway::Tripay->value => app(TripayService::class),
            PaymentGateway::Mock->value => app(MockPaymentService::class),
            default => throw new InvalidArgumentException("Provider pembayaran [{$resolved}] tidak didukung."),
        };
    }

    public function activeGatewayEnum(?string $provider = null): PaymentGateway
    {
        $resolved = strtolower(trim($provider ?? (string) config('kerjajambi.payment.provider', 'mock')));

        return PaymentGateway::tryFrom($resolved)
            ?? throw new InvalidArgumentException("Provider pembayaran [{$resolved}] tidak didukung.");
    }
}
