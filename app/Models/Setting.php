<?php

namespace App\Models;

use App\Enums\SponsorPlacement;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Cache;

class Setting extends Model
{
    protected $fillable = [
        'key',
        'value',
        'group',
        'type',
    ];

    public static function getValue(string $key, mixed $default = null): mixed
    {
        return Cache::remember("setting:{$key}", now()->addMinutes(15), function () use ($key, $default) {
            $setting = static::query()->where('key', $key)->first();

            if (! $setting) {
                return $default;
            }

            return match ($setting->type) {
                'integer' => (int) $setting->value,
                'boolean' => filter_var($setting->value, FILTER_VALIDATE_BOOLEAN),
                'json' => json_decode((string) $setting->value, true),
                default => $setting->value,
            };
        });
    }

    public static function setValue(string $key, mixed $value, string $group = 'general', string $type = 'string'): self
    {
        $serialized = match ($type) {
            'json' => json_encode($value),
            'boolean' => $value ? '1' : '0',
            default => (string) $value,
        };

        $setting = static::query()->updateOrCreate(
            ['key' => $key],
            [
                'value' => $serialized,
                'group' => $group,
                'type' => $type,
            ]
        );

        Cache::forget("setting:{$key}");

        return $setting;
    }

    public static function isAiEnabled(): bool
    {
        return (bool) static::getValue('ai_enabled', config('kerjajambi.ai.enabled', false));
    }

    public static function isCvEnabled(): bool
    {
        return (bool) static::getValue('cv_enabled', config('kerjajambi.cv.enabled', false));
    }

    public static function isMaintenanceEnabled(): bool
    {
        return filter_var(static::getValue('maintenance_mode', false), FILTER_VALIDATE_BOOLEAN);
    }

    public static function isAdSlotEnabled(SponsorPlacement|string $placement): bool
    {
        $enum = $placement instanceof SponsorPlacement
            ? $placement
            : SponsorPlacement::tryFrom($placement);

        if ($enum === null) {
            return false;
        }

        return filter_var(
            static::getValue($enum->settingKey(), true),
            FILTER_VALIDATE_BOOLEAN
        );
    }
}
