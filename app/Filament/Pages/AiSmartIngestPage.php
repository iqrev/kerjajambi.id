<?php

namespace App\Filament\Pages;

use App\Enums\ApplyMethod;
use App\Enums\EducationLevel;
use App\Enums\JobType;
use App\Filament\Resources\Jobs\JobResource;
use App\Models\AiIngestion;
use App\Models\District;
use App\Models\JobCategory;
use App\Models\Setting;
use App\Services\Job\JobExtractionService;
use BackedEnum;
use Filament\Notifications\Notification;
use Filament\Pages\Page;
use Filament\Support\Icons\Heroicon;
use Livewire\Features\SupportFileUploads\TemporaryUploadedFile;
use Livewire\WithFileUploads;
use UnitEnum;

class AiSmartIngestPage extends Page
{
    use WithFileUploads;

    protected static string|UnitEnum|null $navigationGroup = 'Operasional Loker';

    protected static ?int $navigationSort = 6;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedDocumentMagnifyingGlass;

    protected static ?string $navigationLabel = 'AI Smart Ingest';

    protected static ?string $title = 'AI Smart Ingest Lowongan';

    protected static ?string $slug = 'ai-smart-ingest';

    protected string $view = 'filament.pages.ai-smart-ingest-page';

    public string $input_mode = 'text';

    public string $raw_text = '';

    /** @var TemporaryUploadedFile|null */
    public $poster_image = null;

    public string $source_url = '';

    public ?int $currentIngestionId = null;

    public ?int $duplicateJobId = null;

    public ?int $scamRiskScore = null;

    public string $scamRiskLabel = '';

    public string $scamRiskNotes = '';

    // Review fields
    public string $company_name = '';

    public string $job_title = '';

    public string $category_id = '';

    public string $district_id = '';

    public string $address = '';

    public string $description = '';

    public string $requirements = '';

    public string $education = 'any';

    public string $job_type = 'full_time';

    public string $salary_min = '';

    public string $salary_max = '';

    public string $apply_method = 'whatsapp';

    public string $apply_contact = '';

    public string $apply_url = '';

    public static function canAccess(): bool
    {
        return Setting::isAiEnabled() && (auth()->user()?->isAdmin() ?? false);
    }

    public function extract(JobExtractionService $extractor): void
    {
        $this->resetErrorBag();

        $ingestion = match ($this->input_mode) {
            'image' => $this->handleImageIngest($extractor),
            'url' => $extractor->ingestUrl($this->source_url),
            default => $extractor->ingestText($this->raw_text),
        };

        $this->hydrateReviewFromIngestion($ingestion);

        Notification::make()
            ->title('Ekstraksi selesai. Silakan periksa hasil sebelum disimpan.')
            ->success()
            ->send();
    }

    public function saveAsPendingJob(JobExtractionService $extractor): void
    {
        if ($this->currentIngestionId === null) {
            return;
        }

        $validated = $this->validate([
            'company_name' => ['required', 'string', 'min:2', 'max:160'],
            'job_title' => ['required', 'string', 'min:3', 'max:200'],
            'category_id' => ['required', 'exists:job_categories,id'],
            'district_id' => ['required', 'exists:districts,id'],
            'address' => ['nullable', 'string', 'max:500'],
            'description' => ['required', 'string', 'min:10'],
            'requirements' => ['nullable', 'string'],
            'education' => ['required', 'string'],
            'job_type' => ['required', 'string'],
            'salary_min' => ['nullable', 'integer', 'min:0'],
            'salary_max' => ['nullable', 'integer', 'min:0'],
            'apply_method' => ['required', 'string'],
            'apply_contact' => ['nullable', 'string', 'max:255'],
            'apply_url' => ['nullable', 'url', 'max:255'],
        ]);

        $validated['title'] = $validated['job_title'];
        $ingestion = AiIngestion::query()->findOrFail($this->currentIngestionId);
        $job = $extractor->createPendingJobFromIngestion($ingestion, $validated, auth()->user());

        Notification::make()
            ->title("Lowongan \"{$job->title}\" disimpan ke status Menunggu Review.")
            ->success()
            ->send();

        $this->redirect(JobResource::getUrl('index'));
    }

    protected function getViewData(): array
    {
        $districts = District::query()
            ->active()
            ->orderBy('name')
            ->get()
            ->sortBy(fn (District $d): string => District::citySortKey($d->city).'|'.$d->name)
            ->values();

        return [
            'districts' => $districts,
            'categories' => JobCategory::query()->active()->get(),
            'educationLevels' => EducationLevel::cases(),
            'jobTypes' => JobType::cases(),
            'applyMethods' => ApplyMethod::cases(),
        ];
    }

    private function handleImageIngest(JobExtractionService $extractor): AiIngestion
    {
        $this->validate([
            'poster_image' => ['required', 'file', 'max:3072'],
        ]);

        return $extractor->ingestImage($this->poster_image);
    }

    private function hydrateReviewFromIngestion(AiIngestion $ingestion): void
    {
        $data = is_array($ingestion->extracted_data) ? $ingestion->extracted_data : [];

        $this->currentIngestionId = $ingestion->id;
        $this->duplicateJobId = $ingestion->duplicate_job_id;
        $this->scamRiskScore = $ingestion->scam_risk_score;
        $this->scamRiskLabel = $ingestion->scam_risk_level?->label() ?? 'Rendah';
        $this->scamRiskNotes = (string) ($ingestion->scam_risk_notes ?? '');

        $this->company_name = (string) ($data['company_name'] ?? '');
        $this->job_title = (string) ($data['title'] ?? '');
        $this->address = (string) ($data['address'] ?? '');
        $this->description = (string) ($data['description'] ?? '');
        $this->requirements = (string) ($data['requirements'] ?? '');
        $this->education = (string) ($data['education'] ?? 'any');
        $this->job_type = (string) ($data['job_type'] ?? 'full_time');
        $this->salary_min = filled($data['salary_min'] ?? null) ? (string) $data['salary_min'] : '';
        $this->salary_max = filled($data['salary_max'] ?? null) ? (string) $data['salary_max'] : '';
        $this->apply_method = (string) ($data['apply_method'] ?? 'whatsapp');
        $this->apply_contact = (string) ($data['apply_contact'] ?? '');
        $this->apply_url = (string) ($data['apply_url'] ?? '');

        if ($this->district_id === '' && filled($data['district_name'] ?? null)) {
            $matched = District::query()
                ->whereRaw('LOWER(name) LIKE ?', ['%'.mb_strtolower((string) $data['district_name']).'%'])
                ->value('id');
            if ($matched) {
                $this->district_id = (string) $matched;
            }
        }
    }
}
