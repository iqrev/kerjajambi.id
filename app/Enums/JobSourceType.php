<?php

namespace App\Enums;

enum JobSourceType: string
{
    case Manual = 'manual';
    case Employer = 'employer';
    case AiIngest = 'ai_ingest';

    public function label(): string
    {
        return match ($this) {
            self::Manual => 'Input Admin',
            self::Employer => 'Form Perusahaan',
            self::AiIngest => 'AI Smart Ingest',
        };
    }

    public function color(): string
    {
        return match ($this) {
            self::Manual => 'gray',
            self::Employer => 'info',
            self::AiIngest => 'warning',
        };
    }
}
