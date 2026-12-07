<div class="filament-news-card-outer">
    @if(filled($news))
        <x-filament-widgets::widget >
            <x-filament-news-feed::filament-news-card
                :news="$news"
                :dashboard="true"
            />
        </x-filament-widgets::widget>
    @endif
</div>

