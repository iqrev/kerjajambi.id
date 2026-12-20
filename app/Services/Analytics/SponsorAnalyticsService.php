<?php

namespace App\Services\Analytics;

use App\Models\Sponsor;
use App\Models\SponsorEvent;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\DB;

class SponsorAnalyticsService
{
    public function __construct(
        private readonly AnalyticsService $analytics,
    ) {}

    public function recordImpression(Sponsor $sponsor, ?string $ip = null): void
    {
        $ipHash = $this->analytics->hashValue($ip ?: 'unknown');
        $dedupKey = "sponsor_imp:{$sponsor->id}:{$ipHash}";

        if (! Cache::add($dedupKey, true, now()->addMinutes(10))) {
            return;
        }

        DB::transaction(function () use ($sponsor, $ipHash): void {
            $sponsor->increment('impressions_count');

            SponsorEvent::query()->create([
                'sponsor_id' => $sponsor->id,
                'placement' => $sponsor->placement->value,
                'event_type' => 'impression',
                'ip_hash' => $ipHash,
                'created_at' => now(),
            ]);
        });
    }

    public function recordClick(Sponsor $sponsor, ?string $ip = null): void
    {
        $ipHash = $this->analytics->hashValue($ip ?: 'unknown');

        DB::transaction(function () use ($sponsor, $ipHash): void {
            $sponsor->increment('clicks_count');

            SponsorEvent::query()->create([
                'sponsor_id' => $sponsor->id,
                'placement' => $sponsor->placement->value,
                'event_type' => 'click',
                'ip_hash' => $ipHash,
                'created_at' => now(),
            ]);
        });
    }
}
