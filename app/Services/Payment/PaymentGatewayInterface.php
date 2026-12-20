<?php

namespace App\Services\Payment;

use App\Enums\PaymentStatus;
use App\Models\Payment;
use Carbon\CarbonInterface;
use Illuminate\Http\Request;

interface PaymentGatewayInterface
{
    /**
     * Create a payment transaction on the provider.
     *
     * @param  array<string, mixed>  $customer
     * @param  array<string, mixed>  $meta
     * @return array{
     *     gateway_reference: string,
     *     payment_url: ?string,
     *     payment_method: ?string,
     *     expires_at: ?CarbonInterface,
     *     raw: array<string, mixed>
     * }
     */
    public function createTransaction(Payment $payment, array $customer, array $meta = []): array;

    /**
     * Cryptographically verify incoming webhook request signature.
     */
    public function verifyWebhookSignature(Request $request): bool;

    /**
     * Normalize incoming webhook payload into standard fields.
     *
     * @return array{
     *     gateway_reference: string,
     *     status: PaymentStatus,
     *     amount: int,
     *     payment_method: ?string,
     *     filtered_payload: array<string, mixed>
     * }
     */
    public function parseWebhookPayload(Request $request): array;

    /**
     * Query current transaction status from gateway when checking pending payments.
     */
    public function checkTransactionStatus(Payment $payment): ?PaymentStatus;
}
