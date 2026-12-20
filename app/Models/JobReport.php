<?php

namespace App\Models;

use App\Enums\JobReportCategory;
use App\Enums\JobReportStatus;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class JobReport extends Model
{
    use HasFactory;

    protected $fillable = [
        'job_id',
        'category',
        'description',
        'reporter_contact',
        'reporter_ip_hash',
        'status',
        'admin_notes',
        'resolved_at',
    ];

    protected function casts(): array
    {
        return [
            'category' => JobReportCategory::class,
            'status' => JobReportStatus::class,
            'resolved_at' => 'datetime',
        ];
    }

    public function job(): BelongsTo
    {
        return $this->belongsTo(Job::class);
    }
}
