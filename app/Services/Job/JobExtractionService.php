<?php

namespace App\Services\Job;

use App\Enums\AiIngestionInputType;
use App\Enums\ApplyMethod;
use App\Enums\CompanyVerificationStatus;
use App\Enums\EducationLevel;
use App\Enums\JobSourceType;
use App\Enums\JobStatus;
use App\Enums\JobType;
use App\Enums\ScamRiskLevel;
use App\Enums\WorkSystem;
use App\Models\AiIngestion;
use App\Models\Company;
use App\Models\District;
use App\Models\Job;
use App\Models\JobCategory;
use App\Models\User;
use App\Services\Ai\AiManager;
use App\Services\Ai\Prompts\JobExtractionPromptV1;
use App\Services\Audit\AuditLogService;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;
use Throwable;

class JobExtractionService
{
    public function __construct(
        private readonly AiManager $aiManager,
        private readonly JobDuplicateService $duplicateService,
        private readonly AuditLogService $auditLogService,
    ) {}

    public function ingestText(string $rawText): AiIngestion
    {
        $cleanText = trim($rawText);
        if ($cleanText === '') {
            throw ValidationException::withMessages([
                'raw_text' => 'Teks lowongan wajib diisi.',
            ]);
        }

        $extracted = $this->extractStructuredData($cleanText);

        return $this->storeIngestion(
            inputType: AiIngestionInputType::Text,
            originalText: $cleanText,
            originalFilePath: null,
            sourceUrl: null,
            extracted: $extracted,
        );
    }

    public function ingestImage(UploadedFile $image): AiIngestion
    {
        $maxKb = (int) config('kerjajambi.upload.poster_max_kb', 3072);
        $size = (int) ($image->getSize() ?: 0);

        if ($size <= 0 || $size > ($maxKb * 1024)) {
            throw ValidationException::withMessages([
                'poster_image' => 'Ukuran poster maksimal 3 MB.',
            ]);
        }

        $realPath = $image->getRealPath();
        $finfo = new \finfo(FILEINFO_MIME_TYPE);
        $mime = is_string($realPath) && is_file($realPath) ? (string) $finfo->file($realPath) : '';

        $allowed = [
            'image/jpeg' => 'jpg',
            'image/png' => 'png',
            'image/webp' => 'webp',
        ];

        if (! array_key_exists($mime, $allowed)) {
            throw ValidationException::withMessages([
                'poster_image' => 'Poster harus berupa gambar JPG, JPEG, PNG, atau WebP asli.',
            ]);
        }

        $filename = 'ingest-'.now()->format('YmdHis').'-'.Str::random(6).'.'.$allowed[$mime];
        $relativePath = $image->storeAs('posters', $filename, 'private_ingest');

        $extracted = $this->extractFromImage($realPath, $mime);

        return $this->storeIngestion(
            inputType: AiIngestionInputType::Image,
            originalText: null,
            originalFilePath: $relativePath ?: null,
            sourceUrl: null,
            extracted: $extracted,
        );
    }

    public function ingestUrl(string $url): AiIngestion
    {
        $safeUrl = $this->validateExternalUrl($url);

        $response = Http::timeout(15)
            ->withHeaders(['User-Agent' => 'KerjaJambiIngestBot/1.0'])
            ->get($safeUrl);

        if ($response->failed()) {
            throw ValidationException::withMessages([
                'source_url' => 'Gagal mengambil konten dari URL sumber.',
            ]);
        }

        $plainText = trim(preg_replace('/\s+/', ' ', strip_tags((string) $response->body())) ?? '');
        if ($plainText === '') {
            throw ValidationException::withMessages([
                'source_url' => 'Konten teks pada URL tersebut kosong.',
            ]);
        }

        $extracted = $this->extractStructuredData($plainText, $safeUrl);

        return $this->storeIngestion(
            inputType: AiIngestionInputType::Url,
            originalText: mb_substr($plainText, 0, 12000),
            originalFilePath: null,
            sourceUrl: $safeUrl,
            extracted: $extracted,
        );
    }

    /**
     * Save reviewed ingestion into jobs table strictly as pending_review (zero auto-publish).
     *
     * @param  array<string, mixed>  $data
     */
    public function createPendingJobFromIngestion(AiIngestion $ingestion, array $data, User $reviewer): Job
    {
        return DB::transaction(function () use ($ingestion, $data, $reviewer): Job {
            $district = District::query()->findOrFail((int) $data['district_id']);
            $category = JobCategory::query()->findOrFail((int) $data['category_id']);

            $companyName = trim((string) $data['company_name']);
            $company = Company::query()->whereRaw('LOWER(name) = ?', [mb_strtolower($companyName)])->first();

            if (! $company) {
                $company = Company::query()->create([
                    'name' => $companyName,
                    'slug' => Str::slug($companyName).'-'.Str::lower(Str::random(5)),
                    'district_id' => $district->id,
                    'address' => filled($data['address'] ?? null) ? trim((string) $data['address']) : null,
                    'verification_status' => CompanyVerificationStatus::Unverified,
                ]);
            }

            $title = trim((string) $data['title']);
            $sourceHash = $this->duplicateService->computeHash(
                $companyName,
                $title,
                $district->name,
                $ingestion->source_url
            );

            $salaryMin = filled($data['salary_min'] ?? null) ? (int) $data['salary_min'] : null;
            $salaryMax = filled($data['salary_max'] ?? null) ? (int) $data['salary_max'] : null;

            $job = Job::query()->create([
                'company_id' => $company->id,
                'category_id' => $category->id,
                'district_id' => $district->id,
                'title' => $title,
                'slug' => Str::slug($title).'-'.Str::lower(Str::random(5)),
                'description' => trim((string) $data['description']),
                'requirements' => filled($data['requirements'] ?? null) ? trim((string) $data['requirements']) : null,
                'education' => $data['education'] ?? EducationLevel::Any->value,
                'job_type' => $data['job_type'] ?? JobType::FullTime->value,
                'work_system' => WorkSystem::Onsite->value,
                'salary_min' => $salaryMin,
                'salary_max' => $salaryMax,
                'salary_disclosed' => $salaryMin !== null || $salaryMax !== null,
                'address' => filled($data['address'] ?? null) ? trim((string) $data['address']) : null,
                'apply_method' => $data['apply_method'] ?? ApplyMethod::Whatsapp->value,
                'apply_contact' => filled($data['apply_contact'] ?? null) ? trim((string) $data['apply_contact']) : null,
                'apply_url' => filled($data['apply_url'] ?? null) ? trim((string) $data['apply_url']) : null,
                'source_url' => $ingestion->source_url,
                'source_type' => JobSourceType::AiIngest,
                'source_hash' => $sourceHash,
                'status' => JobStatus::PendingReview,
                'scam_risk_score' => $ingestion->scam_risk_score,
                'scam_risk_notes' => $ingestion->scam_risk_notes,
                'is_verified' => false,
                'is_featured' => false,
                'is_urgent' => false,
                'published_at' => null,
                'expires_at' => now()->addDays(30),
                'created_by' => $reviewer->id,
            ]);

            $ingestion->update([
                'source_hash' => $sourceHash,
                'processing_status' => 'imported',
                'created_job_id' => $job->id,
                'reviewed_by' => $reviewer->id,
                'reviewed_at' => now(),
            ]);

            $this->auditLogService->record(
                action: 'ai_ingestion.imported_pending',
                model: $job,
                newValues: ['status' => JobStatus::PendingReview->value, 'ingestion_id' => $ingestion->id],
                actor: $reviewer,
            );

            return $job;
        });
    }

    public function validateExternalUrl(string $url): string
    {
        $trimmed = trim($url);
        $parts = parse_url($trimmed);

        if (! is_array($parts)) {
            throw ValidationException::withMessages(['source_url' => 'Format URL tidak valid.']);
        }

        $scheme = strtolower((string) ($parts['scheme'] ?? ''));
        $host = strtolower((string) ($parts['host'] ?? ''));

        if (! in_array($scheme, ['http', 'https'], true) || $host === '') {
            throw ValidationException::withMessages(['source_url' => 'URL harus menggunakan protokol http atau https.']);
        }

        if (
            $host === 'localhost'
            || str_ends_with($host, '.local')
            || str_ends_with($host, '.internal')
        ) {
            throw ValidationException::withMessages(['source_url' => 'URL mengarah ke jaringan lokal yang dilarang.']);
        }

        if (filter_var($host, FILTER_VALIDATE_IP) !== false) {
            if (filter_var($host, FILTER_VALIDATE_IP, FILTER_FLAG_NO_PRIV_RANGE | FILTER_FLAG_NO_RES_RANGE) === false) {
                throw ValidationException::withMessages(['source_url' => 'Alamat IP private atau loopback ditolak demi keamanan.']);
            }

            return $trimmed;
        }

        $ips = gethostbynamel($host);
        if (is_array($ips)) {
            foreach ($ips as $ip) {
                if (filter_var($ip, FILTER_VALIDATE_IP, FILTER_FLAG_NO_PRIV_RANGE | FILTER_FLAG_NO_RES_RANGE) === false) {
                    throw ValidationException::withMessages(['source_url' => 'Domain tujuan mengarah ke IP internal yang dilarang.']);
                }
            }
        }

        return $trimmed;
    }

    /**
     * @return array<string, mixed>
     */
    private function extractStructuredData(string $rawText, ?string $sourceUrl = null): array
    {
        if (strtolower((string) config('kerjajambi.ai.provider', 'mock')) !== 'mock') {
            try {
                $res = $this->aiManager->generateJson(
                    feature: 'job_extraction',
                    promptVersion: JobExtractionPromptV1::VERSION,
                    systemPrompt: JobExtractionPromptV1::systemPrompt(),
                    userPrompt: JobExtractionPromptV1::userPrompt($rawText, $sourceUrl),
                );

                return $this->normalizeExtracted($res['data'], $rawText);
            } catch (Throwable) {
                // Fall back to deterministic parser below.
            }
        }

        return $this->deterministicExtract($rawText);
    }

    /**
     * @return array<string, mixed>
     */
    private function extractFromImage(string $fullPath, string $mime): array
    {
        if (strtolower((string) config('kerjajambi.ai.provider', 'mock')) !== 'mock') {
            try {
                $base64 = base64_encode((string) file_get_contents($fullPath));
                $driver = $this->aiManager->driver();
                $res = $driver->analyzeImage(
                    JobExtractionPromptV1::systemPrompt(),
                    'Ekstrak informasi lowongan kerja dari poster ini menjadi JSON.',
                    $base64,
                    $mime,
                );
                $decoded = json_decode(trim($res['content']), true);
                if (is_array($decoded)) {
                    return $this->normalizeExtracted($decoded, '');
                }
            } catch (Throwable) {
                // Fall back cleanly.
            }
        }

        return $this->normalizeExtracted([
            'description' => 'Poster lowongan diunggah. Silakan lengkapi detail posisi dan kontak sesuai isi poster.',
            'scam_risk_score' => 25,
            'scam_risk_notes' => 'Ekstraksi gambar mode lokal; periksa nama perusahaan dan kontak pada poster secara manual.',
        ], '');
    }

    /**
     * @return array<string, mixed>
     */
    private function deterministicExtract(string $rawText): array
    {
        $lines = array_values(array_filter(array_map('trim', preg_split('/\r\n|\r|\n/', $rawText) ?: [])));
        $title = $lines[0] ?? null;

        $phone = null;
        if (preg_match('/(\+?62|0)8[0-9\-\s]{7,14}/', $rawText, $matches)) {
            $phone = preg_replace('/\D+/', '', $matches[0]);
        }

        $email = null;
        if (preg_match('/[A-Z0-9._%+-]+@[A-Z0-9.-]+\.[A-Z]{2,}/i', $rawText, $emailMatches)) {
            $email = $emailMatches[0];
        }

        $score = $this->scoreScamRisk($rawText, $phone !== null || $email !== null);

        return $this->normalizeExtracted([
            'company_name' => null,
            'title' => $title !== null ? mb_substr($title, 0, 120) : null,
            'district_name' => null,
            'address' => null,
            'description' => $rawText,
            'requirements' => null,
            'education' => null,
            'job_type' => 'full_time',
            'salary_min' => null,
            'salary_max' => null,
            'apply_method' => $email !== null ? 'email' : ($phone !== null ? 'whatsapp' : null),
            'apply_contact' => $email ?? $phone,
            'apply_url' => null,
            'scam_risk_score' => $score['score'],
            'scam_risk_notes' => $score['notes'],
        ], $rawText);
    }

    /**
     * @param  array<string, mixed>  $data
     * @return array<string, mixed>
     */
    private function normalizeExtracted(array $data, string $rawText): array
    {
        $score = max(0, min(100, (int) ($data['scam_risk_score'] ?? 0)));
        $notes = filled($data['scam_risk_notes'] ?? null)
            ? $this->stripDashes((string) $data['scam_risk_notes'])
            : null;

        if ($score === 0 && $rawText !== '') {
            $computed = $this->scoreScamRisk($rawText, filled($data['apply_contact'] ?? null) || filled($data['apply_url'] ?? null));
            $score = $computed['score'];
            $notes = $notes ?? $computed['notes'];
        }

        return [
            'company_name' => filled($data['company_name'] ?? null) ? $this->stripDashes((string) $data['company_name']) : null,
            'title' => filled($data['title'] ?? null) ? $this->stripDashes((string) $data['title']) : null,
            'district_name' => filled($data['district_name'] ?? null) ? $this->stripDashes((string) $data['district_name']) : null,
            'address' => filled($data['address'] ?? null) ? $this->stripDashes((string) $data['address']) : null,
            'description' => filled($data['description'] ?? null) ? $this->stripDashes((string) $data['description']) : null,
            'requirements' => filled($data['requirements'] ?? null) ? $this->stripDashes((string) $data['requirements']) : null,
            'education' => filled($data['education'] ?? null) ? (string) $data['education'] : null,
            'job_type' => filled($data['job_type'] ?? null) ? (string) $data['job_type'] : 'full_time',
            'salary_min' => is_numeric($data['salary_min'] ?? null) ? (int) $data['salary_min'] : null,
            'salary_max' => is_numeric($data['salary_max'] ?? null) ? (int) $data['salary_max'] : null,
            'apply_method' => filled($data['apply_method'] ?? null) ? (string) $data['apply_method'] : null,
            'apply_contact' => filled($data['apply_contact'] ?? null) ? trim((string) $data['apply_contact']) : null,
            'apply_url' => filled($data['apply_url'] ?? null) ? trim((string) $data['apply_url']) : null,
            'scam_risk_score' => $score,
            'scam_risk_notes' => $notes,
        ];
    }

    /**
     * @param  array<string, mixed>  $extracted
     */
    private function storeIngestion(
        AiIngestionInputType $inputType,
        ?string $originalText,
        ?string $originalFilePath,
        ?string $sourceUrl,
        array $extracted,
    ): AiIngestion {
        $score = (int) ($extracted['scam_risk_score'] ?? 0);
        $level = ScamRiskLevel::fromScore($score);

        $hash = $this->duplicateService->computeHash(
            $extracted['company_name'] ?? null,
            $extracted['title'] ?? null,
            $extracted['district_name'] ?? null,
            $sourceUrl,
        );
        $duplicateJobId = $this->duplicateService->findDuplicateJobId($hash);

        return AiIngestion::query()->create([
            'input_type' => $inputType,
            'original_text' => $originalText,
            'original_file_path' => $originalFilePath,
            'source_url' => $sourceUrl,
            'source_hash' => $hash,
            'extracted_data' => $extracted,
            'scam_risk_score' => $score,
            'scam_risk_level' => $level,
            'scam_risk_notes' => $extracted['scam_risk_notes'] ?? null,
            'processing_status' => 'extracted',
            'duplicate_job_id' => $duplicateJobId,
        ]);
    }

    /**
     * @return array{score: int, notes: string}
     */
    private function scoreScamRisk(string $rawText, bool $hasContact): array
    {
        $score = 10;
        $flags = [];
        $lower = mb_strtolower($rawText);

        foreach ([
            'biaya admin' => 45,
            'transfer' => 35,
            'deposit' => 45,
            'uang jaminan' => 50,
            'tanpa syarat' => 25,
            'gaji 15 juta' => 30,
        ] as $phrase => $weight) {
            if (str_contains($lower, $phrase)) {
                $score += $weight;
                $flags[] = "Terdeteksi kata berisiko: {$phrase}";
            }
        }

        if (! $hasContact) {
            $score += 20;
            $flags[] = 'Kontak resmi belum terdeteksi otomatis';
        }

        return [
            'score' => min(100, $score),
            'notes' => $flags !== [] ? implode('; ', $flags) : 'Tidak ada indikator penipuan menonjol.',
        ];
    }

    private function stripDashes(string $text): string
    {
        return trim(str_replace(['—', '–'], ['-', '-'], $text));
    }
}
