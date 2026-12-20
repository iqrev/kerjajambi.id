<?php

namespace App\Enums;

enum ApplyMethod: string
{
    case Whatsapp = 'whatsapp';
    case Email = 'email';
    case ExternalUrl = 'external_url';

    public function label(): string
    {
        return match ($this) {
            self::Whatsapp => 'WhatsApp',
            self::Email => 'Email',
            self::ExternalUrl => 'Tautan Eksternal',
        };
    }

    public function color(): string
    {
        return match ($this) {
            self::Whatsapp => 'success',
            self::Email => 'info',
            self::ExternalUrl => 'gray',
        };
    }
}
