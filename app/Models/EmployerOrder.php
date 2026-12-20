<?php

namespace App\Models;

use App\Enums\ModerationStatus;
use App\Enums\PaymentStatus;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class EmployerOrder extends Model
{
    use HasFactory;

    protected $fillable = [
        'tracking_code',
        'invoice_number',
        'company_id',
        'job_id',
        'package_id',
        'contact_name',
        'contact_email',
        'contact_phone',
        'total_amount',
        'payment_status',
        'moderation_status',
        'admin_notes',
        'paid_at',
    ];

    protected function casts(): array
    {
        return [
            'total_amount' => 'integer',
            'payment_status' => PaymentStatus::class,
            'moderation_status' => ModerationStatus::class,
            'paid_at' => 'datetime',
        ];
    }

    public function company(): BelongsTo
    {
        return $this->belongsTo(Company::class);
    }

    public function job(): BelongsTo
    {
        return $this->belongsTo(Job::class);
    }

    public function package(): BelongsTo
    {
        return $this->belongsTo(Package::class);
    }
}
