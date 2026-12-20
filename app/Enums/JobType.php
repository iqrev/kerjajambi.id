<?php

namespace App\Enums;

enum JobType: string
{
    case FullTime = 'full_time';
    case PartTime = 'part_time';
    case Internship = 'internship';
    case Contract = 'contract';
    case Freelance = 'freelance';

    public function label(): string
    {
        return match ($this) {
            self::FullTime => 'Full Time',
            self::PartTime => 'Part Time',
            self::Internship => 'Magang',
            self::Contract => 'Kontrak',
            self::Freelance => 'Freelance',
        };
    }

    public function color(): string
    {
        return match ($this) {
            self::FullTime => 'info',
            self::PartTime => 'gray',
            self::Internship => 'warning',
            self::Contract => 'gray',
            self::Freelance => 'gray',
        };
    }
}
