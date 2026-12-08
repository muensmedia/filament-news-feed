<?php


namespace Muensmedia\FilamentNewsFeed;

use Filament\Support\Assets\Css;
use Filament\Support\Facades\FilamentAsset;
use Spatie\LaravelPackageTools\Package;
use Spatie\LaravelPackageTools\PackageServiceProvider;

class FilamentNewsFeedServiceProvider extends PackageServiceProvider
{
    public function configurePackage(Package $package): void
    {
        $package
            ->name('filament-news-feed')
            ->hasMigrations([
                '2026_11_20_150902_create_filament_news_table',
            ])
            ->hasTranslations()
            ->hasViews();
    }
}
