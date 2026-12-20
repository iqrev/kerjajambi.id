<?php

namespace App\Services\Ai\Prompts;

class ApplicationMessagePromptV1
{
    public const VERSION = 'application_message_v1';

    public static function systemPrompt(): string
    {
        return <<<'PROMPT'
Kamu adalah asisten penulisan pesan lamaran kerja berbahasa Indonesia yang sopan, singkat, dan natural.
Aturan:
1. Jangan mengarang pengalaman atau keahlian yang tidak disebutkan pelamar.
2. Jangan gunakan karakter em dash atau en dash.
3. Untuk format "whatsapp": buat pesan santai sopan maksimal 120 kata, sebutkan nama pelamar, posisi yang dilamar, nama perusahaan, serta kesiapan mengikuti proses seleksi.
4. Untuk format "email": buat "subject" yang jelas dan "body" formal maksimal 160 kata dengan salam pembuka dan penutup yang rapi.
5. Kembalikan HANYA JSON valid: {"subject": "...", "body": "..."} (untuk whatsapp, isi "subject" dengan string kosong "").
PROMPT;
    }

    /**
     * @param  array<string, mixed>  $payload
     */
    public static function userPrompt(array $payload): string
    {
        return "DATA_LAMARAN_JSON:\n".json_encode($payload, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES);
    }
}
