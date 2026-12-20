<?php

namespace App\Services\Payment;

use App\Enums\PaymentStatus;
use App\Models\Payment;
use Illuminate\Http\Request;

class MockPaymentService implements PaymentGatewayInterface
{
    public function createTransaction(Payment $payment, array $customer, array $meta = []): array
    {
        $reference = $payment->gateway_reference ?: 'MOCK-'.$payment->id;

        return [
            'gateway_reference' => $reference,
            'payment_url' => $meta['fallback_url'] ?? null,
            'payment_method' => 'qris_mock',
            'expires_at' => $payment->expires_at ?? now()->addHours(24),
            'raw' => [
                'mock' => true,
                'reference' => $reference,
            ],
        ];
    }

    public function verifyWebhookSignature(Request $request): bool
    {
        $incoming = (string) $request->header('X-Mock-Signature', '');
        if ($incoming === '') {
            return false;
        }

        $expected = hash_hmac('sha256', (string) $request->getContent(), (string) config('app.key'));

        return hash_equals($expected, $incoming);
    }

    public function parseWebhookPayload(Request $request): array
    {
        $rawStatus = strtolower((string) $request->input('status', 'pending'));

        $status = match ($rawStatus) {
            'paid', 'settlement' => PaymentStatus::Paid,
            'expired' => PaymentStatus::Expired,
            'failed' => PaymentStatus::Failed,
            'refunded' => PaymentStatus::Refunded,
            default => PaymentStatus::Pending,
        };

        return [
            'gateway_reference' => (string) $request->input('gateway_reference', ''),
            'status' => $status,
            'amount' => (int) $request->input('amount', 0),
            'payment_method' => $request->filled('payment_method') ? (string) $request->input('payment_method') : 'qris_mock',
            'filtered_payload' => $request->only([
                'gateway_reference',
                'status',
                'amount',
                'payment_method',
            ]),
        ];
    }

    public function checkTransactionStatus(Payment $payment): ?PaymentStatus
    {
        if ($payment->expires_at !== null && $payment->expires_at->isPast()) {
            return PaymentStatus::Expired;
        }

        return null;
    }
}
