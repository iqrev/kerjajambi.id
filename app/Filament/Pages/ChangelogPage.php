<?php

namespace App\Filament\Pages;

use App\Enums\UserRole;
use BackedEnum;
use Filament\Pages\Page;
use Filament\Support\Icons\Heroicon;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Str;
use UnitEnum;

class ChangelogPage extends Page
{
    protected static string|UnitEnum|null $navigationGroup = 'Sistem & Pengaturan';

    protected static ?int $navigationSort = 3;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedClipboardDocumentList;

    protected static ?string $navigationLabel = 'Changelog & Versi';

    protected static ?string $title = 'Changelog & Versi Website';

    protected static ?string $slug = 'changelog';

    protected string $view = 'filament.pages.changelog-page';

    public string $currentVersion = '';

    /**
     * @var array<int, array{version: string, date: ?string, sections: array<string, array<int, string>>}>
     */
    public array $releases = [];

    public static function canAccess(): bool
    {
        $user = auth()->user();

        return (bool) ($user?->is_active && in_array($user->role, [UserRole::Admin, UserRole::Moderator], true));
    }

    public function mount(): void
    {
        $this->currentVersion = (string) config('kerjajambi.app.version', '1.1.0');
        $this->releases = $this->parseChangelog();
    }

    /**
     * @return array<int, array{version: string, date: ?string, sections: array<string, array<int, string>>}>
     */
    protected function parseChangelog(): array
    {
        $path = base_path('CHANGELOG.md');
        if (! File::exists($path)) {
            return [];
        }

        $lines = preg_split('/\R/', (string) File::get($path)) ?: [];
        $releases = [];
        $currentReleaseIndex = null;
        $currentSection = 'Catatan Perubahan';

        foreach ($lines as $rawLine) {
            $line = trim($rawLine);

            if (preg_match('/^##\s+\[([^\]]+)\](?:\s*-\s*(.+))?$/', $line, $matches)) {
                $releases[] = [
                    'version' => trim($matches[1]),
                    'date' => isset($matches[2]) ? trim($matches[2]) : null,
                    'sections' => [],
                ];
                $currentReleaseIndex = array_key_last($releases);
                $currentSection = 'Catatan Perubahan';

                continue;
            }

            if ($currentReleaseIndex === null) {
                continue;
            }

            if (preg_match('/^###\s+(.+)$/', $line, $matches)) {
                $currentSection = trim($matches[1]);

                continue;
            }

            if (Str::startsWith($line, '- ')) {
                $item = trim(Str::after($line, '- '));
                if ($item !== '') {
                    $releases[$currentReleaseIndex]['sections'][$currentSection][] = $item;
                }
            }
        }

        return $releases;
    }
}
