<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class SlugRedirect extends Model
{
    protected $fillable = [
        'type',
        'old_slug',
        'new_slug',
    ];

    public static function recordChange(string $type, string $oldSlug, string $newSlug): void
    {
        if ($oldSlug === '' || $newSlug === '' || $oldSlug === $newSlug) {
            return;
        }

        static::query()
            ->where('type', $type)
            ->where('new_slug', $oldSlug)
            ->update(['new_slug' => $newSlug]);

        static::query()->updateOrCreate(
            ['type' => $type, 'old_slug' => $oldSlug],
            ['new_slug' => $newSlug],
        );
    }

    public static function resolve(string $type, string $oldSlug): ?string
    {
        $current = $oldSlug;
        for ($hop = 0; $hop < 5; $hop++) {
            $next = static::query()
                ->where('type', $type)
                ->where('old_slug', $current)
                ->value('new_slug');

            if (! is_string($next) || $next === '' || $next === $current) {
                break;
            }

            $current = $next;
        }

        return $current !== $oldSlug ? $current : null;
    }
}
