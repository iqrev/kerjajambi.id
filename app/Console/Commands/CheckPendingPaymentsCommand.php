<?php

namespace App\Console\Commands;

use App\Enums\PaymentStatus;
use App\Models\Payment;
use App\Services\Payment\PaymentFulfillmentService;
use App\Services\Payment\PaymentManager;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\DB;

class CheckPendingPaymentsCommand extends Command
{
    protected $signature = 'payments:check-pending';

    protected $description = 'Memeriksa transaksi pembayaran pending yang melewati batas waktu.';

    public function handle(PaymentManager $paymentManager, PaymentFulfillmentService $fulfillmentService): int
    {
        $updatedCount = 0;

        $pendingIds = Payment::query()
            ->where('status', PaymentStatus::Pending)
            ->pluck('id');

        foreach ($pendingIds as $paymentId) {
            $changed = DB::transaction(function () use ($paymentId, $paymentManager, $fulfillmentService): bool {
                $payment = Payment::query()->whereKey($paymentId)->lockForUpdate()->first();
                if (! $payment || $payment->status !== PaymentStatus::Pending) {
                    return false;
                }

                $driver = $paymentManager->driver($payment->gateway->value);
                $newStatus = $driver->checkTransactionStatus($payment);

                if ($newStatus === null && $payment->expires_at !== null && $payment->expires_at->isPast()) {
                    $newStatus = PaymentStatus::Expired;
                }

                if ($newStatus === null || $newStatus === PaymentStatus::Pending) {
                    return false;
                }

                $payment->status = $newStatus;
                if ($newStatus === PaymentStatus::Paid && $payment->paid_at === null) {
                    $payment->paid_at = now();
                }
                $payment->save();

                $fulfillmentService->fulfill($payment);

                return true;
            });

            if ($changed) {
                $updatedCount++;
            }
        }

        $this->info("Berhasil memperbarui {$updatedCount} transaksi pembayaran pending.");

        return self::SUCCESS;
    }
}
