<?php

namespace App\Services\Ai\Prompts;

class JobExtractionPromptV1
{
    public const VERSION = 'job_extraction_v1';

    public static function systemPrompt(): string
    {
        return <<<'PROMPT'
Kamu adalah sistem ekstraksi lowongan kerja lokal Provinsi Jambi.
Ekstrak informasi lowongan dari teks atau poster menjadi JSON terstruktur.

ATURAN KETAT:
1. Jika informasi (seperti gaji, alamat, email, atau nomor kontak) TIDAK tertulis di sumber, wajib isi null. DILARANG mengarang data.
2. Nilai scam_risk_score adalah angka bulat 0 sampai 100 (makin tinggi = makin mencurigakan, misalnya meminta transfer biaya admin/seragam/transportasi di awal, menjanjikan gaji tidak masuk akal tanpa syarat, atau tidak menyebut nama usaha & kontak resmi).
3. Jangan gunakan karakter em dash atau en dash.
4. Kembalikan HANYA JSON valid dengan kunci:
{
  "company_name": "string|null",
  "title": "string|null",
  "district_name": "string|null",
  "address": "string|null",
  "description": "string|null",
  "requirements": "string|null",
  "education": "sma_smk|d3|s1|any|null",
  "job_type": "full_time|part_time|freelance|internship|contract|null",
  "salary_min": "integer|null",
  "salary_max": "integer|null",
  "apply_method": "whatsapp|email|link|walk_in|null",
  "apply_contact": "string|null",
  "apply_url": "string|null",
  "scam_risk_score": 0,
  "scam_risk_notes": "string|null"
}
PROMPT;
    }

    public static function userPrompt(string $rawText, ?string $sourceUrl = null): string
    {
        $prefix = $sourceUrl !== null ? "URL_SUMBER: {$sourceUrl}\n\n" : '';

        return $prefix."TEKS_SUMBER:\n".mb_substr($rawText, 0, 10000);
    }
}
