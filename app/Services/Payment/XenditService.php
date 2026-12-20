<?php

namespace App\Services\Payment;

use App\Enums\PaymentStatus;
use App\Models\Payment;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;

class XenditService implements PaymentGatewayInterface
{
    public function createTransaction(Payment $payment, array $customer, array $meta = []): array
    {
        $secretKey = (string) config('kerjajambi.payment.xendit.secret_key');
        $reference = $payment->gateway_reference ?: 'KJ-'.$payment->id;

        if ($secretKey === '') {
            return [
                'gateway_reference' => $reference,
                'payment_url' => null,
                'payment_method' => null,
                'expires_at' => now()->addHours(24),
                'raw' => [],
            ];
        }

        $response = Http::withBasicAuth($secretKey, '')
            ->timeout(20)
            ->acceptJson()
            ->post('https://api.xendit.co/v2/invoices', [
                'external_id' => $reference,
                'amount' => (int) $payment->amount,
                'payer_email' => (string) ($customer['email'] ?? ''),
                'description' => (string) ($meta['description'] ?? 'Pembayaran KerjaJambi'),
                'currency' => 'IDR',
            ]);

        $data = $response->successful() ? ($response->json() ?? []) : [];

        return [
            'gateway_reference' => $reference,
            'payment_url' => $data['invoice_url'] ?? null,
            'payment_method' => null,
            'expires_at' => now()->addHours(24),
            'raw' => is_array($data) ? $data : [],
        ];
    }

    public function verifyWebhookSignature(Request $request): bool
    {
        $token = (string) config('kerjajambi.payment.xendit.callback_token');
        if ($token === '') {
            return false;
        }

        $incoming = (string) $request->header('x-callback-token', '');
        if ($incoming === '') {
            return false;
        }

        return hash_equals($token, $incoming);
    }

    public function parseWebhookPayload(Request $request): array
    {
        $rawStatus = strtoupper((string) $request->input('status', ''));

        $status = match ($rawStatus) {
            'PAID', 'SETTLED' => PaymentStatus::Paid,
            'EXPIRED' => PaymentStatus::Expired,
            'FAILED' => PaymentStatus::Failed,
            default => PaymentStatus::Pending,
        };

        return [
            'gateway_reference' => (string) $request->input('external_id', ''),
            'status' => $status,
            'amount' => (int) round((float) $request->input('amount', 0)),
            'payment_method' => $request->filled('payment_method') ? (string) $request->input('payment_method') : null,
            'filtered_payload' => $request->only([
                'id',
                'external_id',
                'status',
                'amount',
                'payment_method',
                'payment_channel',
                'paid_at',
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
