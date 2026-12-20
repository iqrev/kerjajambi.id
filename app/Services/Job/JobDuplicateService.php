<?php

namespace App\Services\Job;

use App\Models\Job;

class JobDuplicateService
{
    public function computeHash(
        ?string $companyName,
        ?string $jobTitle,
        ?string $districtName,
        ?string $sourceUrl = null,
    ): string {
        $parts = [
            $this->normalize($companyName),
            $this->normalize($jobTitle),
            $this->normalize($districtName),
            $this->normalize($sourceUrl),
        ];

        return hash('sha256', implode('|', $parts));
    }

    public function findDuplicateJobId(string $sourceHash): ?int
    {
        $id = Job::query()->where('source_hash', $sourceHash)->value('id');

        return $id !== null ? (int) $id : null;
    }

    private function normalize(?string $value): string
    {
        $trimmed = mb_strtolower(trim((string) $value));

        return (string) (preg_replace('/\s+/', ' ', $trimmed) ?? $trimmed);
    }
}
