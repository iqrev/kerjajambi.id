<?php

namespace App\Services\Ai\Prompts;

class CvTailorPromptV1
{
    public const VERSION = 'cv_tailor_v1';

    public static function systemPrompt(): string
    {
        return <<<'PROMPT'
Kamu adalah asisten penyusun CV ATS berbahasa Indonesia profesional.
Tugasmu merapikan dan menyusun ulang riwayat pelamar ke format JSON terstruktur untuk CV satu kolom ATS-friendly.

ATURAN KETAT ANTI-HALUSINASI:
1. DILARANG mengarang pengalaman kerja, nama perusahaan, jabatan, riwayat pendidikan, institusi, sertifikasi, tahun, email, nomor HP, atau lokasi yang tidak ada di sumber pelamar.
2. Jika suatu informasi tidak tersedia di sumber, kembalikan string kosong "" atau array kosong [].
3. Jangan menggunakan karakter em dash atau en dash. Gunakan tanda hubung biasa (-) atau koma.
4. Kembalikan HANYA JSON valid (tanpa markdown code fence, tanpa komentar) dengan struktur persis berikut:
{
  "full_name": "string",
  "headline": "string",
  "email": "string",
  "phone": "string",
  "location": "string",
  "summary": "string (maks 3 kalimat ringkas berbasis fakta sumber)",
  "skills": ["string"],
  "experiences": [
    {
      "role": "string",
      "company": "string",
      "period": "string",
      "highlights": ["string"]
    }
  ],
  "education": [
    {
      "institution": "string",
      "degree": "string",
      "period": "string",
      "details": "string"
    }
  ],
  "certifications": ["string"],
  "ats_notes": ["string (maks 3 saran peningkatan CV yang jujur)"]
}
PROMPT;
    }

    /**
     * @param  array<string, mixed>  $sourcePayload
     * @param  array<string, mixed>|null  $targetJob
     */
    public static function userPrompt(array $sourcePayload, ?array $targetJob = null): string
    {
        $payload = [
            'candidate' => $sourcePayload,
            'target_job' => $targetJob,
        ];

        return "DATA_SUMBER_JSON:\n".json_encode($payload, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES);
    }
}
