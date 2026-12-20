<?php

namespace App\Services\Ai;

class MockAiProvider implements AiProviderInterface
{
    public function name(): string
    {
        return 'mock';
    }

    public function generate(string $systemPrompt, string $userPrompt, array $options = []): array
    {
        $source = [];
        if (str_contains($userPrompt, "DATA_SUMBER_JSON:\n")) {
            $jsonPart = trim((string) explode("DATA_SUMBER_JSON:\n", $userPrompt, 2)[1]);
            $decoded = json_decode($jsonPart, true);
            if (is_array($decoded)) {
                $source = $decoded;
            }
        }

        $candidate = is_array($source['candidate'] ?? null) ? $source['candidate'] : [];
        $targetJob = is_array($source['target_job'] ?? null) ? $source['target_job'] : null;

        $fullName = trim((string) ($candidate['full_name'] ?? 'Pelamar KerjaJambi'));
        $email = trim((string) ($candidate['email'] ?? ''));
        $phone = trim((string) ($candidate['phone'] ?? ''));
        $location = trim((string) ($candidate['location'] ?? ''));
        $headline = trim((string) ($candidate['headline'] ?? ($targetJob['title'] ?? 'Kandidat Profesional Jambi')));
        $rawText = trim((string) ($candidate['raw_text'] ?? ''));
        $summary = trim((string) ($candidate['summary'] ?? ''));

        if ($summary === '' && $rawText !== '') {
            $summary = 'Ringkasan pelamar disusun ulang secara rapi dalam format ATS satu kolom berdasarkan berkas asli yang diunggah.';
        } elseif ($summary === '') {
            $summary = 'Profil kandidat disusun sesuai informasi resmi yang diisi oleh pelamar tanpa penambahan klaim yang tidak tertulis.';
        }

        $skills = $this->splitItems($candidate['skills'] ?? '');
        if ($skills === [] && $rawText !== '') {
            $skills = $this->extractKeywordsFromText($rawText);
        }

        $experiences = [];
        $experienceText = trim((string) ($candidate['experience'] ?? ''));
        if ($experienceText !== '') {
            foreach ($this->splitLines($experienceText) as $line) {
                $experiences[] = [
                    'role' => $line,
                    'company' => '',
                    'period' => '',
                    'highlights' => [],
                ];
            }
        } elseif ($rawText !== '') {
            $lines = array_slice($this->splitLines($rawText), 0, 5);
            if ($lines !== []) {
                $experiences[] = [
                    'role' => 'Ringkasan Pengalaman dari Berkas',
                    'company' => '',
                    'period' => '',
                    'highlights' => $lines,
                ];
            }
        }

        $education = [];
        $educationText = trim((string) ($candidate['education'] ?? ''));
        if ($educationText !== '') {
            foreach ($this->splitLines($educationText) as $line) {
                $education[] = [
                    'institution' => $line,
                    'degree' => '',
                    'period' => '',
                    'details' => '',
                ];
            }
        }

        $certifications = $this->splitLines((string) ($candidate['certifications'] ?? ''));

        $notes = [
            'Susunan sudah menggunakan satu kolom bersih agar mudah dibaca sistem ATS.',
        ];
        if ($targetJob !== null && filled($targetJob['title'] ?? null)) {
            $notes[] = 'Judul dan ringkasan disesuaikan dengan posisi sasaran: '.trim((string) $targetJob['title']).'.';
        }

        $output = [
            'full_name' => $fullName,
            'headline' => $headline,
            'email' => $email,
            'phone' => $phone,
            'location' => $location,
            'summary' => $summary,
            'skills' => $skills,
            'experiences' => $experiences,
            'education' => $education,
            'certifications' => $certifications,
            'ats_notes' => $notes,
        ];

        return [
            'content' => (string) json_encode($output, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES),
            'model' => 'mock-v1',
            'input_tokens' => (int) ceil(strlen($userPrompt) / 4),
            'output_tokens' => 250,
            'estimated_cost_usd' => 0.0,
        ];
    }

    public function analyzeImage(string $systemPrompt, string $userPrompt, string $base64Image, string $mimeType, array $options = []): array
    {
        return [
            'content' => '{}',
            'model' => 'mock-vision-v1',
            'input_tokens' => 0,
            'output_tokens' => 0,
            'estimated_cost_usd' => 0.0,
        ];
    }

    /**
     * @return list<string>
     */
    private function splitItems(mixed $raw): array
    {
        if (is_array($raw)) {
            return array_values(array_filter(array_map('trim', $raw), fn (string $v): bool => $v !== ''));
        }

        $parts = preg_split('/[\r\n,;]+/', (string) $raw) ?: [];

        return array_values(array_filter(array_map('trim', $parts), fn (string $v): bool => $v !== ''));
    }

    /**
     * @return list<string>
     */
    private function splitLines(string $raw): array
    {
        $lines = preg_split('/\r\n|\r|\n/', $raw) ?: [];

        return array_values(array_filter(array_map('trim', $lines), fn (string $v): bool => $v !== ''));
    }

    /**
     * @return list<string>
     */
    private function extractKeywordsFromText(string $text): array
    {
        $known = ['Excel', 'Word', 'Administrasi', 'Kasir', 'POS', 'Barista', 'Customer Service', 'Akuntansi', 'Desain Grafis', 'Logistik'];
        $found = [];

        foreach ($known as $keyword) {
            if (stripos($text, $keyword) !== false) {
                $found[] = $keyword;
            }
        }

        return $found;
    }
}
