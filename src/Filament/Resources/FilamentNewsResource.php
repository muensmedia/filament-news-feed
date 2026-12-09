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

    public static function getModelLabel(): string
    {
        return __('filament-news-feed::table.record');
    }

    public static function getPluralModelLabel(): string
    {
        return __('filament-news-feed::table.records');
    }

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
                Section::make()
                    ->heading(__('filament-news-feed::form.headlines.common'))
                    ->columnSpanFull()
                    ->columns(2)
                    ->schema([
                        Grid::make()->columnSpanFull()->schema([
                            TextInput::make('name')
                                ->label(__('filament-news-feed::form.fields.identifier'))
                                ->helperText(__('filament-news-feed::form.fields.identifier_help'))
                                ->required(),
                            ToggleButtons::make('publication')
                                ->visible(fn(string $operation) => $operation !== 'create')
                                ->options([
                                    false => __('filament-news-feed::form.fields.published_values.unpublished'),
                                    true => __('filament-news-feed::form.fields.published_values.published'),
                                ])
                                ->colors([
                                    false => Color::Amber,
                                    true => Color::Emerald,
                                ])
                                ->formatStateUsing(fn (?FilamentNews $record) => filled($record?->published_at) ? 1 : 0)
                                ->dehydrated(false)
                                ->grouped()
                                ->label(__('filament-news-feed::form.fields.published'))
                        ]),
                        Hidden::make('creator_uuid')
                            ->default($user->getKey()),
                        TextInput::make('creator.name')
                            ->visibleOn(['edit', 'view'])
                            ->formatStateUsing(fn (?FilamentNews $record) => $record?->creator?->getNewsMaintainerName())
                            ->label(__('filament-news-feed::form.fields.creator'))
                            ->readOnly()
                            ->disabled()
                            ->dehydrated(false),
                        DateTimePicker::make('published_at')
                            ->visibleOn(['edit', 'view'])
                            ->label(__('filament-news-feed::form.fields.published_at'))
                            ->readOnly()
                            ->disabled()
                            ->dehydrated(false),
                    ]),
                Section::make()
                    ->heading(__('filament-news-feed::form.headlines.content'))
                    ->hiddenOn('view')
                    ->columnSpanFull()
                    ->schema([
                        TextInput::make('headline')
                            ->label(__('filament-news-feed::form.fields.headline'))
                            ->live(true)
                            ->required(),
                        Select::make('type')
                            ->label(__('filament-news-feed::form.fields.type'))
                            ->live(false, 0)
                            ->selectablePlaceholder(false)
                            ->default(FilamentNewsTypeEnum::INFO)
                            ->options(FilamentNewsTypeEnum::class)
                            ->required(),
                        RichEditor::make('content')
                            ->live(false, 500)
                            ->label(__('filament-news-feed::form.fields.content'))
                            ->columnSpanFull()
                            ->required(),
                    ]),
                Section::make()->heading(__('filament-news-feed::form.headlines.preview'))
                    ->columnSpanFull()
                    ->schema([
                        TextEntry::make('preview')
                            ->hiddenLabel()
                            ->state(function (Get $get): HtmlString {
                                $content_text = strip_tags($get('content') ?: '');
                                $news = (new FilamentNews)->forceFill([
                                    'headline'     => $get('headline') ?: __('filament-news-feed::form.fields.headline'),
                                    'content'      => filled($content_text) ? $get('content') : ('<p>' . __('filament-news-feed::form.fields.content') . '</p>'),
                                    'type'         => $get('type') ?: FilamentNewsTypeEnum::INFO,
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
                    ->label(__('filament-news-feed::table.fields.identifier'))
                    ->toggleable()
                    ->toggledHiddenByDefault(),
                TextColumn::make('headline')
                    ->label(__('filament-news-feed::table.fields.headline')),
                TextColumn::make('creator.name')
                    ->formatStateUsing(fn (?FilamentNews $record) => $record?->creator?->getNewsMaintainerName())
                    ->toggleable()
                    ->label(__('filament-news-feed::table.fields.creator')),
                TextColumn::make('published_at')
                    ->label(__('filament-news-feed::table.fields.published_at'))
                    ->dateTime()
            ])
            ->filters([
                SelectFilter::make('type')
                    ->label(__('filament-news-feed::table.filters.type'))
                    ->options(FilamentNewsTypeEnum::class)
                    ->multiple(),
                SelectFilter::make('publication')
                    ->label(__('filament-news-feed::table.filters.published'))
                    ->options([
                        'published' => __('filament-news-feed::table.filters.published_values.published'),
                        'not published' => __('filament-news-feed::table.filters.published_values.unpublished'),
                    ])
                    ->query(function (Builder $query, array $data): Builder {
                        return match ($data['value']) {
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
