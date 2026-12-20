<?php

namespace App\Services\Cv;

use DOMDocument;
use DOMXPath;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\ValidationException;
use RuntimeException;
use Smalot\PdfParser\Parser;
use Throwable;
use ZipArchive;

class CvTextExtractorService
{
    /**
     * Validate uploaded CV binary MIME type via finfo and return normalized extension ('pdf' or 'docx').
     */
    public function validateUploadedFile(UploadedFile $file): string
    {
        $maxKb = (int) config('kerjajambi.cv.max_upload_kb', 2048);
        $size = (int) ($file->getSize() ?: 0);

        if ($size <= 0 || $size > ($maxKb * 1024)) {
            throw ValidationException::withMessages([
                'cv_file' => 'Ukuran berkas CV maksimal 2 MB.',
            ]);
        }

        $realPath = $file->getRealPath();
        if (! is_string($realPath) || $realPath === '' || ! is_file($realPath)) {
            throw ValidationException::withMessages([
                'cv_file' => 'Berkas CV tidak dapat dibaca.',
            ]);
        }

        $finfo = new \finfo(FILEINFO_MIME_TYPE);
        $mime = (string) $finfo->file($realPath);

        if ($mime === 'application/pdf') {
            return 'pdf';
        }

        if (in_array($mime, [
            'application/vnd.openxmlformats-officedocument.wordprocessingml.document',
            'application/zip',
            'application/octet-stream',
        ], true) && $this->isValidDocxArchive($realPath)) {
            return 'docx';
        }

        throw ValidationException::withMessages([
            'cv_file' => 'Format berkas harus berupa PDF atau DOCX asli dengan ukuran maksimal 2 MB.',
        ]);
    }

    public function extractFromUploadedFile(UploadedFile $file): string
    {
        $ext = $this->validateUploadedFile($file);
        $realPath = $file->getRealPath();

        if (! is_string($realPath) || $realPath === '' || ! is_file($realPath)) {
            return '';
        }

        try {
            $rawText = match ($ext) {
                'pdf' => $this->extractPdfText($realPath),
                'docx' => $this->extractDocxText($realPath),
                default => '',
            };
        } catch (Throwable) {
            return '';
        }

        $normalized = $this->normalizeText($rawText);

        return mb_strlen($normalized) > 4000 ? mb_substr($normalized, 0, 4000) : $normalized;
    }

    /**
     * Build a local non-AI preview structure so applicants can inspect the watermarked 1-column layout before paying.
     *
     * @param  array<string, mixed>  $input
     * @return array{
     *     is_sample: bool,
     *     full_name: string,
     *     headline: string,
     *     email: string,
     *     phone: string,
     *     location: string,
     *     summary: string,
     *     skills: list<string>,
     *     experiences: list<string>,
     *     education: list<string>,
     *     certifications: list<string>
     * }
     */
    public function buildPreviewData(array $input, ?string $uploadedText = null, ?string $targetJobTitle = null): array
    {
        $name = $this->cleanPreviewLine((string) ($input['customer_name'] ?? ''));
        $email = $this->cleanPreviewLine((string) ($input['customer_email'] ?? ''));
        $phone = $this->cleanPreviewLine((string) ($input['customer_phone'] ?? ''));
        $headline = $this->cleanPreviewLine((string) ($input['manual_headline'] ?? ''));
        $location = $this->cleanPreviewLine((string) ($input['manual_location'] ?? ''));
        $summary = $this->cleanPreviewLine((string) ($input['manual_summary'] ?? ''));
        $skills = $this->splitPreviewItems((string) ($input['manual_skills'] ?? ''));
        $experiences = $this->splitPreviewLines((string) ($input['manual_experience'] ?? ''));
        $education = $this->splitPreviewLines((string) ($input['manual_education'] ?? ''));
        $certifications = $this->splitPreviewLines((string) ($input['manual_certifications'] ?? ''));
        $cleanUploaded = trim((string) $uploadedText);

        $hasUserData = $name !== ''
            || $headline !== ''
            || $summary !== ''
            || $skills !== []
            || $experiences !== []
            || $education !== []
            || $certifications !== []
            || $cleanUploaded !== '';

        if (! $hasUserData) {
            return [
                'is_sample' => true,
                'full_name' => 'Rahmat Hidayat',
                'headline' => $targetJobTitle ?: 'Staf Administrasi Operasional',
                'email' => 'rahmat.hidayat@contoh.id',
                'phone' => '0812-xxxx-xxxx',
                'location' => 'Telanaipura, Kota Jambi',
                'summary' => 'Lulusan S1 Manajemen dengan pengalaman 2 tahun mengelola administrasi kantor, pencatatan kas harian, dan pelaporan stok secara rapi.',
                'skills' => ['Microsoft Excel', 'Administrasi Kantor', 'Pencatatan Kas', 'Komunikasi Tim'],
                'experiences' => [
                    'Staf Administrasi di PT Contoh Maju Jambi (2023 - 2025)',
                    'Magang Operasional di CV Contoh Jaya (2022)',
                ],
                'education' => [
                    'S1 Manajemen, Universitas Jambi (2019 - 2023)',
                ],
                'certifications' => [
                    'Pelatihan Administrasi Perkantoran BNSP (2023)',
                ],
            ];
        }

        if ($cleanUploaded !== '' && $experiences === []) {
            $experiences = array_slice($this->splitPreviewLines($cleanUploaded), 0, 8);
        }

        if ($cleanUploaded !== '' && $summary === '') {
            $summary = 'Ringkasan otomatis dari berkas CV kamu. Versi lengkap dan rapi tanpa watermark akan disusun oleh AI setelah pembayaran.';
        }

        return [
            'is_sample' => false,
            'full_name' => $name !== '' ? $name : 'Nama Lengkap Kamu',
            'headline' => $headline !== '' ? $headline : ($targetJobTitle ?: ''),
            'email' => $email,
            'phone' => $phone,
            'location' => $location,
            'summary' => $summary,
            'skills' => $skills,
            'experiences' => $experiences,
            'education' => $education,
            'certifications' => $certifications,
        ];
    }

    public function extractFromPrivateDisk(string $relativePath): string
    {
        $disk = Storage::disk('private_cv');
        if (! $disk->exists($relativePath)) {
            throw new RuntimeException('Original CV file is missing on private storage.');
        }

        $fullPath = $disk->path($relativePath);
        $ext = strtolower(pathinfo($relativePath, PATHINFO_EXTENSION));

        $rawText = match ($ext) {
            'pdf' => $this->extractPdfText($fullPath),
            'docx' => $this->extractDocxText($fullPath),
            default => throw new RuntimeException("Unsupported CV file extension: {$ext}"),
        };

        $normalized = $this->normalizeText($rawText);

        if (mb_strlen($normalized) > 15000) {
            return mb_substr($normalized, 0, 15000);
        }

        return $normalized;
    }

    private function normalizeText(string $rawText): string
    {
        $normalized = preg_replace('/[^\S\r\n]+/', ' ', $rawText) ?? $rawText;

        return preg_replace('/(\r\n|\r|\n){3,}/', "\n\n", trim($normalized)) ?? trim($normalized);
    }

    private function cleanPreviewLine(string $value): string
    {
        return trim(str_replace(['—', '–'], ['-', '-'], $value));
    }

    /**
     * @return list<string>
     */
    private function splitPreviewItems(string $raw): array
    {
        $parts = preg_split('/[\r\n,;]+/', $this->cleanPreviewLine($raw)) ?: [];

        return array_values(array_filter(array_map('trim', $parts), fn (string $v): bool => $v !== ''));
    }

    /**
     * @return list<string>
     */
    private function splitPreviewLines(string $raw): array
    {
        $lines = preg_split('/\r\n|\r|\n/', $this->cleanPreviewLine($raw)) ?: [];

        return array_values(array_filter(array_map('trim', $lines), fn (string $v): bool => $v !== ''));
    }

    private function extractPdfText(string $fullPath): string
    {
        $parser = new Parser;
        $pdf = $parser->parseFile($fullPath);

        return (string) $pdf->getText();
    }

    private function extractDocxText(string $fullPath): string
    {
        $zip = new ZipArchive;
        if ($zip->open($fullPath) !== true) {
            throw new RuntimeException('Unable to open DOCX archive.');
        }

        $xmlContent = $zip->getFromName('word/document.xml');
        $zip->close();

        if (! is_string($xmlContent) || $xmlContent === '') {
            throw new RuntimeException('DOCX archive does not contain word/document.xml.');
        }

        $dom = new DOMDocument;
        $dom->resolveExternals = false;
        $dom->substituteEntities = false;

        if (! $dom->loadXML($xmlContent, LIBXML_NONET | LIBXML_NOERROR | LIBXML_NOWARNING)) {
            throw new RuntimeException('Invalid XML inside DOCX document.');
        }

        $xpath = new DOMXPath($dom);
        $xpath->registerNamespace('w', 'http://schemas.openxmlformats.org/wordprocessingml/2006/main');

        $paragraphs = [];
        $nodes = $xpath->query('//w:p');
        if ($nodes !== false) {
            foreach ($nodes as $paragraphNode) {
                $textParts = [];
                $textNodes = $xpath->query('.//w:t', $paragraphNode);
                if ($textNodes !== false) {
                    foreach ($textNodes as $textNode) {
                        $textParts[] = $textNode->textContent;
                    }
                }
                $line = trim(implode('', $textParts));
                if ($line !== '') {
                    $paragraphs[] = $line;
                }
            }
        }

        return implode("\n", $paragraphs);
    }

    private function isValidDocxArchive(string $fullPath): bool
    {
        $zip = new ZipArchive;
        if ($zip->open($fullPath) !== true) {
            return false;
        }

        $hasDocumentXml = $zip->locateName('word/document.xml') !== false;
        $zip->close();

        return $hasDocumentXml;
    }
}
