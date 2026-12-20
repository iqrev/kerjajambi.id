<?php

namespace Database\Factories;

use App\Enums\OrderType;
use App\Enums\PaymentGateway;
use App\Enums\PaymentStatus;
use App\Models\Payment;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;

/**
 * @extends Factory<Payment>
 */
class PaymentFactory extends Factory
{
    public function definition(): array
    {
        return [
            'order_type' => OrderType::EmployerOrder,
            'order_id' => 1,
            'idempotency_key' => Str::uuid()->toString(),
            'gateway' => PaymentGateway::Mock,
            'gateway_reference' => 'MOCK-'.Str::upper(Str::random(10)),
            'payment_method' => 'qris',
            'amount' => 50000,
            'status' => PaymentStatus::Pending,
            'paid_at' => null,
            'expires_at' => now()->addHours(24),
            'callback_payload' => null,
        ];
    }
}
