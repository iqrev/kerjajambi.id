<?php

namespace App\Services\Cv;

use App\Enums\CvInputMode;
use App\Models\CvGeneration;
use App\Services\Ai\AiManager;
use App\Services\Ai\Prompts\CvTailorPromptV1;

class CvTailorService
{
    public function __construct(
        private readonly AiManager $aiManager,
        private readonly CvTextExtractorService $extractor,
    ) {}

    /**
     * Tailor an uploaded or manual CV for an optional target job without inventing facts.
     *
     * @return array{cv_data: array<string, mixed>, provider: string, model: string}
     */
    public function tailor(CvGeneration $cv): array
    {
        $sourcePayload = [
            'full_name' => $cv->customer_name,
            'email' => $cv->customer_email,
            'phone' => $cv->customer_phone,
        ];

        if ($cv->input_mode === CvInputMode::Upload && filled($cv->original_file_path)) {
            $sourcePayload['raw_text'] = $this->extractor->extractFromPrivateDisk((string) $cv->original_file_path);
        } elseif ($cv->input_mode === CvInputMode::Manual && is_array($cv->manual_input_payload)) {
            $manual = $cv->manual_input_payload;
            $sourcePayload['headline'] = (string) ($manual['headline'] ?? '');
            $sourcePayload['location'] = (string) ($manual['location'] ?? '');
            $sourcePayload['summary'] = (string) ($manual['summary'] ?? '');
            $sourcePayload['skills'] = (string) ($manual['skills'] ?? '');
            $sourcePayload['experience'] = (string) ($manual['experience'] ?? '');
            $sourcePayload['education'] = (string) ($manual['education'] ?? '');
            $sourcePayload['certifications'] = (string) ($manual['certifications'] ?? '');
        }

        $targetJob = null;
        if ($cv->job !== null) {
            $targetJob = [
                'title' => $cv->job->title,
                'company' => $cv->job->company?->name,
                'location' => $cv->job->shortLocation(),
                'requirements' => mb_substr(strip_tags((string) $cv->job->requirements), 0, 1500),
            ];
        }

        $response = $this->aiManager->generateJson(
            feature: 'cv_tailor',
            promptVersion: CvTailorPromptV1::VERSION,
            systemPrompt: CvTailorPromptV1::systemPrompt(),
            userPrompt: CvTailorPromptV1::userPrompt($sourcePayload, $targetJob),
        );

        return [
            'cv_data' => $this->normalizeResult($response['data'], $cv),
            'provider' => $response['provider'],
            'model' => $response['model'],
        ];
    }

    /**
     * @param  array<string, mixed>  $data
     * @return array<string, mixed>
     */
    private function normalizeResult(array $data, CvGeneration $cv): array
    {
        $skills = [];
        if (is_array($data['skills'] ?? null)) {
            foreach ($data['skills'] as $skill) {
                $clean = $this->cleanText((string) $skill);
                if ($clean !== '') {
                    $skills[] = $clean;
                }
            }
        }

        $experiences = [];
        if (is_array($data['experiences'] ?? null)) {
            foreach ($data['experiences'] as $exp) {
                if (! is_array($exp)) {
                    continue;
                }
                $role = $this->cleanText((string) ($exp['role'] ?? ''));
                $company = $this->cleanText((string) ($exp['company'] ?? ''));
                $period = $this->cleanText((string) ($exp['period'] ?? ''));
                $highlights = [];
                if (is_array($exp['highlights'] ?? null)) {
                    foreach ($exp['highlights'] as $line) {
                        $clean = $this->cleanText((string) $line);
                        if ($clean !== '') {
                            $highlights[] = $clean;
                        }
                    }
                }
                if ($role !== '' || $company !== '' || $highlights !== []) {
                    $experiences[] = [
                        'role' => $role,
                        'company' => $company,
                        'period' => $period,
                        'highlights' => $highlights,
                    ];
                }
            }
        }

        $education = [];
        if (is_array($data['education'] ?? null)) {
            foreach ($data['education'] as $edu) {
                if (! is_array($edu)) {
                    continue;
                }
                $institution = $this->cleanText((string) ($edu['institution'] ?? ''));
                $degree = $this->cleanText((string) ($edu['degree'] ?? ''));
                $period = $this->cleanText((string) ($edu['period'] ?? ''));
                $details = $this->cleanText((string) ($edu['details'] ?? ''));
                if ($institution !== '' || $degree !== '') {
                    $education[] = [
                        'institution' => $institution,
                        'degree' => $degree,
                        'period' => $period,
                        'details' => $details,
                    ];
                }
            }
        }

        $certifications = [];
        if (is_array($data['certifications'] ?? null)) {
            foreach ($data['certifications'] as $cert) {
                $clean = $this->cleanText((string) $cert);
                if ($clean !== '') {
                    $certifications[] = $clean;
                }
            }
        }

        $atsNotes = [];
        if (is_array($data['ats_notes'] ?? null)) {
            foreach ($data['ats_notes'] as $note) {
                $clean = $this->cleanText((string) $note);
                if ($clean !== '') {
                    $atsNotes[] = $clean;
                }
            }
        }

        $fullName = $this->cleanText((string) ($data['full_name'] ?? ''));

        return [
            'full_name' => $fullName !== '' ? $fullName : $this->cleanText($cv->customer_name),
            'headline' => $this->cleanText((string) ($data['headline'] ?? '')),
            'email' => $this->cleanText((string) ($data['email'] ?? $cv->customer_email)),
            'phone' => $this->cleanText((string) ($data['phone'] ?? $cv->customer_phone)),
            'location' => $this->cleanText((string) ($data['location'] ?? '')),
            'summary' => $this->cleanText((string) ($data['summary'] ?? '')),
            'skills' => $skills,
            'experiences' => $experiences,
            'education' => $education,
            'certifications' => $certifications,
            'ats_notes' => $atsNotes,
        ];
    }

    private function cleanText(string $value): string
    {
        $replaced = str_replace(['—', '–'], ['-', '-'], $value);

        return trim((string) (preg_replace('/\s+/', ' ', $replaced) ?? $replaced));
    }
}
