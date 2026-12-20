<?php

namespace App\Services\Cv;

use App\Enums\CvInputMode;
use App\Enums\CvProcessingStatus;
use App\Enums\OrderType;
use App\Enums\PaymentStatus;
use App\Models\CvGeneration;
use App\Models\Payment;
use App\Models\Setting;
use App\Services\Payment\PaymentManager;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class CvOrderService
{
    public function __construct(
        private readonly PaymentManager $paymentManager,
        private readonly CvTextExtractorService $extractor,
    ) {}

    public function currentPrice(): int
    {
        return (int) Setting::getValue('cv_price', config('kerjajambi.cv.price', 15000));
    }

    /**
     * Persist CV tailoring order and pending payment without dispatching AI before payment succeeds.
     *
     * @param  array<string, mixed>  $data
     * @return array{cv: CvGeneration, payment: Payment, payment_url: ?string}
     */
    public function createOrder(array $data, ?UploadedFile $uploadedFile = null): array
    {
        $inputMode = CvInputMode::from((string) ($data['input_mode'] ?? CvInputMode::Upload->value));
        $fileExtension = null;

        if ($inputMode === CvInputMode::Upload) {
            if (! $uploadedFile instanceof UploadedFile) {
                throw new \InvalidArgumentException('Uploaded CV file is required for upload mode.');
            }
            $fileExtension = $this->extractor->validateUploadedFile($uploadedFile);
        }

        $price = $this->currentPrice();
        $retentionHours = (int) Setting::getValue('cv_download_expiry', config('kerjajambi.cv.download_expiry_hours', 24));

        $result = DB::transaction(function () use ($data, $inputMode, $uploadedFile, $fileExtension, $price): array {
            $trackingCode = $this->generateTrackingCode();
            $originalFilePath = null;
            $manualPayload = null;

            if ($inputMode === CvInputMode::Upload && $uploadedFile !== null && $fileExtension !== null) {
                $originalFilePath = $uploadedFile->storeAs('originals', $trackingCode.'.'.$fileExtension, 'private_cv');
            } else {
                $manualPayload = [
                    'headline' => trim((string) ($data['manual_headline'] ?? '')),
                    'location' => trim((string) ($data['manual_location'] ?? '')),
                    'summary' => trim((string) ($data['manual_summary'] ?? '')),
                    'skills' => trim((string) ($data['manual_skills'] ?? '')),
                    'experience' => trim((string) ($data['manual_experience'] ?? '')),
                    'education' => trim((string) ($data['manual_education'] ?? '')),
                    'certifications' => trim((string) ($data['manual_certifications'] ?? '')),
                ];
            }

            $cv = CvGeneration::query()->create([
                'tracking_code' => $trackingCode,
                'job_id' => ! empty($data['job_id']) ? (int) $data['job_id'] : null,
                'customer_name' => trim((string) $data['customer_name']),
                'customer_email' => trim((string) $data['customer_email']),
                'customer_phone' => trim((string) $data['customer_phone']),
                'input_mode' => $inputMode,
                'original_file_path' => $originalFilePath,
                'manual_input_payload' => $manualPayload,
                'amount' => $price,
                'payment_status' => PaymentStatus::Pending,
                'processing_status' => CvProcessingStatus::WaitingPayment,
                'privacy_consent_at' => now(),
            ]);

            $gatewayEnum = $this->paymentManager->activeGatewayEnum();

            $payment = Payment::query()->create([
                'order_type' => OrderType::CvGeneration,
                'order_id' => $cv->id,
                'idempotency_key' => (string) Str::uuid(),
                'gateway' => $gatewayEnum,
                'gateway_reference' => $trackingCode,
                'amount' => $price,
                'status' => PaymentStatus::Pending,
                'expires_at' => now()->addHours(24),
            ]);

            return [
                'cv' => $cv,
                'payment' => $payment,
            ];
        });

        /** @var CvGeneration $cv */
        $cv = $result['cv'];
        /** @var Payment $payment */
        $payment = $result['payment'];

        $tx = $this->paymentManager->driver($payment->gateway->value)->createTransaction(
            $payment,
            [
                'name' => $cv->customer_name,
                'email' => $cv->customer_email,
                'phone' => $cv->customer_phone,
            ],
            [
                'description' => "Penyesuaian CV ATS - {$cv->tracking_code}",
                'fallback_url' => route('career.cv.status', $cv->tracking_code),
            ]
        );

        $payment->gateway_reference = $tx['gateway_reference'];
        $payment->payment_method = $tx['payment_method'] ?? $payment->payment_method;
        $payment->expires_at = $tx['expires_at'] ?? $payment->expires_at;
        $payment->save();

        return [
            'cv' => $cv,
            'payment' => $payment,
            'payment_url' => $tx['payment_url'] ?? null,
            'retention_hours' => $retentionHours,
        ];
    }

    private function generateTrackingCode(): string
    {
        do {
            $code = 'CV-'.now()->format('Ymd').'-'.strtoupper(Str::random(4));
        } while (CvGeneration::query()->where('tracking_code', $code)->exists());

        return $code;
    }
}
