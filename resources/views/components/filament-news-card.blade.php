@props([
    'news',
    'index' => 0,
    'preview' => false,
    'dashboard' => false,
])

<div {{ $attributes->class(['filament-news-card', 'filament-news-card--dashboard' => $dashboard]) }}>
    <x-filament::section
        :heading="$news->headline"
        :description="__('filament-news-feed::card.published_at', ['date' => ($news->published_at ?? now())->isoFormat('LL')])"
        :collapsible="!$preview && !$dashboard"
        :collapsed="!$preview && !$dashboard && ($index !== 0 || $news->is_read)"
        :icon="$news->type?->getIcon()"
        :icon-color="$news->type?->getColor() ?? 'gray'"
    >
        <x-slot name="afterHeader">
            @if (!$news->is_read && !$dashboard)
                <x-filament::badge
                    :size="\Filament\Support\Enums\Size::ExtraLarge"
                    :color="\Filament\Support\Colors\Color::Emerald"
                >
                    {{ __('filament-news-feed::card.new') }}
                </x-filament::badge>
            @endif
            @if($dashboard)
                <x-filament::button :tag="'a'" :href="\Muensmedia\FilamentNewsFeed\Filament\Pages\FilamentNewsFeedPage::getUrl()">
                    {{ __('filament-news-feed::card.more_info') }}
                </x-filament::button>
            @endif
        </x-slot>

        @if(!$dashboard)
            <div class="filament-news__content">
                {!! $news->content !!}
            </div>
        @endif

        @if (!$preview && !$dashboard)
            <x-slot name="footer">
                <x-filament::button
                    size="sm"
                    :color="$news->is_read ? 'gray' : 'primary'"
                    wire:click="{{ $news->is_read ? 'markFilamentNewsAsUnread' : 'markFilamentNewsAsRead' }}('{{ $news->uuid }}')"
                >
                    {{ $news->is_read ? __('filament-news-feed::card.mark_unread') : __('filament-news-feed::card.mark_read') }}
                </x-filament::button>
            </x-slot>
        @endif
    </x-filament::section>
</div>
