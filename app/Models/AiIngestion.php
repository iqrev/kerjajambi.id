<?php

namespace App\Models;

use App\Enums\AiIngestionInputType;
use App\Enums\ScamRiskLevel;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class AiIngestion extends Model
{
    use HasFactory;

    protected $fillable = [
        'input_type',
        'original_text',
        'original_file_path',
        'source_url',
        'source_hash',
        'extracted_data',
        'scam_risk_score',
        'scam_risk_level',
        'scam_risk_notes',
        'processing_status',
        'duplicate_job_id',
        'created_job_id',
        'reviewed_by',
        'reviewed_at',
    ];

    protected function casts(): array
    {
        return [
            'input_type' => AiIngestionInputType::class,
            'extracted_data' => 'array',
            'scam_risk_score' => 'integer',
            'scam_risk_level' => ScamRiskLevel::class,
            'reviewed_at' => 'datetime',
        ];
    }

    public function duplicateJob(): BelongsTo
    {
        return $this->belongsTo(Job::class, 'duplicate_job_id');
    }

    public function createdJob(): BelongsTo
    {
        return $this->belongsTo(Job::class, 'created_job_id');
    }

    public function reviewer(): BelongsTo
    {
        return $this->belongsTo(User::class, 'reviewed_by');
    }
}
