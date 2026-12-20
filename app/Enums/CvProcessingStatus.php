<?php

namespace App\Enums;

enum CvProcessingStatus: string
{
    case WaitingPayment = 'waiting_payment';
    case Queued = 'queued';
    case Processing = 'processing';
    case Completed = 'completed';
    case Failed = 'failed';
    case Expired = 'expired';

    public function label(): string
    {
        return match ($this) {
            self::WaitingPayment => 'Menunggu Pembayaran',
            self::Queued => 'Dalam Antrean',
            self::Processing => 'Sedang Diproses',
            self::Completed => 'Selesai',
            self::Failed => 'Gagal Diproses',
            self::Expired => 'Kedaluwarsa',
        };
    }

    public function color(): string
    {
        return match ($this) {
            self::WaitingPayment => 'warning',
            self::Queued, self::Processing => 'info',
            self::Completed => 'success',
            self::Failed => 'danger',
            self::Expired => 'gray',
        };
    }
}
