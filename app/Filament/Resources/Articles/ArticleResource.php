<?php

namespace App\Filament\Resources\Articles;

use App\Enums\ArticleCategory;
use App\Enums\ArticleStatus;
use App\Filament\Resources\Articles\Pages\ManageArticles;
use App\Models\Article;
use BackedEnum;
use Filament\Actions\DeleteAction;
use Filament\Actions\EditAction;
use Filament\Forms\Components\DateTimePicker;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Resources\Resource;
use Filament\Schemas\Components\Utilities\Get;
use Filament\Schemas\Components\Utilities\Set;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Filters\SelectFilter;
use Filament\Tables\Table;
use Illuminate\Support\Str;
use UnitEnum;

class ArticleResource extends Resource
{
    protected static ?string $model = Article::class;

    protected static string|UnitEnum|null $navigationGroup = 'Operasional Loker';

    protected static ?int $navigationSort = 8;

    protected static ?string $navigationLabel = 'Artikel Karier SEO';

    protected static ?string $modelLabel = 'Artikel';

    protected static ?string $pluralModelLabel = 'Artikel Karier SEO';

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedDocumentText;

    public static function form(Schema $schema): Schema
    {
        return $schema
            ->components([
                TextInput::make('title')
                    ->label('Judul Artikel')
                    ->required()
                    ->maxLength(200)
                    ->live(onBlur: true)
                    ->afterStateUpdated(function (?string $state, Set $set, Get $get): void {
                        if (blank($get('slug')) && filled($state)) {
                            $set('slug', Str::slug($state));
                        }
                    }),
                TextInput::make('slug')
                    ->label('Slug URL')
                    ->required()
                    ->unique(ignoreRecord: true)
                    ->maxLength(200),
                Select::make('category')
                    ->label('Kategori')
                    ->options(collect(ArticleCategory::cases())->mapWithKeys(fn (ArticleCategory $c) => [$c->value => $c->label()]))
                    ->default(ArticleCategory::PanduanMelamar->value)
                    ->required(),
                Select::make('status')
                    ->label('Status')
                    ->options(collect(ArticleStatus::cases())->mapWithKeys(fn (ArticleStatus $s) => [$s->value => $s->label()]))
                    ->default(ArticleStatus::Draft->value)
                    ->required(),
                Textarea::make('excerpt')
                    ->label('Ringkasan Singkat')
                    ->rows(2)
                    ->columnSpanFull(),
                Textarea::make('content')
                    ->label('Isi Artikel')
                    ->required()
                    ->rows(10)
                    ->columnSpanFull(),
                TextInput::make('seo_title')
                    ->label('SEO Title')
                    ->maxLength(160),
                Textarea::make('seo_description')
                    ->label('SEO Meta Description')
                    ->rows(2)
                    ->maxLength(255),
                DateTimePicker::make('published_at')
                    ->label('Waktu Publikasi')
                    ->default(now()),
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->defaultSort('created_at', 'desc')
            ->columns([
                TextColumn::make('title')->label('Judul')->searchable()->limit(45),
                TextColumn::make('category')
                    ->label('Kategori')
                    ->badge()
                    ->formatStateUsing(fn (ArticleCategory $state): string => $state->label())
                    ->color(fn (ArticleCategory $state): string => $state->color()),
                TextColumn::make('status')
                    ->label('Status')
                    ->badge()
                    ->formatStateUsing(fn (ArticleStatus $state): string => $state->label())
                    ->color(fn (ArticleStatus $state): string => $state->color()),
                TextColumn::make('published_at')->label('Tayang')->dateTime('d M Y'),
            ])
            ->filters([
                SelectFilter::make('status')
                    ->label('Status')
                    ->options(collect(ArticleStatus::cases())->mapWithKeys(fn (ArticleStatus $s) => [$s->value => $s->label()])),
            ])
            ->recordActions([
                EditAction::make(),
                DeleteAction::make(),
            ]);
    }

    public static function getPages(): array
    {
        return [
            'index' => ManageArticles::route('/'),
        ];
    }
}
