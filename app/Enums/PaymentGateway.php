<?php

namespace App\Enums;

enum PaymentGateway: string
{
    case Midtrans = 'midtrans';
    case Xendit = 'xendit';
    case Tripay = 'tripay';
    case Mock = 'mock';

    public function label(): string
    {
        return match ($this) {
            self::Midtrans => 'Midtrans',
            self::Xendit => 'Xendit',
            self::Tripay => 'Tripay',
            self::Mock => 'Simulasi Lokal',
        };
    }

    public function color(): string
    {
        return 'info';
    }
}
