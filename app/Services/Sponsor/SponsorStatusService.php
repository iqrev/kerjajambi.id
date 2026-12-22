<?php

namespace App\Services\Sponsor;

use App\Enums\SponsorStatus;
use App\Models\Sponsor;
use App\Models\User;
use App\Services\Audit\AuditLogService;
use Illuminate\Support\Facades\DB;

class SponsorStatusService
{
    public function __construct(private readonly AuditLogService $audit) {}

    public function setActive(Sponsor $sponsor, bool $active, ?User $actor = null): Sponsor
    {
        return DB::transaction(function () use ($sponsor, $active, $actor): Sponsor {
            $lockedSponsor = Sponsor::query()
                ->whereKey($sponsor->getKey())
                ->lockForUpdate()
                ->firstOrFail();
            $oldStatus = $lockedSponsor->status;
            $newStatus = $active ? SponsorStatus::Active : SponsorStatus::Paused;

            if ($oldStatus === $newStatus) {
                return $lockedSponsor;
            }

            $lockedSponsor->update(['status' => $newStatus]);
            $this->audit->record(
                action: 'sponsor.status_updated',
                model: $lockedSponsor,
                oldValues: ['status' => $oldStatus->value],
                newValues: ['status' => $newStatus->value],
                actor: $actor,
            );

            return $lockedSponsor;
        });
    }
}
