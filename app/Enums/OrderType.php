<?php

namespace App\Enums;

enum OrderType: string
{
    case EmployerOrder = 'employer_order';
    case CvGeneration = 'cv_generation';

    public function label(): string
    {
        return match ($this) {
            self::EmployerOrder => 'Pasang Lowongan',
            self::CvGeneration => 'AI CV Tailor',
        };
    }

    public function color(): string
    {
        return match ($this) {
            self::EmployerOrder => 'info',
            self::CvGeneration => 'success',
        };
    }
}
