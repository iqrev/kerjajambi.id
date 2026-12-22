<?php

namespace App\Livewire\Admin;

use App\Models\Setting;
use Illuminate\Support\Facades\File;
use Livewire\Component;

class ChangelogReleaseModal extends Component
{
    public bool $isOpen = false;

    public string $version = '';

    public ?string $releaseDate = null;

    /** @var array<string, list<string>> */
    public array $sections = [];

    public function mount(): void
    {
        $admin = auth()->user();
        if (! $admin?->isAdmin()) {
            return;
        }

        $this->version = (string) config('kerjajambi.app.version', '1.0.0');
        $settingKey = 'admin_changelog_seen_'.$admin->getKey();
        if (Setting::getValue($settingKey) === $this->version) {
            return;
        }

        $release = $this->latestRelease();
        if ($release === null || $release['version'] !== $this->version || $release['sections'] === []) {
            return;
        }

        $this->releaseDate = $release['date'];
        $this->sections = $release['sections'];
        $this->isOpen = true;

        Setting::setValue($settingKey, $this->version, 'admin', 'string');
    }

    public function close(): void
    {
        $this->isOpen = false;
    }

    /**
     * @return array{version: string, date: ?string, sections: array<string, list<string>>}|null
     */
    private function latestRelease(): ?array
    {
        $path = base_path('CHANGELOG.md');
        if (! File::exists($path)) {
            return null;
        }

        $release = null;
        $section = 'Catatan Perubahan';
        foreach (preg_split('/\R/', (string) File::get($path)) ?: [] as $rawLine) {
            $line = trim($rawLine);
            if (preg_match('/^##\s+\[([^\]]+)\](?:\s*-\s*(.+))?$/', $line, $matches) === 1) {
                if ($release !== null) {
                    break;
                }

                $release = [
                    'version' => trim($matches[1]),
                    'date' => isset($matches[2]) ? trim($matches[2]) : null,
                    'sections' => [],
                ];
                continue;
            }

            if ($release === null) {
                continue;
            }

            if (preg_match('/^###\s+(.+)$/', $line, $matches) === 1) {
                $section = trim($matches[1]);
                continue;
            }

            if (str_starts_with($line, '- ')) {
                $release['sections'][$section][] = trim(substr($line, 2));
            }
        }

        return $release;
    }

    public function render()
    {
        return view('livewire.admin.changelog-release-modal');
    }
}
