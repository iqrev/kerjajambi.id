<?php

namespace App\Services\Payment;

use App\Enums\CompanyVerificationStatus;
use App\Enums\JobSourceType;
use App\Enums\JobStatus;
use App\Enums\ModerationStatus;
use App\Enums\OrderType;
use App\Enums\PaymentStatus;
use App\Models\Company;
use App\Models\EmployerOrder;
use App\Models\Job;
use App\Models\Package;
use App\Models\Payment;
use Carbon\Carbon;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;

class EmployerOrderService
{
    /**
     * Allowed MIME types checked from file binary signature.
     *
     * @var list<string>
     */
    private const ALLOWED_LOGO_MIMES = [
        'image/jpeg',
        'image/png',
        'image/webp',
    ];

    public function __construct(
        private readonly PaymentManager $paymentManager,
    ) {}

    /**
     * Validate company logo MIME from real file contents (not extension).
     *
     * @throws ValidationException
     */
    public function assertValidLogo(UploadedFile $file): void
    {
        $maxBytes = ((int) config('kerjajambi.upload.logo_max_kb', 2048)) * 1024;
        if ($file->getSize() > $maxBytes) {
            throw ValidationException::withMessages([
                'logo' => 'Ukuran logo maksimal 2 MB.',
            ]);
        }

        $realPath = $file->getRealPath();
        $finfo = $realPath ? new \finfo(FILEINFO_MIME_TYPE) : null;
        $mime = ($finfo && $realPath) ? $finfo->file($realPath) : false;

        if (! is_string($mime) || ! in_array($mime, self::ALLOWED_LOGO_MIMES, true)) {
            throw ValidationException::withMessages([
                'logo' => 'Format file logo tidak valid. Unggah JPG, JPEG, PNG, atau WebP asli.',
            ]);
        }
    }

    /**
     * @param  array<string, mixed>  $data
     * @return array{order: EmployerOrder, payment: Payment, payment_url: ?string}
     */
    public function createOrder(array $data, ?UploadedFile $logoFile = null): array
    {
        $logoPath = null;
        if ($logoFile !== null) {
            $this->assertValidLogo($logoFile);
            $logoPath = $logoFile->store('company-logos', 'public');
        }

        $result = DB::transaction(function () use ($data, $logoPath): array {
            $package = Package::query()
                ->active()
                ->findOrFail((int) $data['package_id']);

            $companyName = trim((string) $data['company_name']);
            $company = null;
            if (! empty($data['company_id'])) {
                $company = Company::query()->find((int) $data['company_id']);
            }

            $companyAttributes = [
                'name' => $companyName,
                'logo' => $logoPath ?? $company?->logo,
                'description' => filled($data['company_description'] ?? null) ? trim((string) $data['company_description']) : null,
                'address' => trim((string) $data['company_address']),
                'district_id' => (int) $data['company_district_id'],
                'village' => filled($data['company_village'] ?? null) ? trim((string) $data['company_village']) : null,
                'phone' => trim((string) $data['company_phone']),
                'email' => trim((string) $data['company_email']),
                'website' => filled($data['company_website'] ?? null) ? trim((string) $data['company_website']) : null,
                'instagram' => filled($data['company_instagram'] ?? null) ? trim((string) $data['company_instagram']) : null,
            ];

            if ($company instanceof Company) {
                $company->update($companyAttributes);
            } else {
                $company = Company::query()->create(array_merge($companyAttributes, [
                    'slug' => $this->uniqueCompanySlug($companyName),
                    'verification_status' => CompanyVerificationStatus::Unverified,
                ]));
            }

            $jobTitle = trim((string) $data['title']);
            $expiresAt = ! empty($data['expires_at'])
                ? Carbon::parse((string) $data['expires_at'])->endOfDay()
                : now()->addDays($package->duration_days);

            $salaryDisclosed = (bool) ($data['salary_disclosed'] ?? false);

            // Always pending_review: employer submissions never auto-publish.
            $job = Job::query()->create([
                'company_id' => $company->id,
                'category_id' => (int) $data['category_id'],
                'district_id' => (int) $data['job_district_id'],
                'village' => filled($data['job_village'] ?? null) ? trim((string) $data['job_village']) : null,
                'title' => $jobTitle,
                'slug' => $this->uniqueJobSlug($jobTitle),
                'description' => trim((string) $data['description']),
                'responsibilities' => filled($data['responsibilities'] ?? null) ? trim((string) $data['responsibilities']) : null,
                'requirements' => filled($data['requirements'] ?? null) ? trim((string) $data['requirements']) : null,
                'education' => $data['education'] ?: null,
                'job_type' => $data['job_type'],
                'work_system' => $data['work_system'],
                'working_hours' => filled($data['working_hours'] ?? null) ? trim((string) $data['working_hours']) : null,
                'salary_min' => $salaryDisclosed && filled($data['salary_min'] ?? null) ? (int) $data['salary_min'] : null,
                'salary_max' => $salaryDisclosed && filled($data['salary_max'] ?? null) ? (int) $data['salary_max'] : null,
                'salary_disclosed' => $salaryDisclosed,
                'address' => filled($data['job_address'] ?? null) ? trim((string) $data['job_address']) : trim((string) $data['company_address']),
                'map_url' => filled($data['map_url'] ?? null) ? trim((string) $data['map_url']) : null,
                'vacancies' => max(1, (int) ($data['vacancies'] ?? 1)),
                'apply_method' => $data['apply_method'],
                'apply_contact' => filled($data['apply_contact'] ?? null) ? trim((string) $data['apply_contact']) : null,
                'apply_url' => filled($data['apply_url'] ?? null) ? trim((string) $data['apply_url']) : null,
                'apply_instructions' => filled($data['apply_instructions'] ?? null) ? trim((string) $data['apply_instructions']) : null,
                'source_type' => JobSourceType::Employer,
                'status' => JobStatus::PendingReview,
                'is_verified' => false,
                'is_featured' => false,
                'is_urgent' => false,
                'published_at' => null,
                'expires_at' => $expiresAt,
            ]);

            [$trackingCode, $invoiceNumber] = $this->generateCodes();

            $order = EmployerOrder::query()->create([
                'tracking_code' => $trackingCode,
                'invoice_number' => $invoiceNumber,
                'company_id' => $company->id,
                'job_id' => $job->id,
                'package_id' => $package->id,
                'contact_name' => trim((string) $data['contact_name']),
                'contact_email' => trim((string) $data['contact_email']),
                'contact_phone' => trim((string) $data['contact_phone']),
                'total_amount' => $package->price,
                'payment_status' => PaymentStatus::Pending,
                'moderation_status' => ModerationStatus::PendingReview,
            ]);

            $gatewayEnum = $this->paymentManager->activeGatewayEnum();

            $payment = Payment::query()->create([
                'order_type' => OrderType::EmployerOrder,
                'order_id' => $order->id,
                'idempotency_key' => (string) Str::uuid(),
                'gateway' => $gatewayEnum,
                'gateway_reference' => $trackingCode,
                'amount' => $package->price,
                'status' => PaymentStatus::Pending,
                'expires_at' => now()->addHours(24),
            ]);

            return [
                'order' => $order,
                'payment' => $payment,
            ];
        });

        $order = $result['order'];
        $payment = $result['payment'];

        $tx = $this->paymentManager->driver($payment->gateway->value)->createTransaction(
            $payment,
            [
                'name' => $order->contact_name,
                'email' => $order->contact_email,
                'phone' => $order->contact_phone,
            ],
            [
                'description' => "Paket {$order->package->name} - {$order->tracking_code}",
                'fallback_url' => route('employer.tracking', $order->tracking_code),
            ]
        );

        $payment->gateway_reference = $tx['gateway_reference'];
        $payment->payment_method = $tx['payment_method'] ?? $payment->payment_method;
        $payment->expires_at = $tx['expires_at'] ?? $payment->expires_at;
        $payment->save();

        return [
            'order' => $order,
            'payment' => $payment,
            'payment_url' => $tx['payment_url'] ?? null,
        ];
    }

    private function uniqueCompanySlug(string $name): string
    {
        $base = Str::slug($name) ?: 'perusahaan';

        do {
            $slug = $base.'-'.Str::lower(Str::random(5));
        } while (Company::withTrashed()->where('slug', $slug)->exists());

        return $slug;
    }

    private function uniqueJobSlug(string $title): string
    {
        $base = Str::slug($title) ?: 'lowongan';

        do {
            $slug = $base.'-'.Str::lower(Str::random(6));
        } while (Job::withTrashed()->where('slug', $slug)->exists());

        return $slug;
    }

    /**
     * @return array{0: string, 1: string}
     */
    private function generateCodes(): array
    {
        $year = now()->format('Y');
        $sequence = EmployerOrder::query()->count() + 1;

        do {
            $padded = str_pad((string) $sequence, 5, '0', STR_PAD_LEFT);
            $tracking = "KJ-{$year}-{$padded}";
            $invoice = "INV-KJ-{$year}-{$padded}";
            $exists = EmployerOrder::query()
                ->where('tracking_code', $tracking)
                ->orWhere('invoice_number', $invoice)
                ->exists();
            $sequence++;
        } while ($exists);

        return [$tracking, $invoice];
    }
}
