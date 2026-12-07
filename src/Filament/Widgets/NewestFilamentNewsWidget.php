<?php

namespace Muensmedia\FilamentNewsFeed\Filament\Widgets;

use App\Models\User;
use Filament\Widgets\Widget;
use Illuminate\Support\Facades\Auth;
use Muensmedia\FilamentNewsFeed\Models\FilamentNews;

class NewestFilamentNewsWidget extends Widget
{
    protected string $view = 'filament-news-feed::widgets.newest-filament-news-widget';
    protected int | string | array $columnSpan = 'full';
    protected static ?int $sort = -100;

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
                ->whereNotIn('uuid', $user->filamentNews()->pluck('uuid'))
                ->orderByDesc('published_at')
                ->first(),
        ];
    }
}
