<?php

namespace Tests\Feature\Payment;

use App\Enums\JobStatus;
use App\Enums\OrderType;
use App\Enums\PaymentGateway;
use App\Enums\PaymentStatus;
use App\Models\EmployerOrder;
use App\Models\Job;
use App\Models\Payment;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class PaymentWebhookTest extends TestCase
{
    use RefreshDatabase;

    private function makeEmployerPayment(PaymentGateway $gateway, int $amount = 70000, string $ref = 'KJ-2026-00001'): array
    {
        $job = Job::factory()->pendingReview()->create();
        $order = EmployerOrder::factory()->create([
            'tracking_code' => $ref,
            'job_id' => $job->id,
            'total_amount' => $amount,
            'payment_status' => PaymentStatus::Pending,
        ]);

        $payment = Payment::factory()->create([
            'order_type' => OrderType::EmployerOrder,
            'order_id' => $order->id,
            'gateway' => $gateway,
            'gateway_reference' => $ref,
            'amount' => $amount,
            'status' => PaymentStatus::Pending,
        ]);

        return [$job, $order, $payment];
    }

    public function test_mock_webhook_marks_order_paid_and_keeps_job_pending_review(): void
    {
        [$job, $order, $payment] = $this->makeEmployerPayment(PaymentGateway::Mock, 70000, 'KJ-2026-00011');

        $payload = [
            'gateway_reference' => 'KJ-2026-00011',
            'status' => 'paid',
            'amount' => 70000,
            'payment_method' => 'qris',
        ];
        $json = json_encode($payload, JSON_THROW_ON_ERROR);
        $sig = hash_hmac('sha256', $json, (string) config('app.key'));

        $this->postJson('/webhooks/payment/mock', $payload, ['X-Mock-Signature' => $sig])
            ->assertOk()
            ->assertJson(['status' => 'ok']);

        $this->assertSame(PaymentStatus::Paid, $payment->fresh()->status);
        $this->assertSame(PaymentStatus::Paid, $order->fresh()->payment_status);
        $this->assertNotNull($order->fresh()->paid_at);
        $this->assertSame(JobStatus::PendingReview, $job->fresh()->status);
    }

    public function test_midtrans_xendit_and_tripay_signatures_verify_and_fulfill(): void
    {
        // Midtrans
        config()->set('kerjajambi.payment.midtrans.server_key', 'midtrans-secret-test');
        [, $midOrder, $midPayment] = $this->makeEmployerPayment(PaymentGateway::Midtrans, 50000, 'KJ-2026-00021');
        $midSig = hash('sha512', 'KJ-2026-00021'.'200'.'50000.00'.'midtrans-secret-test');

        $this->postJson('/webhooks/payment/midtrans', [
            'order_id' => 'KJ-2026-00021',
            'status_code' => '200',
            'gross_amount' => '50000.00',
            'transaction_status' => 'settlement',
            'payment_type' => 'qris',
            'signature_key' => $midSig,
        ])->assertOk();
        $this->assertSame(PaymentStatus::Paid, $midPayment->fresh()->status);
        $this->assertSame(PaymentStatus::Paid, $midOrder->fresh()->payment_status);

        // Xendit
        config()->set('kerjajambi.payment.xendit.callback_token', 'xendit-token-test');
        [, $xenOrder, $xenPayment] = $this->makeEmployerPayment(PaymentGateway::Xendit, 150000, 'KJ-2026-00022');

        $this->postJson('/webhooks/payment/xendit', [
            'external_id' => 'KJ-2026-00022',
            'status' => 'PAID',
            'amount' => 150000,
            'payment_method' => 'EWALLET',
        ], ['x-callback-token' => 'xendit-token-test'])->assertOk();
        $this->assertSame(PaymentStatus::Paid, $xenPayment->fresh()->status);
        $this->assertSame(PaymentStatus::Paid, $xenOrder->fresh()->payment_status);

        // Tripay
        config()->set('kerjajambi.payment.tripay.private_key', 'tripay-private-test');
        [, $triOrder, $triPayment] = $this->makeEmployerPayment(PaymentGateway::Tripay, 70000, 'KJ-2026-00023');
        $triPayload = [
            'merchant_ref' => 'KJ-2026-00023',
            'status' => 'PAID',
            'total_amount' => 70000,
            'payment_method' => 'QRIS',
        ];
        $triJson = json_encode($triPayload, JSON_THROW_ON_ERROR);
        $triSig = hash_hmac('sha256', $triJson, 'tripay-private-test');

        $this->postJson('/webhooks/payment/tripay', $triPayload, ['X-Callback-Signature' => $triSig])->assertOk();
        $this->assertSame(PaymentStatus::Paid, $triPayment->fresh()->status);
        $this->assertSame(PaymentStatus::Paid, $triOrder->fresh()->payment_status);
    }

    public function test_invalid_signature_returns_403(): void
    {
        $this->makeEmployerPayment(PaymentGateway::Mock, 50000, 'KJ-2026-00031');

        $this->postJson('/webhooks/payment/mock', [
            'gateway_reference' => 'KJ-2026-00031',
            'status' => 'paid',
            'amount' => 50000,
        ], ['X-Mock-Signature' => 'invalid-signature'])->assertStatus(403);
    }

    public function test_amount_mismatch_returns_422_without_updating_payment(): void
    {
        [, $order, $payment] = $this->makeEmployerPayment(PaymentGateway::Mock, 70000, 'KJ-2026-00041');

        $payload = [
            'gateway_reference' => 'KJ-2026-00041',
            'status' => 'paid',
            'amount' => 1000,
        ];
        $sig = hash_hmac('sha256', json_encode($payload, JSON_THROW_ON_ERROR), (string) config('app.key'));

        $this->postJson('/webhooks/payment/mock', $payload, ['X-Mock-Signature' => $sig])->assertStatus(422);

        $this->assertSame(PaymentStatus::Pending, $payment->fresh()->status);
        $this->assertSame(PaymentStatus::Pending, $order->fresh()->payment_status);
    }

    public function test_duplicate_paid_callback_is_idempotent(): void
    {
        [, $order, $payment] = $this->makeEmployerPayment(PaymentGateway::Mock, 50000, 'KJ-2026-00051');

        $payload = [
            'gateway_reference' => 'KJ-2026-00051',
            'status' => 'paid',
            'amount' => 50000,
        ];
        $sig = hash_hmac('sha256', json_encode($payload, JSON_THROW_ON_ERROR), (string) config('app.key'));

        $this->postJson('/webhooks/payment/mock', $payload, ['X-Mock-Signature' => $sig])
            ->assertOk()
            ->assertJson(['status' => 'ok']);

        $firstPaidAt = $payment->fresh()->paid_at?->toIso8601String();

        $this->postJson('/webhooks/payment/mock', $payload, ['X-Mock-Signature' => $sig])
            ->assertOk()
            ->assertJson(['status' => 'already_processed']);

        $this->assertSame($firstPaidAt, $payment->fresh()->paid_at?->toIso8601String());
        $this->assertSame(PaymentStatus::Paid, $order->fresh()->payment_status);
    }

    public function test_check_pending_payments_command_marks_expired_transactions(): void
    {
        [, $order, $payment] = $this->makeEmployerPayment(PaymentGateway::Mock, 50000, 'KJ-2026-00061');
        $payment->update(['expires_at' => now()->subMinute()]);

        $this->artisan('payments:check-pending')->assertExitCode(0);

        $this->assertSame(PaymentStatus::Expired, $payment->fresh()->status);
        $this->assertSame(PaymentStatus::Expired, $order->fresh()->payment_status);
    }
}
