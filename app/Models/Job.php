<?php

namespace App\Models;

use App\Enums\ApplyMethod;
use App\Enums\EducationLevel;
use App\Enums\JobSourceType;
use App\Enums\JobStatus;
use App\Enums\JobType;
use App\Enums\WorkSystem;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;

class Job extends Model
{
    use HasFactory, SoftDeletes;

    protected $table = 'jobs';

    protected $fillable = [
        'company_id',
        'category_id',
        'district_id',
        'village',
        'title',
        'slug',
        'description',
        'responsibilities',
        'requirements',
        'education',
        'job_type',
        'work_system',
        'working_hours',
        'salary_min',
        'salary_max',
        'salary_disclosed',
        'address',
        'map_url',
        'vacancies',
        'apply_method',
        'apply_contact',
        'apply_url',
        'apply_instructions',
        'source_url',
        'source_type',
        'source_hash',
        'status',
        'rejection_reason',
        'scam_risk_score',
        'scam_risk_notes',
        'is_verified',
        'is_featured',
        'featured_until',
        'is_urgent',
        'published_at',
        'expires_at',
        'verified_at',
        'views_count',
        'apply_clicks',
        'created_by',
    ];

    protected function casts(): array
    {
        return [
            'education' => EducationLevel::class,
            'job_type' => JobType::class,
            'work_system' => WorkSystem::class,
            'apply_method' => ApplyMethod::class,
            'source_type' => JobSourceType::class,
            'status' => JobStatus::class,
            'salary_min' => 'integer',
            'salary_max' => 'integer',
            'salary_disclosed' => 'boolean',
            'vacancies' => 'integer',
            'scam_risk_score' => 'integer',
            'is_verified' => 'boolean',
            'is_featured' => 'boolean',
            'featured_until' => 'datetime',
            'is_urgent' => 'boolean',
            'published_at' => 'datetime',
            'expires_at' => 'datetime',
            'verified_at' => 'datetime',
            'views_count' => 'integer',
            'apply_clicks' => 'integer',
        ];
    }

    public function company(): BelongsTo
    {
        return $this->belongsTo(Company::class);
    }

    public function category(): BelongsTo
    {
        return $this->belongsTo(JobCategory::class, 'category_id');
    }

    public function district(): BelongsTo
    {
        return $this->belongsTo(District::class);
    }

    public function creator(): BelongsTo
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    public function reports(): HasMany
    {
        return $this->hasMany(JobReport::class);
    }

    public function events(): HasMany
    {
        return $this->hasMany(JobEvent::class);
    }

    public function employerOrders(): HasMany
    {
        return $this->hasMany(EmployerOrder::class);
    }

    public function scopeActive(Builder $query): Builder
    {
        return $query->where('status', JobStatus::Published)
            ->where(function (Builder $sub): void {
                $sub->whereNull('expires_at')
                    ->orWhere('expires_at', '>', now());
            });
    }

    public function scopeFeatured(Builder $query): Builder
    {
        return $query->where('is_featured', true)
            ->where(function (Builder $sub): void {
                $sub->whereNull('featured_until')
                    ->orWhere('featured_until', '>', now());
            });
    }

    public function scopeExpired(Builder $query): Builder
    {
        return $query->where('status', JobStatus::Expired)
            ->orWhere(function (Builder $sub): void {
                $sub->where('status', JobStatus::Published)
                    ->whereNotNull('expires_at')
                    ->where('expires_at', '<=', now());
            });
    }

    public function scopeDefaultListingOrder(Builder $query): Builder
    {
        return $query->orderByDesc('is_featured')
            ->orderByDesc('is_verified')
            ->orderByDesc('published_at')
            ->orderByDesc('id');
    }

    public function isCurrentlyExpired(): bool
    {
        if ($this->status === JobStatus::Expired) {
            return true;
        }

        return $this->expires_at !== null && $this->expires_at->isPast();
    }

    public function isPubliclyVisible(): bool
    {
        return in_array($this->status, [JobStatus::Published, JobStatus::Expired], true);
    }

    public function isFeaturedActive(): bool
    {
        if (! $this->is_featured) {
            return false;
        }

        return $this->featured_until === null || $this->featured_until->isFuture();
    }

    public function formattedSalary(): ?string
    {
        if (! $this->salary_disclosed) {
            return null;
        }

        if ($this->salary_min === null && $this->salary_max === null) {
            return null;
        }

        $format = fn (int $amount): string => 'Rp'.number_format($amount, 0, ',', '.');

        if ($this->salary_min !== null && $this->salary_max !== null && $this->salary_max > $this->salary_min) {
            return $format($this->salary_min).' sampai '.$format($this->salary_max);
        }

        if ($this->salary_min !== null) {
            return $format($this->salary_min);
        }

        return 'Hingga '.$format((int) $this->salary_max);
    }

    public function companyInitials(): string
    {
        if ($this->relationLoaded('company') && $this->company) {
            return $this->company->initials();
        }

        return 'KJ';
    }

    public function shortLocation(): string
    {
        if (! $this->relationLoaded('district') || ! $this->district) {
            return 'Provinsi Jambi';
        }

        return $this->district->city
            ? "{$this->district->name}, {$this->district->city}"
            : $this->district->name;
    }

    public function fullLocation(): string
    {
        $parts = array_filter([
            $this->address ? trim($this->address) : null,
            $this->village ? 'Kel./Desa '.trim($this->village) : null,
            ($this->relationLoaded('district') && $this->district) ? 'Kec. '.$this->district->name : null,
            ($this->relationLoaded('district') && $this->district?->city) ? $this->district->city : null,
        ]);

        return $parts !== [] ? implode(', ', $parts) : 'Provinsi Jambi';
    }

    public function safeMapUrl(): ?string
    {
        $url = trim((string) $this->map_url);
        if ($url === '' || ! filter_var($url, FILTER_VALIDATE_URL)) {
            return null;
        }

        $scheme = strtolower((string) parse_url($url, PHP_URL_SCHEME));

        return in_array($scheme, ['http', 'https'], true) ? $url : null;
    }

    protected static function booted(): void
    {
        static::updating(function (Job $job): void {
            if ($job->isDirty('slug')) {
                $oldSlug = (string) $job->getOriginal('slug');
                $newSlug = (string) $job->slug;
                if ($oldSlug !== '' && $newSlug !== '' && $oldSlug !== $newSlug) {
                    SlugRedirect::recordChange('job', $oldSlug, $newSlug);
                }
            }
        });
    }
}
