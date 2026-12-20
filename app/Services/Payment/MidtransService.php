<?php

namespace App\Services\Payment;

use App\Enums\PaymentStatus;
use App\Models\Payment;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;

class MidtransService implements PaymentGatewayInterface
{
    public function createTransaction(Payment $payment, array $customer, array $meta = []): array
    {
        $serverKey = (string) config('kerjajambi.payment.midtrans.server_key');
        $isProduction = (bool) config('kerjajambi.payment.midtrans.is_production', false);
        $baseUrl = $isProduction
            ? 'https://app.midtrans.com/snap/v1/transactions'
            : 'https://app.sandbox.midtrans.com/snap/v1/transactions';

        $reference = $payment->gateway_reference ?: 'KJ-'.$payment->id;

        if ($serverKey === '') {
            return [
                'gateway_reference' => $reference,
                'payment_url' => null,
                'payment_method' => null,
                'expires_at' => now()->addHours(24),
                'raw' => [],
            ];
        }

        $response = Http::withBasicAuth($serverKey, '')
            ->timeout(20)
            ->acceptJson()
            ->post($baseUrl, [
                'transaction_details' => [
                    'order_id' => $reference,
                    'gross_amount' => (int) $payment->amount,
                ],
                'customer_details' => [
                    'first_name' => (string) ($customer['name'] ?? 'Pelanggan'),
                    'email' => (string) ($customer['email'] ?? ''),
                    'phone' => (string) ($customer['phone'] ?? ''),
                ],
            ]);

        $data = $response->successful() ? ($response->json() ?? []) : [];

        return [
            'gateway_reference' => $reference,
            'payment_url' => $data['redirect_url'] ?? null,
            'payment_method' => null,
            'expires_at' => now()->addHours(24),
            'raw' => is_array($data) ? $data : [],
        ];
    }

    public function verifyWebhookSignature(Request $request): bool
    {
        $serverKey = (string) config('kerjajambi.payment.midtrans.server_key');
        if ($serverKey === '') {
            return false;
        }

        $orderId = (string) $request->input('order_id', '');
        $statusCode = (string) $request->input('status_code', '');
        $grossAmount = (string) $request->input('gross_amount', '');
        $signatureKey = (string) $request->input('signature_key', '');

        if ($orderId === '' || $statusCode === '' || $grossAmount === '' || $signatureKey === '') {
            return false;
        }

        $expected = hash('sha512', $orderId.$statusCode.$grossAmount.$serverKey);

        return hash_equals($expected, $signatureKey);
    }

    public function parseWebhookPayload(Request $request): array
    {
        $txStatus = strtolower((string) $request->input('transaction_status', ''));
        $fraudStatus = strtolower((string) $request->input('fraud_status', 'accept'));

        $status = match ($txStatus) {
            'settlement' => PaymentStatus::Paid,
            'capture' => $fraudStatus === 'accept' ? PaymentStatus::Paid : PaymentStatus::Pending,
            'expire' => PaymentStatus::Expired,
            'deny', 'cancel', 'failure' => PaymentStatus::Failed,
            'refund', 'partial_refund' => PaymentStatus::Refunded,
            default => PaymentStatus::Pending,
        };

        return [
            'gateway_reference' => (string) $request->input('order_id', ''),
            'status' => $status,
            'amount' => (int) round((float) $request->input('gross_amount', 0)),
            'payment_method' => $request->filled('payment_type') ? (string) $request->input('payment_type') : null,
            'filtered_payload' => $request->only([
                'order_id',
                'transaction_id',
                'transaction_status',
                'fraud_status',
                'payment_type',
                'gross_amount',
                'status_code',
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
