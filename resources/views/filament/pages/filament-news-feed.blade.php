<x-filament-panels::page>
    @foreach ($news as $index => $item)
        <div wire:key="filament-news-{{ $item->uuid }}">
            <x-filament-news-feed::filament-news-card :news="$item" :index="$index" />
        </div>
    @endforeach
</x-filament-panels::page>
