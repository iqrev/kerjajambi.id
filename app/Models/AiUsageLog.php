<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class AiUsageLog extends Model
{
    public $timestamps = false;

    protected $fillable = [
        'feature',
        'provider',
        'model',
        'prompt_version',
        'status',
        'input_tokens',
        'output_tokens',
        'estimated_cost_usd',
        'duration_ms',
        'error_code',
        'created_at',
    ];

    protected function casts(): array
    {
        return [
            'input_tokens' => 'integer',
            'output_tokens' => 'integer',
            'estimated_cost_usd' => 'decimal:6',
            'duration_ms' => 'integer',
            'created_at' => 'datetime',
        ];
    }
}
