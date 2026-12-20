<?php

namespace App\Services\Audit;

use App\Models\AuditLog;
use App\Models\User;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Auth;

class AuditLogService
{
    /**
     * Fields that must never be persisted into audit log payloads.
     *
     * @var list<string>
     */
    private const SENSITIVE_KEYS = [
        'password',
        'remember_token',
        'manual_input_payload',
        'original_file_path',
        'output_file_path',
        'callback_payload',
        'customer_email',
        'customer_phone',
    ];

    /**
     * Record an administrative or moderation action into audit_logs.
     *
     * @param  array<string, mixed>  $oldValues
     * @param  array<string, mixed>  $newValues
     */
    public function record(
        string $action,
        Model $model,
        array $oldValues = [],
        array $newValues = [],
        ?User $actor = null,
        ?string $ipAddress = null,
    ): AuditLog {
        $resolvedActor = $actor ?? Auth::user();

        return AuditLog::query()->create([
            'user_id' => $resolvedActor?->id,
            'action' => $action,
            'model_type' => $model->getMorphClass(),
            'model_id' => $model->getKey(),
            'old_values' => $this->redact($oldValues),
            'new_values' => $this->redact($newValues),
            'ip_address' => $ipAddress ?? request()?->ip(),
        ]);
    }

    /**
     * @param  array<string, mixed>  $values
     * @return array<string, mixed>
     */
    private function redact(array $values): array
    {
        $filtered = [];

        foreach ($values as $key => $value) {
            if (in_array((string) $key, self::SENSITIVE_KEYS, true)) {
                $filtered[$key] = '[REDACTED]';

                continue;
            }

            $filtered[$key] = is_array($value) ? $this->redact($value) : $value;
        }

        return $filtered;
    }
}
