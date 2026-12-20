<?php

namespace App\Services\Payment;

use App\Enums\CvProcessingStatus;
use App\Enums\OrderType;
use App\Enums\PaymentStatus;
use App\Models\CvGeneration;
use App\Models\EmployerOrder;
use App\Models\Payment;

class PaymentFulfillmentService
{
    public function fulfill(Payment $payment): void
    {
        if ($payment->order_type === OrderType::EmployerOrder) {
            $this->fulfillEmployerOrder($payment);

            return;
        }

        if ($payment->order_type === OrderType::CvGeneration) {
            $this->fulfillCvGeneration($payment);
        }
    }

    private function fulfillEmployerOrder(Payment $payment): void
    {
        $order = EmployerOrder::query()->find($payment->order_id);
        if (! $order) {
            return;
        }

        $order->payment_status = $payment->status;
        if ($payment->status === PaymentStatus::Paid && $order->paid_at === null) {
            $order->paid_at = $payment->paid_at ?? now();
        }
        $order->save();
    }

    private function fulfillCvGeneration(Payment $payment): void
    {
        $cv = CvGeneration::query()->find($payment->order_id);
        if (! $cv) {
            return;
        }

        $cv->payment_status = $payment->status;

        if ($payment->status === PaymentStatus::Paid) {
            if ($cv->processing_status === CvProcessingStatus::WaitingPayment) {
                $cv->processing_status = CvProcessingStatus::Queued;
            }
            $cv->save();

            $jobClass = 'App\\Jobs\\ProcessCvTailorJob';
            if (class_exists($jobClass)) {
                dispatch(new $jobClass($cv->id));
            }

            return;
        }

        if ($payment->status === PaymentStatus::Expired) {
            $cv->processing_status = CvProcessingStatus::Expired;
        } elseif ($payment->status === PaymentStatus::Failed) {
            $cv->processing_status = CvProcessingStatus::Failed;
        }

        $cv->save();
    }
}
