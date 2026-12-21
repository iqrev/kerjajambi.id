<?php

namespace App\Services\Job;

use App\Enums\JobStatus;
use App\Enums\ModerationStatus;
use App\Enums\PaymentStatus;
use App\Models\EmployerOrder;
use App\Models\Job;
use App\Models\User;
use App\Services\Audit\AuditLogService;
use Illuminate\Support\Facades\DB;
use InvalidArgumentException;

class JobPublishingService
{
    public function __construct(
        private readonly AuditLogService $auditLogService,
    ) {}

    public function approveAndPublish(Job $job, ?User $actor = null): Job
    {
        return DB::transaction(function () use ($job, $actor): Job {
            $old = $job->only(['status', 'published_at', 'expires_at', 'is_featured', 'featured_until', 'rejection_reason']);

            $job->status = JobStatus::Published;
            $job->published_at = $job->published_at ?? now();
            $job->expires_at = $job->expires_at ?? now()->addDays(30);
            $job->rejection_reason = null;

            $order = EmployerOrder::query()
                ->with('package')
                ->where('job_id', $job->id)
                ->latest('id')
                ->first();

            if ($order) {
                $order->moderation_status = ModerationStatus::Approved;
                $order->save();

                if ($order->payment_status === PaymentStatus::Paid && $order->package?->is_featured) {
                    $durationDays = max(1, (int) $order->package->duration_days);
                    $job->is_featured = true;
                    $job->featured_until = now()->addDays($durationDays);
                }
            }

            $job->save();

            $this->auditLogService->record(
                action: 'job.approved_published',
                model: $job,
                oldValues: $old,
                newValues: $job->only(['status', 'published_at', 'expires_at', 'is_featured', 'featured_until']),
                actor: $actor,
            );

            return $job;
        });
    }

    public function reject(Job $job, string $reason, ?User $actor = null): Job
    {
        $cleanReason = trim($reason);
        if ($cleanReason === '') {
            throw new InvalidArgumentException('Alasan penolakan wajib diisi.');
        }

        return DB::transaction(function () use ($job, $cleanReason, $actor): Job {
            $old = $job->only(['status', 'rejection_reason', 'is_featured']);

            $job->status = JobStatus::Rejected;
            $job->rejection_reason = $cleanReason;
            $job->is_featured = false;
            $job->featured_until = null;
            $job->save();

            EmployerOrder::query()
                ->where('job_id', $job->id)
                ->update([
                    'moderation_status' => ModerationStatus::Rejected->value,
                    'admin_notes' => $cleanReason,
                    'updated_at' => now(),
                ]);

            $this->auditLogService->record(
                action: 'job.rejected',
                model: $job,
                oldValues: $old,
                newValues: $job->only(['status', 'rejection_reason', 'is_featured']),
                actor: $actor,
            );

            return $job;
        });
    }

    /** @return array{processed: int, skipped: int} */
    public function approvePendingMany(iterable $jobs, ?User $actor = null): array
    {
        return $this->processPendingMany($jobs, fn (Job $job) => $this->approveAndPublish($job, $actor));
    }

    /** @return array{processed: int, skipped: int} */
    public function rejectPendingMany(iterable $jobs, string $reason, ?User $actor = null): array
    {
        $reason = trim($reason);
        if (mb_strlen($reason) < 5) {
            throw new InvalidArgumentException('Alasan penolakan minimal 5 karakter.');
        }

        return $this->processPendingMany($jobs, fn (Job $job) => $this->reject($job, $reason, $actor));
    }

    /** @return array{processed: int, skipped: int} */
    private function processPendingMany(iterable $jobs, callable $process): array
    {
        $ids = collect($jobs)
            ->map(fn (Job $job): int => (int) $job->getKey())
            ->unique()
            ->sort()
            ->values();

        return DB::transaction(function () use ($ids, $process): array {
            $processed = 0;
            $skipped = 0;

            foreach ($ids as $id) {
                $job = Job::query()->lockForUpdate()->find($id);
                if (! $job || $job->status !== JobStatus::PendingReview) {
                    $skipped++;
                    continue;
                }

                $process($job);
                $processed++;
            }

            return compact('processed', 'skipped');
        });
    }

    public function toggleVerified(Job $job, ?User $actor = null): Job
    {
        return DB::transaction(function () use ($job, $actor): Job {
            $old = $job->only(['is_verified', 'verified_at']);

            $job->is_verified = ! $job->is_verified;
            $job->verified_at = $job->is_verified ? now() : null;
            $job->save();

            $this->auditLogService->record(
                action: 'job.verified_toggled',
                model: $job,
                oldValues: $old,
                newValues: $job->only(['is_verified', 'verified_at']),
                actor: $actor,
            );

            return $job;
        });
    }

    public function toggleFeatured(Job $job, int $days = 30, ?User $actor = null): Job
    {
        return DB::transaction(function () use ($job, $days, $actor): Job {
            $old = $job->only(['is_featured', 'featured_until']);

            $job->is_featured = ! $job->is_featured;
            $job->featured_until = $job->is_featured ? now()->addDays(max(1, $days)) : null;
            $job->save();

            $this->auditLogService->record(
                action: 'job.featured_toggled',
                model: $job,
                oldValues: $old,
                newValues: $job->only(['is_featured', 'featured_until']),
                actor: $actor,
            );

            return $job;
        });
    }

    public function toggleUrgent(Job $job, ?User $actor = null): Job
    {
        return DB::transaction(function () use ($job, $actor): Job {
            $old = $job->only(['is_urgent']);

            $job->is_urgent = ! $job->is_urgent;
            $job->save();

            $this->auditLogService->record(
                action: 'job.urgent_toggled',
                model: $job,
                oldValues: $old,
                newValues: $job->only(['is_urgent']),
                actor: $actor,
            );

            return $job;
        });
    }

    public function markExpired(Job $job, ?User $actor = null): Job
    {
        return DB::transaction(function () use ($job, $actor): Job {
            $old = $job->only(['status', 'is_featured', 'expires_at']);

            $job->status = JobStatus::Expired;
            $job->is_featured = false;
            $job->featured_until = null;
            $job->expires_at = now();
            $job->save();

            $this->auditLogService->record(
                action: 'job.marked_expired',
                model: $job,
                oldValues: $old,
                newValues: $job->only(['status', 'is_featured', 'expires_at']),
                actor: $actor,
            );

            return $job;
        });
    }
}
