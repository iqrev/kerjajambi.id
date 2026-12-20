<?php

namespace App\Enums;

enum AiIngestionInputType: string
{
    case Text = 'text';
    case Image = 'image';
    case Url = 'url';

    public function label(): string
    {
        return match ($this) {
            self::Text => 'Teks / Caption',
            self::Image => 'Poster Gambar',
            self::Url => 'Tautan Sumber',
        };
    }

    public function color(): string
    {
        return 'info';
    }
}
