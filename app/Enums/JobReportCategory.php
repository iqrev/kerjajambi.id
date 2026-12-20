<?php

namespace App\Enums;

enum JobReportCategory: string
{
    case Closed = 'closed';
    case Mismatch = 'mismatch';
    case InvalidContact = 'invalid_contact';
    case Scam = 'scam';
    case CompanyNotFound = 'company_not_found';
    case Other = 'other';

    public function label(): string
    {
        return match ($this) {
            self::Closed => 'Lowongan sudah tutup',
            self::Mismatch => 'Informasi tidak sesuai',
            self::InvalidContact => 'Nomor kontak tidak valid',
            self::Scam => 'Indikasi penipuan',
            self::CompanyNotFound => 'Perusahaan tidak ditemukan',
            self::Other => 'Lainnya',
        };
    }

    public function color(): string
    {
        return match ($this) {
            self::Scam => 'danger',
            self::InvalidContact, self::CompanyNotFound => 'warning',
            default => 'gray',
        };
    }
}
