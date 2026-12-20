<?php

namespace App\Models;

use App\Enums\OrderType;
use App\Enums\PaymentGateway;
use App\Enums\PaymentStatus;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Payment extends Model
{
    use HasFactory;

    protected $fillable = [
        'order_type',
        'order_id',
        'idempotency_key',
        'gateway',
        'gateway_reference',
        'payment_method',
        'amount',
        'status',
        'paid_at',
        'expires_at',
        'callback_payload',
    ];

    protected function casts(): array
    {
        return [
            'order_type' => OrderType::class,
            'gateway' => PaymentGateway::class,
            'amount' => 'integer',
            'status' => PaymentStatus::class,
            'paid_at' => 'datetime',
            'expires_at' => 'datetime',
            'callback_payload' => 'array',
        ];
    }
}
