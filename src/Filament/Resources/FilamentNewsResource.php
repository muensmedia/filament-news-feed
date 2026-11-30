<?php

namespace Muensmedia\FilamentNewsFeed\Filament\Resources;

use App\Models\User;
use Filament\Actions\Action;
use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Actions\ViewAction;
use Filament\Infolists\Components\TextEntry;
use Filament\Schemas\Components\Grid;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Components\Utilities\Get;
use Filament\Support\Enums\Size;
use Muensmedia\FilamentNewsFeed\Enums\FilamentNewsTypeEnum;
use Muensmedia\FilamentNewsFeed\Filament\Resources\FilamentNewsResource\Pages\CreateFilamentNews;
use Muensmedia\FilamentNewsFeed\Filament\Resources\FilamentNewsResource\Pages\EditFilamentNews;
use Muensmedia\FilamentNewsFeed\Filament\Resources\FilamentNewsResource\Pages\ListFilamentNews;
use Muensmedia\FilamentNewsFeed\Models\FilamentNews;
use Filament\Forms\Components\DateTimePicker;
use Filament\Forms\Components\Hidden;
use Filament\Forms\Components\RichEditor;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\ToggleButtons;
use Filament\Resources\Resource;
use Filament\Support\Colors\Color;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Filters\SelectFilter;
use Filament\Tables\Table;
use Filament\Schemas\Schema;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Blade;
use Illuminate\Support\HtmlString;

class FilamentNewsResource extends Resource
{
    protected static ?string $slug = 'filament-news';
    protected static ?string $model = FilamentNews::class;
    protected static string|null|\BackedEnum $navigationIcon = 'heroicon-o-rectangle-stack';

    protected static ?string $label = 'Neuigkeit';
    protected static ?string $pluralLabel = 'Neuigkeiten';

    public static function canAccess(): bool
    {
        /** @var User $user */
        $user = Auth::user();
        return $user->canMaintainFilamentNews();
    }

    public static function form(Schema $schema): Schema
    {
        /** @var User $user */
        $user = Auth::user();
        return $schema
            ->schema([
                Section::make()->heading('Generelle Informationen')
                    ->columnSpanFull()
                    ->columns(2)
                    ->schema([
                        Grid::make()->columnSpanFull()->schema([
                            TextInput::make('name')->label('Interner Bezeichner')->required(),
                            ToggleButtons::make('publication')
                                ->visible(fn(string $operation) => $operation !== 'create')
                                ->options([
                                    false => 'nicht veröffentlicht',
                                    true => 'veröffentlicht',
                                ])
                                ->colors([
                                    false => Color::Amber,
                                    true => Color::Emerald,
                                ])
                                ->formatStateUsing(fn (?FilamentNews $record) => filled($record?->published_at) ? 1 : 0)
                                ->dehydrated(false)
                                ->grouped()
                                ->label('Veröffentlicht')
                        ]),
                        Hidden::make('creator_uuid')
                            ->default($user->getKey()),
                        TextInput::make('creator.name')
                            ->visibleOn(['edit', 'view'])
                            ->formatStateUsing(fn (?FilamentNews $record) => $record?->creator?->getNewsMaintainerName())
                            ->label('Ersteller')
                            ->readOnly()
                            ->disabled()
                            ->dehydrated(false),
                        DateTimePicker::make('published_at')
                            ->visibleOn(['edit', 'view'])
                            ->label('Veröffentlicht am')
                            ->readOnly()
                            ->disabled()
                            ->dehydrated(false),
                    ]),
                Section::make()->heading('Inhalt')
                    ->columnSpanFull()
                    ->columns(2)
                    ->schema([
                        TextInput::make('headline')
                            ->label('Überschrift')
                            ->required(),
                        Select::make('type')
                            ->label('Typ')
                            ->selectablePlaceholder(false)
                            ->default(FilamentNewsTypeEnum::INFO)
                            ->options(FilamentNewsTypeEnum::class)
                            ->required(),
                        RichEditor::make('content')
                            ->label('Inhalt')
                            ->columnSpanFull()
                            ->required(),
                    ]),
                Section::make()->heading('Vorschau')
                    ->columnSpanFull()
                    ->collapsible()
                    ->collapsed(fn(string $operation) => $operation !== 'view')
                    ->headerActions([
                        Action::make('refreshPreview')
                            ->hidden(fn(string $operation) => $operation === 'view')
                            ->label('Aktualisieren')
                            ->icon('heroicon-o-arrow-path')
                            ->action(fn () => null),
                    ])
                    ->schema([
                        TextEntry::make('preview')
                            ->hiddenLabel()
                            ->state(function (Get $get): HtmlString {
                                $news = (new FilamentNews)->forceFill([
                                    'headline'     => $get('headline') ?: 'Überschrift',
                                    'content'      => $get('content') ?: '<p>Inhalt der Neuigkeit …</p>',
                                    'type'         => $get('type'),
                                    'published_at' => Carbon::now(),
                                ]);
                                $news->is_read = false;
                                return new HtmlString(Blade::render(
                                    '<x-filament-news-feed::filament-news-card :news="$news" :preview="true" />',
                                    ['news' => $news],
                                ));
                            }),
                    ]),
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('name')
                    ->label('Interner Bezeichner'),
                TextColumn::make('headline')
                    ->label('Überschrift'),
                TextColumn::make('creator.name')
                    ->formatStateUsing(fn (?FilamentNews $record) => $record?->creator?->getNewsMaintainerName())
                    ->label('Ersteller'),
                TextColumn::make('published_at')->label('Veröffentlicht am')
                    ->dateTime('d.m.Y H:i')
            ])
            ->filters([
                SelectFilter::make('type')
                    ->label('Typ')
                    ->options(FilamentNewsTypeEnum::class)
                    ->multiple(),
                SelectFilter::make('publication')
                    ->label('Veröffentlicht')
                    ->options([
                        'published' => "Nur veröffentlicht",
                        'not published' => "Nur nicht veröffentlicht",
                    ])
                    ->query(function (Builder $query, array $data): Builder {
                        $value = $data['value'];
                        return match ($value) {
                            'published' => $query->whereNotNull('published_at'),
                            'not published' => $query->whereNull('published_at'),
                            default => $query,
                        };
                    })
            ])
            ->recordActions([
                EditAction::make()->iconButton(),
                ViewAction::make()->iconButton(),
            ])
            ->toolbarActions([
                BulkActionGroup::make([
                    DeleteBulkAction::make(),
                ]),
            ]);
    }

    public static function getPages(): array
    {
        return [
            'index' => ListFilamentNews::route('/'),
            'create' => CreateFilamentNews::route('/create'),
            'edit' => EditFilamentNews::route('/{record}/edit'),
        ];
    }
}
