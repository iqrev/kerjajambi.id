<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class SearchLog extends Model
{
    public $timestamps = false;

    protected $fillable = [
        'query',
        'filters',
        'results_count',
        'created_at',
    ];

    protected function casts(): array
    {
        return [
            'filters' => 'array',
            'results_count' => 'integer',
            'created_at' => 'datetime',
        ];
    }
}
