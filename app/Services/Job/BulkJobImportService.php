<?php

namespace App\Services\Job;

use App\Enums\ApplyMethod;
use App\Enums\EducationLevel;
use App\Enums\JobSourceType;
use App\Enums\JobStatus;
use App\Enums\JobType;
use App\Enums\WorkSystem;
use App\Models\Company;
use App\Models\District;
use App\Models\Job;
use App\Models\JobCategory;
use Carbon\Carbon;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use InvalidArgumentException;
use Throwable;

class BulkJobImportService
{
    /**
     * @return list<array<string, mixed>>
     */
    public function parseCsvContent(string $csvContent): array
    {
        $clean = preg_replace('/^\xEF\xBB\xBF/', '', $csvContent) ?? $csvContent;
        $stream = fopen('php://temp', 'r+');
        if ($stream === false) {
            throw new InvalidArgumentException('Gagal membaca stream CSV.');
        }

        fwrite($stream, $clean);
        rewind($stream);

        $headers = fgetcsv($stream);
        if (! is_array($headers) || count($headers) < 2) {
            fclose($stream);
            throw new InvalidArgumentException('Header CSV tidak valid.');
        }

        $headers[0] = preg_replace('/^\xEF\xBB\xBF/', '', (string) $headers[0]) ?? (string) $headers[0];
        $headers = array_map(static fn ($h): string => trim((string) $h), $headers);

        $rows = [];
        while (($row = fgetcsv($stream)) !== false) {
            if (count($row) !== count($headers)) {
                continue;
            }
            $rows[] = array_combine($headers, $row);
        }
        fclose($stream);

        return $rows;
    }

    /**
     * @return list<array<string, mixed>>
     */
    public function parseJsonContent(string $jsonContent): array
    {
        $decoded = json_decode(trim($jsonContent), true);
        if (! is_array($decoded) || $decoded === []) {
            throw new InvalidArgumentException('Format JSON tidak valid atau kosong. Pastikan berupa array JSON objek lowongan.');
        }

        if (array_is_list($decoded) === false) {
            foreach (['jobs', 'lowongan', 'data'] as $wrapperKey) {
                if (isset($decoded[$wrapperKey]) && is_array($decoded[$wrapperKey]) && array_is_list($decoded[$wrapperKey])) {
                    $decoded = $decoded[$wrapperKey];
                    break;
                }
            }

            if (array_is_list($decoded) === false) {
                $decoded = [$decoded];
            }
        }

        return array_values(array_filter($decoded, 'is_array'));
    }

    /**
     * @param  list<array<string, mixed>>  $rows
     * @return array{imported: int, skipped: int, logos_saved: int}
     */
    public function importRows(
        array $rows,
        JobStatus $targetStatus = JobStatus::PendingReview,
        ?int $createdBy = null,
        bool $downloadLogos = true,
    ): array {
        $preview = $this->previewRows($rows);
        $rows = $preview['accepted_rows'];
        $imported = 0;
        $skipped = 0;
        $logosSaved = 0;

        DB::transaction(function () use (
            $rows,
            $targetStatus,
            $createdBy,
            $downloadLogos,
            &$imported,
            &$skipped,
            &$logosSaved
        ): void {
            foreach ($rows as $row) {
                $title = $this->nullIfEmpty($row['title'] ?? null);
                $companyName = $this->nullIfEmpty($row['company_name'] ?? null);

                if ($title === null || $companyName === null) {
                    $skipped++;
                    continue;
                }

                $regency = $this->nullIfEmpty($row['regency_name'] ?? null);
                $districtName = $this->nullIfEmpty($row['district_name'] ?? null);
                $village = $this->nullIfEmpty($row['village'] ?? null);
                $address = $this->nullIfEmpty($row['address'] ?? null) ?? $regency ?? 'Kota Jambi';

                $districtId = $this->resolveDistrictId($districtName, $regency, $address);
                if ($districtId === null) {
                    $skipped++;
                    continue;
                }
                $categoryId = $this->resolveCategoryId($this->nullIfEmpty($row['category'] ?? null));

                $companySlug = Str::slug($companyName) ?: 'perusahaan-'.Str::random(5);
                $company = Company::query()->firstOrCreate(
                    ['slug' => $companySlug],
                    [
                        'name' => $companyName,
                        'address' => $address,
                        'district_id' => $districtId,
                        'village' => $village,
                    ]
                );

                $logoUrl = $this->nullIfEmpty($row['company_logo_url'] ?? $row['logo_url'] ?? null);
                if ($downloadLogos && $logoUrl !== null && empty($company->logo)) {
                    $savedLogoPath = $this->downloadSafeLogo($logoUrl, $company->slug);
                    if ($savedLogoPath !== null) {
                        $company->update(['logo' => $savedLogoPath]);
                        $logosSaved++;
                    }
                }

                $baseSlug = Str::slug($title.' '.$companyName) ?: 'loker';
                $slug = $baseSlug;
                $counter = 2;
                while (Job::withTrashed()->where('slug', $slug)->exists()) {
                    $slug = $baseSlug.'-'.$counter++;
                }

                $salaryMin = is_numeric(trim((string) ($row['salary_min'] ?? ''))) ? (int) $row['salary_min'] : null;
                $salaryMax = is_numeric(trim((string) ($row['salary_max'] ?? ''))) ? (int) $row['salary_max'] : null;
                $vacancies = is_numeric(trim((string) ($row['vacancies'] ?? ''))) ? max(1, (int) $row['vacancies']) : 1;
                $scamScore = is_numeric(trim((string) ($row['scam_risk_score'] ?? ''))) ? (int) $row['scam_risk_score'] : 0;

                $jobType = JobType::tryFrom((string) $this->nullIfEmpty($row['job_type'] ?? null))?->value
                    ?? JobType::FullTime->value;
                $workSystem = WorkSystem::tryFrom((string) $this->nullIfEmpty($row['work_system'] ?? null))?->value
                    ?? WorkSystem::Onsite->value;

                $expiresAt = now()->addDays(30);
                $expiresRaw = $this->nullIfEmpty($row['expires_at'] ?? null);
                if ($expiresRaw !== null) {
                    try {
                        $expiresAt = Carbon::parse($expiresRaw)->endOfDay();
                    } catch (Throwable) {
                        $expiresAt = now()->addDays(30);
                    }
                }

                $sourceUrl = $this->nullIfEmpty($row['source_url'] ?? null);
                $apply = $this->resolveApply(
                    $this->nullIfEmpty($row['apply_method'] ?? null),
                    $this->nullIfEmpty($row['apply_contact'] ?? null),
                    $this->nullIfEmpty($row['apply_url'] ?? null) ?? $sourceUrl,
                    $this->nullIfEmpty($row['apply_instructions'] ?? null),
                );

                Job::query()->create([
                    'company_id' => $company->id,
                    'category_id' => $categoryId,
                    'district_id' => $districtId,
                    'village' => $village,
                    'title' => $title,
                    'slug' => $slug,
                    'description' => $this->nullIfEmpty($row['description'] ?? null) ?? $title,
                    'responsibilities' => $this->nullIfEmpty($row['responsibilities'] ?? null),
                    'requirements' => $this->nullIfEmpty($row['requirements'] ?? null),
                    'education' => $this->mapEducation($this->nullIfEmpty($row['education'] ?? null)),
                    'job_type' => $jobType,
                    'work_system' => $workSystem,
                    'working_hours' => $this->nullIfEmpty($row['working_hours'] ?? null),
                    'salary_min' => $salaryMin,
                    'salary_max' => $salaryMax,
                    'salary_disclosed' => $salaryMin !== null || $salaryMax !== null,
                    'address' => $address,
                    'vacancies' => $vacancies,
                    'apply_method' => $apply['apply_method'],
                    'apply_contact' => $apply['apply_contact'],
                    'apply_url' => $apply['apply_url'],
                    'apply_instructions' => $apply['apply_instructions'],
                    'source_url' => $sourceUrl,
                    'source_type' => JobSourceType::Manual->value,
                    'source_hash' => $sourceUrl !== null ? sha1($sourceUrl) : null,
                    'status' => $targetStatus->value,
                    'scam_risk_score' => $scamScore,
                    'scam_risk_notes' => $this->nullIfEmpty($row['scam_risk_notes'] ?? null),
                    'published_at' => $targetStatus === JobStatus::Published ? now() : null,
                    'expires_at' => $expiresAt,
                    'created_by' => $createdBy,
                ]);

                $imported++;
            }
        });

        return [
            'imported' => $imported,
            'skipped' => $skipped + $preview['rejected'],
            'logos_saved' => $logosSaved,
            'rejected' => $preview['rejected'],
        ];
    }

    /**
     * Validate required fields and confirm that each row has a resolvable Jambi location.
     *
     * @param  list<array<string, mixed>>  $rows
     * @return array{total: int, accepted: int, rejected: int, accepted_rows: list<array<string, mixed>>, reasons: list<string>}
     */
    public function previewRows(array $rows): array
    {
        $acceptedRows = [];
        $reasons = [];

        foreach ($rows as $index => $row) {
            $title = $this->nullIfEmpty($row['title'] ?? null);
            $companyName = $this->nullIfEmpty($row['company_name'] ?? null);
            $districtName = $this->nullIfEmpty($row['district_name'] ?? null);
            $regency = $this->nullIfEmpty($row['regency_name'] ?? null);
            $address = $this->nullIfEmpty($row['address'] ?? null);

            if ($title === null || $companyName === null) {
                $reasons[] = 'Baris '.($index + 2).': nama perusahaan atau judul lowongan kosong.';
                continue;
            }

            $locationText = strtolower(implode(' ', array_filter([$districtName, $regency, $address])));
            if ($this->containsOutOfJambiLocation($locationText)) {
                $reasons[] = 'Baris '.($index + 2).': lokasi menyebut wilayah di luar Provinsi Jambi.';
                continue;
            }

            if ($this->resolveDistrictId($districtName, $regency, $address) === null) {
                $reasons[] = 'Baris '.($index + 2).': lokasi tidak cukup jelas atau tidak cocok dengan wilayah Jambi.';
                continue;
            }

            $acceptedRows[] = $row;
        }

        return [
            'total' => count($rows),
            'accepted' => count($acceptedRows),
            'rejected' => count($rows) - count($acceptedRows),
            'accepted_rows' => $acceptedRows,
            'reasons' => array_slice($reasons, 0, 10),
        ];
    }

    private function containsOutOfJambiLocation(string $location): bool
    {
        foreach ([
            'bengkulu', 'sumatera selatan', 'sumsel', 'palembang', 'lampung', 'sumatera barat', 'sumbar',
            'sumatera utara', 'sumut', 'medan', 'aceh', 'riau', 'kepulauan riau', 'kepri', 'jakarta', 'dki jakarta',
            'jawa barat', 'jawa tengah', 'jawa timur', 'banten', 'yogyakarta', 'kalimantan', 'pontianak', 'samarinda',
            'sulawesi', 'makassar', 'papua', 'bali', 'ntb', 'ntt', 'maluku', 'gorontalo', 'manado',
        ] as $outside) {
            if (str_contains($location, $outside)) {
                return true;
            }
        }

        return false;
    }

    private function nullIfEmpty(mixed $val): ?string
    {
        if (! is_string($val) && ! is_numeric($val)) {
            return null;
        }
        $trimmed = trim((string) $val);

        return $trimmed !== '' ? $trimmed : null;
    }

    private function mapEducation(?string $raw): ?string
    {
        if ($raw === null) {
            return null;
        }
        $upper = strtoupper($raw);
        if (str_contains($upper, 'SMP')) {
            return EducationLevel::Smp->value;
        }
        if (str_contains($upper, 'SMA') || str_contains($upper, 'SMK')) {
            return EducationLevel::SmaSmk->value;
        }
        if (str_contains($upper, 'D3')) {
            return EducationLevel::Diploma->value;
        }
        if (str_contains($upper, 'S1')) {
            return EducationLevel::Sarjana->value;
        }
        if (str_contains($upper, 'ANY')) {
            return EducationLevel::Any->value;
        }

        return EducationLevel::tryFrom(strtolower($raw))?->value ?? EducationLevel::Any->value;
    }

    private function resolveDistrictId(?string $districtName, ?string $regencyName, ?string $address): ?int
    {
        if ($districtName !== null) {
            $direct = District::query()->where('name', 'like', '%'.$districtName.'%')->first();
            if ($direct) {
                return $direct->id;
            }
        }

        $joined = strtolower(implode(' ', array_filter([$districtName, $regencyName, $address])));
        $keywordMap = [
            'telanaipura' => 'Telanaipura',
            'danau sipin' => 'Danau Sipin',
            'jbc' => 'Danau Sipin',
            'kota baru' => 'Kota Baru',
            'paal 6' => 'Kota Baru',
            'kenali' => 'Kota Baru',
            'mayang' => 'Alam Barajo',
            'alam barajo' => 'Alam Barajo',
            'jambi selatan' => 'Jambi Selatan',
            'jambi timur' => 'Jambi Timur',
            'jelutung' => 'Jelutung',
            'paal merah' => 'Paal Merah',
            'kumpeh ulu' => 'Kumpeh Ulu',
            'muaro jambi' => 'Sekernan',
            'muara bungo' => 'Pasar Muara Bungo',
            'bungo' => 'Pasar Muara Bungo',
            'sarolangun' => 'Sarolangun',
            'rimbo bujang' => 'Rimbo Bujang',
            'tebo' => 'Tebo Tengah',
            'merangin' => 'Bangko',
            'bangko' => 'Bangko',
            'kerinci' => 'Kayu Aro',
            'sungai penuh' => 'Sungai Penuh',
            'tanjung jabung barat' => 'Tungkal Ilir',
            'tanjung jabung timur' => 'Muara Sabak Barat',
            'batanghari' => 'Muara Bulian',
        ];

        foreach ($keywordMap as $needle => $targetDistrict) {
            if (str_contains($joined, $needle)) {
                $found = District::query()->where('name', 'like', '%'.$targetDistrict.'%')->first();
                if ($found) {
                    return $found->id;
                }
            }
        }

        if (str_contains($joined, 'provinsi jambi') || preg_match('/\bjambi\b/', $joined) === 1) {
            return District::query()->where('name', 'like', '%Pasar Jambi%')->value('id');
        }

        return null;
    }

    private function resolveCategoryId(?string $categoryName): int
    {
        $name = $categoryName ?? 'Admin';
        $canonicalMap = [
            'Administrasi' => 'Admin',
            'Administrasi & Perkantoran' => 'Admin',
            'Administrasi dan Sekretaris' => 'Admin',
            'Teknologi Informasi' => 'IT / Teknologi',
            'Sales dan Marketing' => 'Pemasaran & Penjualan',
            'Keuangan dan Pembiayaan' => 'Keuangan & Akuntansi',
            'Teknik dan Engineering' => 'Teknik & Operasional',
            'Teknik & Konstruksi' => 'Teknik & Operasional',
            'Teknik dan Operasional' => 'Teknik & Operasional',
        ];

        $target = $canonicalMap[$name] ?? $name;

        $existing = JobCategory::query()->where('name', $target)->first();
        if ($existing) {
            return $existing->id;
        }

        return JobCategory::query()->firstOrCreate(
            ['slug' => 'admin'],
            ['name' => 'Admin', 'is_active' => true, 'sort_order' => 1]
        )->id;
    }

    /**
     * @return array{apply_method: string, apply_contact: ?string, apply_url: ?string, apply_instructions: ?string}
     */
    private function resolveApply(?string $methodRaw, ?string $contactRaw, ?string $urlRaw, ?string $instructionsRaw): array
    {
        $method = strtolower((string) $methodRaw);
        $contact = (string) $contactRaw;
        $url = (string) $urlRaw;
        $instructions = (string) $instructionsRaw;

        if (str_contains($method, 'whatsapp')) {
            $wa = null;
            if (preg_match('/(?:WA\s*:\s*)?(\+?62|0)[0-9\-\s]{7,15}/i', $contact, $m)) {
                $wa = preg_replace('/[^0-9+]/', '', $m[0]);
            }
            if (str_contains($method, ',') && $contact !== '') {
                $instructions = trim($instructions.($instructions !== '' ? "\n\n" : '').'Kontak lamaran: '.$contact);
            }

            return [
                'apply_method' => ApplyMethod::Whatsapp->value,
                'apply_contact' => $wa ?: ($contact !== '' ? $contact : null),
                'apply_url' => $url !== '' ? $url : null,
                'apply_instructions' => $instructions !== '' ? $instructions : null,
            ];
        }

        if (str_contains($method, 'email')) {
            $email = null;
            if (preg_match('/[A-Z0-9._%+\-]+@[A-Z0-9.\-]+\.[A-Z]{2,}/i', $contact, $m)) {
                $email = $m[0];
            }

            return [
                'apply_method' => ApplyMethod::Email->value,
                'apply_contact' => $email ?: ($contact !== '' ? $contact : null),
                'apply_url' => $url !== '' ? $url : null,
                'apply_instructions' => $instructions !== '' ? $instructions : null,
            ];
        }

        return [
            'apply_method' => ApplyMethod::ExternalUrl->value,
            'apply_contact' => $contact !== '' ? $contact : null,
            'apply_url' => $url !== '' ? $url : ($contact !== '' ? $contact : null),
            'apply_instructions' => $instructions !== '' ? $instructions : null,
        ];
    }

    private function downloadSafeLogo(string $url, string $companySlug): ?string
    {
        $parts = parse_url($url);
        $scheme = strtolower((string) ($parts['scheme'] ?? ''));
        $host = strtolower((string) ($parts['host'] ?? ''));

        if (! in_array($scheme, ['http', 'https'], true) || $host === '' || in_array($host, ['localhost', '127.0.0.1', '::1'], true)) {
            return null;
        }

        $ip = gethostbyname($host);
        if ($ip !== $host && filter_var($ip, FILTER_VALIDATE_IP, FILTER_FLAG_NO_PRIV_RANGE | FILTER_FLAG_NO_RES_RANGE) === false) {
            return null;
        }

        try {
            $response = Http::timeout(10)->get($url);
            if (! $response->successful()) {
                return null;
            }

            $body = $response->body();
            $mime = (new \finfo(FILEINFO_MIME_TYPE))->buffer($body);
            $ext = match ($mime) {
                'image/webp' => 'webp',
                'image/png' => 'png',
                'image/jpeg', 'image/jpg' => 'jpg',
                default => null,
            };

            if ($ext === null) {
                return null;
            }

            $path = "companies/logos/{$companySlug}.{$ext}";
            Storage::disk('public')->put($path, $body);

            return $path;
        } catch (Throwable) {
            return null;
        }
    }
}
