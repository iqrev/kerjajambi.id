<?php

namespace App\Enums;

enum WorkSystem: string
{
    case Onsite = 'onsite';
    case Hybrid = 'hybrid';
    case Remote = 'remote';

    public function label(): string
    {
        return match ($this) {
            self::Onsite => 'Kerja di Lokasi (On-site)',
            self::Hybrid => 'Hybrid',
            self::Remote => 'Remote / Jarak Jauh',
        };
    }

    public function color(): string
    {
        return 'gray';
    }
}
