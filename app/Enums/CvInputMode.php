<?php

namespace App\Enums;

enum CvInputMode: string
{
    case Upload = 'upload';
    case Manual = 'manual';

    public function label(): string
    {
        return match ($this) {
            self::Upload => 'Unggah Berkas CV',
            self::Manual => 'Isi Data Manual',
        };
    }

    public function color(): string
    {
        return 'info';
    }
}
