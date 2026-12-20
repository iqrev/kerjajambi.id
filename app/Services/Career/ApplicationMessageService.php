<?php

namespace App\Services\Career;

use App\Models\Job;
use App\Services\Ai\AiManager;
use App\Services\Ai\Prompts\ApplicationMessagePromptV1;
use Throwable;

class ApplicationMessageService
{
    public function __construct(
        private readonly AiManager $aiManager,
    ) {}

    /**
     * Generate a clean WhatsApp or Email application message for a given job.
     *
     * @return array{channel: string, subject: string, body: string}
     */
    public function generate(Job $job, string $applicantName, string $channel = 'whatsapp', string $applicantSummary = ''): array
    {
        $job->loadMissing(['company', 'district']);

        $resolvedChannel = in_array($channel, ['whatsapp', 'email'], true) ? $channel : 'whatsapp';
        $cleanName = $this->sanitize($applicantName);
        $cleanSummary = $this->sanitize($applicantSummary);
        $companyName = $job->company?->name ?? 'Bapak/Ibu HRD';

        if (strtolower((string) config('kerjajambi.ai.provider', 'mock')) !== 'mock') {
            try {
                $ai = $this->aiManager->generateJson(
                    feature: 'application_message',
                    promptVersion: ApplicationMessagePromptV1::VERSION,
                    systemPrompt: ApplicationMessagePromptV1::systemPrompt(),
                    userPrompt: ApplicationMessagePromptV1::userPrompt([
                        'channel' => $resolvedChannel,
                        'applicant_name' => $cleanName,
                        'applicant_summary' => $cleanSummary,
                        'job_title' => $job->title,
                        'company_name' => $companyName,
                        'location' => $job->shortLocation(),
                    ]),
                );

                $body = $this->sanitize((string) ($ai['data']['body'] ?? ''));
                $subject = $this->sanitize((string) ($ai['data']['subject'] ?? ''));

                if ($body !== '') {
                    return [
                        'channel' => $resolvedChannel,
                        'subject' => $resolvedChannel === 'email'
                            ? ($subject !== '' ? $subject : "Lamaran Kerja {$job->title} - {$cleanName}")
                            : '',
                        'body' => $body,
                    ];
                }
            } catch (Throwable) {
                // Fall back to deterministic template if AI provider fails.
            }
        }

        return $this->buildDeterministicTemplate($job, $companyName, $cleanName, $resolvedChannel, $cleanSummary);
    }

    /**
     * @return array{channel: string, subject: string, body: string}
     */
    private function buildDeterministicTemplate(Job $job, string $companyName, string $applicantName, string $channel, string $summary): array
    {
        $summarySentence = $summary !== '' ? " {$summary}." : '';

        if ($channel === 'email') {
            $subject = $this->sanitize("Lamaran Kerja Posisi {$job->title} - {$applicantName}");
            $body = $this->sanitize(implode("\n\n", [
                'Yth. Tim Rekrutmen '.$companyName.',',
                "Perkenalkan, saya {$applicantName}. Melalui pesan ini saya bermaksud mengajukan lamaran untuk posisi {$job->title} di {$companyName} ({$job->shortLocation()}) yang informasinya saya temukan di KerjaJambi.{$summarySentence}",
                'Sebagai bahan pertimbangan, saya melampirkan CV dan dokumen pendukung pada email ini. Besar harapan saya untuk dapat mengikuti tahapan seleksi selanjutnya.',
                "Hormat saya,\n{$applicantName}",
            ]));

            return [
                'channel' => 'email',
                'subject' => $subject,
                'body' => $body,
            ];
        }

        $body = $this->sanitize(
            "Halo Bapak/Ibu HRD {$companyName}, perkenalkan saya {$applicantName}. "
            ."Saya melihat lowongan posisi {$job->title} di KerjaJambi dan tertarik untuk melamar.{$summarySentence} "
            .'Apakah lowongan ini masih dibuka dan ke mana saya bisa mengirimkan berkas CV? Terima kasih.'
        );

        return [
            'channel' => 'whatsapp',
            'subject' => '',
            'body' => $body,
        ];
    }

    private function sanitize(string $text): string
    {
        $clean = str_replace(['—', '–'], ['-', '-'], $text);

        return trim((string) (preg_replace('/[ \t]+/', ' ', $clean) ?? $clean));
    }
}
