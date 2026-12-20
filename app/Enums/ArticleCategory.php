<?php

namespace App\Enums;

enum ArticleCategory: string
{
    case PanduanMelamar = 'panduan_melamar';
    case TipsKarier = 'tips_karier';
    case InfoJambi = 'info_jambi';

    public function label(): string
    {
        return match ($this) {
            self::PanduanMelamar => 'Panduan Melamar',
            self::TipsKarier => 'Tips Karier',
            self::InfoJambi => 'Info Kerja Jambi',
        };
    }

    public function color(): string
    {
        return match ($this) {
            self::PanduanMelamar => 'info',
            self::TipsKarier => 'success',
            self::InfoJambi => 'warning',
        };
    }
}
