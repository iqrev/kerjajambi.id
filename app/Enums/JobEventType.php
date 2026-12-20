<?php

namespace App\Enums;

enum JobEventType: string
{
    case View = 'view';
    case ApplyWhatsapp = 'apply_whatsapp';
    case ApplyEmail = 'apply_email';
    case ApplyExternal = 'apply_external';

    public function label(): string
    {
        return match ($this) {
            self::View => 'Lihat Detail',
            self::ApplyWhatsapp => 'Klik Lamar WhatsApp',
            self::ApplyEmail => 'Klik Lamar Email',
            self::ApplyExternal => 'Klik Lamar Tautan',
        };
    }

    public function color(): string
    {
        return match ($this) {
            self::View => 'gray',
            self::ApplyWhatsapp => 'success',
            self::ApplyEmail, self::ApplyExternal => 'info',
        };
    }
}
