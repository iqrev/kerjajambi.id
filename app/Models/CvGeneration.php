<?php

namespace App\Models;

use App\Enums\CvInputMode;
use App\Enums\CvProcessingStatus;
use App\Enums\PaymentStatus;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class CvGeneration extends Model
{
    use HasFactory;

    protected $fillable = [
        'tracking_code',
        'job_id',
        'customer_name',
        'customer_email',
        'customer_phone',
        'input_mode',
        'original_file_path',
        'manual_input_payload',
        'output_file_path',
        'amount',
        'payment_status',
        'processing_status',
        'ai_provider',
        'error_message',
        'privacy_consent_at',
        'processed_at',
        'download_expires_at',
        'data_expires_at',
    ];

    protected function casts(): array
    {
        return [
            'input_mode' => CvInputMode::class,
            'manual_input_payload' => 'encrypted:array',
            'amount' => 'integer',
            'payment_status' => PaymentStatus::class,
            'processing_status' => CvProcessingStatus::class,
            'privacy_consent_at' => 'datetime',
            'processed_at' => 'datetime',
            'download_expires_at' => 'datetime',
            'data_expires_at' => 'datetime',
        ];
    }

    public function job(): BelongsTo
    {
        return $this->belongsTo(Job::class);
    }
}
