<?php

namespace App\Http\Controllers\Webhook;

use App\Enums\PaymentStatus;
use App\Http\Controllers\Controller;
use App\Models\Payment;
use App\Services\Payment\PaymentFulfillmentService;
use App\Services\Payment\PaymentManager;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use InvalidArgumentException;

class PaymentWebhookController extends Controller
{
    public function __construct(
        private readonly PaymentManager $paymentManager,
        private readonly PaymentFulfillmentService $fulfillmentService,
    ) {}

    public function handle(string $provider, Request $request): JsonResponse
    {
        try {
            $gateway = $this->paymentManager->driver($provider);
            $gatewayEnum = $this->paymentManager->activeGatewayEnum($provider);
        } catch (InvalidArgumentException) {
            return response()->json(['message' => 'Provider tidak dikenal.'], 404);
        }

        if (! $gateway->verifyWebhookSignature($request)) {
            return response()->json(['message' => 'Signature tidak valid.'], 403);
        }

        $parsed = $gateway->parseWebhookPayload($request);
        $reference = trim((string) ($parsed['gateway_reference'] ?? ''));

        if ($reference === '') {
            return response()->json(['message' => 'Referensi transaksi tidak ditemukan.'], 422);
        }

        return DB::transaction(function () use ($gatewayEnum, $reference, $parsed): JsonResponse {
            $payment = Payment::query()
                ->where('gateway', $gatewayEnum->value)
                ->where('gateway_reference', $reference)
                ->lockForUpdate()
                ->first();

            if (! $payment) {
                return response()->json(['message' => 'Transaksi tidak ditemukan.'], 404);
            }

            if ((int) $parsed['amount'] !== (int) $payment->amount) {
                return response()->json(['message' => 'Nominal pembayaran tidak sesuai.'], 422);
            }

            /** @var PaymentStatus $incomingStatus */
            $incomingStatus = $parsed['status'];

            if ($payment->status === $incomingStatus && in_array($payment->status, [
                PaymentStatus::Paid,
                PaymentStatus::Expired,
                PaymentStatus::Failed,
                PaymentStatus::Refunded,
            ], true)) {
                return response()->json(['status' => 'already_processed']);
            }

            if ($payment->status === PaymentStatus::Paid && $incomingStatus !== PaymentStatus::Refunded) {
                return response()->json(['status' => 'already_processed']);
            }

            $payment->status = $incomingStatus;
            $payment->payment_method = $parsed['payment_method'] ?? $payment->payment_method;
            $payment->callback_payload = $parsed['filtered_payload'];

            if ($incomingStatus === PaymentStatus::Paid && $payment->paid_at === null) {
                $payment->paid_at = now();
            }

            $payment->save();

            $this->fulfillmentService->fulfill($payment);

            return response()->json(['status' => 'ok']);
        });
    }
}
