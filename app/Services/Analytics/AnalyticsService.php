<?php

namespace App\Services\Analytics;

use App\Enums\JobEventType;
use App\Models\Job;
use App\Models\JobEvent;
use App\Models\SearchLog;

class AnalyticsService
{
    /**
     * Record a directory search query or filter usage into search_logs.
     *
     * @param  array<string, mixed>  $filters
     */
    public function logSearch(?string $query, array $filters, int $resultsCount): ?SearchLog
    {
        $cleanQuery = $query !== null ? trim($query) : null;
        $activeFilters = array_filter(
            $filters,
            fn (mixed $value): bool => $value !== null && $value !== '' && $value !== false && $value !== '0'
        );

        if (($cleanQuery === null || $cleanQuery === '') && $activeFilters === []) {
            return null;
        }

        return SearchLog::query()->create([
            'query' => $cleanQuery !== '' ? $cleanQuery : null,
            'filters' => $activeFilters,
            'results_count' => $resultsCount,
            'created_at' => now(),
        ]);
    }

    /**
     * Record a job view or apply channel click without storing raw IP/UA PII.
     */
    public function logJobEvent(
        Job $job,
        JobEventType $eventType,
        ?string $ipAddress = null,
        ?string $userAgent = null,
    ): JobEvent {
        return JobEvent::query()->create([
            'job_id' => $job->id,
            'event_type' => $eventType,
            'ip_hash' => $ipAddress ? $this->hashValue($ipAddress) : null,
            'user_agent_hash' => $userAgent ? $this->hashValue($userAgent) : null,
            'created_at' => now(),
        ]);
    }

    public function hashValue(string $value): string
    {
        return hash_hmac('sha256', $value, (string) config('app.key'));
    }
}
