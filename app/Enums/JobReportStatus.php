<?php

namespace App\Enums;

enum JobReportStatus: string
{
    case Open = 'open';
    case Resolved = 'resolved';
    case Rejected = 'rejected';

    public function label(): string
    {
        return match ($this) {
            self::Open => 'Belum Diproses',
            self::Resolved => 'Ditindaklanjuti',
            self::Rejected => 'Ditolak',
        };
    }

    public function color(): string
    {
        return match ($this) {
            self::Open => 'warning',
            self::Resolved => 'success',
            self::Rejected => 'gray',
        };
    }
}
