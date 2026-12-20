<?php

namespace App\Enums;

enum UserRole: string
{
    case Admin = 'admin';
    case Moderator = 'moderator';
    case Employer = 'employer';

    public function label(): string
    {
        return match ($this) {
            self::Admin => 'Administrator',
            self::Moderator => 'Moderator',
            self::Employer => 'Perusahaan',
        };
    }

    public function color(): string
    {
        return match ($this) {
            self::Admin => 'info',
            self::Moderator => 'gray',
            self::Employer => 'success',
        };
    }
}
