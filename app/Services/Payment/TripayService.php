<?php

namespace App\Services\Payment;

use App\Enums\PaymentStatus;
use App\Models\Payment;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;

class TripayService implements PaymentGatewayInterface
{
    public function createTransaction(Payment $payment, array $customer, array $meta = []): array
    {
        $apiKey = (string) config('kerjajambi.payment.tripay.api_key');
        $privateKey = (string) config('kerjajambi.payment.tripay.private_key');
        $merchantCode = (string) config('kerjajambi.payment.tripay.merchant_code');
        $isProduction = (bool) config('kerjajambi.payment.tripay.is_production', false);

        $reference = $payment->gateway_reference ?: 'KJ-'.$payment->id;

        if ($apiKey === '' || $privateKey === '' || $merchantCode === '') {
            return [
                'gateway_reference' => $reference,
                'payment_url' => null,
                'payment_method' => null,
                'expires_at' => now()->addHours(24),
                'raw' => [],
            ];
        }

        $baseUrl = $isProduction
            ? 'https://tripay.co.id/api/transaction/create'
            : 'https://tripay.co.id/api-sandbox/transaction/create';

        $signature = hash_hmac('sha256', $merchantCode.$reference.(int) $payment->amount, $privateKey);

        $response = Http::withToken($apiKey)
            ->timeout(20)
            ->acceptJson()
            ->post($baseUrl, [
                'method' => (string) ($meta['payment_method'] ?? 'QRIS'),
                'merchant_ref' => $reference,
                'amount' => (int) $payment->amount,
                'customer_name' => (string) ($customer['name'] ?? 'Pelanggan'),
                'customer_email' => (string) ($customer['email'] ?? ''),
                'customer_phone' => (string) ($customer['phone'] ?? ''),
                'signature' => $signature,
            ]);

        $data = $response->successful() ? ($response->json('data') ?? []) : [];

        return [
            'gateway_reference' => $reference,
            'payment_url' => $data['checkout_url'] ?? null,
            'payment_method' => $data['payment_method'] ?? null,
            'expires_at' => now()->addHours(24),
            'raw' => is_array($data) ? $data : [],
        ];
    }

    public function verifyWebhookSignature(Request $request): bool
    {
        $privateKey = (string) config('kerjajambi.payment.tripay.private_key');
        if ($privateKey === '') {
            return false;
        }

        $incoming = (string) $request->header('X-Callback-Signature', '');
        if ($incoming === '') {
            return false;
        }

        $expected = hash_hmac('sha256', (string) $request->getContent(), $privateKey);

        return hash_equals($expected, $incoming);
    }

    public function parseWebhookPayload(Request $request): array
    {
        $rawStatus = strtoupper((string) $request->input('status', ''));

        $status = match ($rawStatus) {
            'PAID' => PaymentStatus::Paid,
            'EXPIRED' => PaymentStatus::Expired,
            'FAILED' => PaymentStatus::Failed,
            'REFUND' => PaymentStatus::Refunded,
            default => PaymentStatus::Pending,
        };

        return [
            'gateway_reference' => (string) $request->input('merchant_ref', ''),
            'status' => $status,
            'amount' => (int) round((float) $request->input('total_amount', $request->input('amount', 0))),
            'payment_method' => $request->filled('payment_method') ? (string) $request->input('payment_method') : null,
            'filtered_payload' => $request->only([
                'reference',
                'merchant_ref',
                'payment_method',
                'payment_method_code',
                'total_amount',
                'status',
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
