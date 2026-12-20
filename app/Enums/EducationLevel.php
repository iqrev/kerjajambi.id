<?php

namespace App\Enums;

enum EducationLevel: string
{
    case Smp = 'smp';
    case SmaSmk = 'sma_smk';
    case Diploma = 'd3';
    case Sarjana = 's1';
    case Any = 'any';

    public function label(): string
    {
        return match ($this) {
            self::Smp => 'SMP Sederajat',
            self::SmaSmk => 'SMA / SMK',
            self::Diploma => 'D3',
            self::Sarjana => 'S1',
            self::Any => 'Semua Jenjang',
        };
    }

    public function color(): string
    {
        return 'gray';
    }
}
