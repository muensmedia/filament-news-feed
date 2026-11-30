<?php

namespace Muensmedia\FilamentNewsFeed;

use Filament\Contracts\Plugin;
use Filament\Panel;
use Muensmedia\FilamentNewsFeed\Filament\Pages\FilamentNewsFeedPage;
use Muensmedia\FilamentNewsFeed\Filament\Resources\FilamentNewsResource;

class FilamentNewsFeedPlugin implements Plugin
{
    private bool $registerWithResource = true;
    private bool $registerWithPage = true;

    private string $resource = FilamentNewsResource::class;
    private string $page = FilamentNewsFeedPage::class;
    public static function make(): static
    {
        return app(static::class);
    }

    public static function get(): static
    {
        /** @phpstan-ignore-next-line  */
        return filament(app(static::class)->getId());
    }

    public function getId(): string
    {
        return 'filament-news-feed';
    }

    public function withResource(bool|string $condition = true): static
    {
        if (is_string($condition)){
            $this->resource = $condition;
            $this->registerWithResource = true;
        }else{
            $this->registerWithResource = $condition;
        }
        return $this;
    }

    public function withPage(bool|string $condition = true): static
    {
        if (is_string($condition)){
            $this->page = $condition;
            $this->registerWithPage = true;
        }else{
            $this->registerWithPage = $condition;
        }
        return $this;
    }

    public function register(Panel $panel): void
    {
        $be = "happy";
        if($this->registerWithPage)
            $panel->pages([
               $this->page
            ]);

        if($this->registerWithResource)
            $panel->resources([
                $this->resource
            ]);
    }

    public function boot(Panel $panel): void {}
}
