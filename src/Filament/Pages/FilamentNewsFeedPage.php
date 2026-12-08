<?php

namespace Muensmedia\FilamentNewsFeed\Filament\Pages;

use App\Models\User;
use Illuminate\Contracts\Support\Htmlable;
use Muensmedia\FilamentNewsFeed\Models\FilamentNews;
use Filament\Actions\Action;
use Filament\Pages\Page;
use Filament\Support\Colors\Color;
use Illuminate\Support\Carbon;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\Auth;

class FilamentNewsFeedPage extends Page
{
    protected static ?string $slug = "news-feed";
    protected static string|null|\BackedEnum $navigationIcon = 'heroicon-o-document-text';
    protected static ?int $navigationSort = 999;

    protected string $view = 'filament-news-feed::filament.pages.filament-news-feed';

    public Collection $data;

    public static function getNavigationLabel(): string {
        return __('filament-news-feed::feed.navigation');
    }

    public function getHeading(): string
    {
        return __('filament-news-feed::feed.title');
    }

    protected function getViewData(): array
    {
        /** @var User $user */
        $user = Auth::user();
        return [
            'news' => FilamentNews::query()
                ->whereNotNull('published_at')
                ->withExists([
                    'users as is_read' => fn ($query) => $query->where('users.'.$user->getKeyName(), $user->getKey()),
                ])
                ->orderByDesc('published_at')
                ->where('published_at', '>=', Carbon::now()->subdays(60))
                ->get(),
        ];
    }

    protected function getHeaderActions(): array
    {
        /** @var User $user */
        $user = Auth::user();
        return [
            Action::make('markAllAsRead')
                ->label(__('filament-news-feed::feed.mark_read_all'))
                ->requiresConfirmation()
                ->action(fn () => $user->filamentNews()->sync(FilamentNews::query()->pluck('uuid')))
        ];
    }

    public static function getNavigationBadge(): ?string
    {
        /** @var User $user */
        $user = Auth::user();
        $unreadCount = FilamentNews::whereNotNull('published_at')
            ->where('published_at', '>=', Carbon::now()->subdays(60))
            ->whereDoesntHave('users', fn ($query) => $query->where('users.'.$user->getKeyName(), $user->getKey()))
            ->count();
        return $unreadCount > 0 ? $unreadCount : null;
    }

    public static function getNavigationBadgeColor(): string|array|null
    {
        return Color::Emerald;
    }

    public function markFilamentNewsAsRead(string $uuid): void
    {
        FilamentNews::findOrFail($uuid)->markAsReadByUser();
    }

    public function markFilamentNewsAsUnread(string $uuid): void
    {
        FilamentNews::findorFail($uuid)->markAsUnreadByUser();
    }
}
