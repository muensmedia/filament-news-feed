<?php

namespace Muensmedia\FilamentNewsFeed\Filament\Resources\FilamentNewsResource\Pages;

use Filament\Actions;
use Filament\Resources\Pages\ListRecords;
use Muensmedia\FilamentNewsFeed\Filament\Resources\FilamentNewsResource;

class ListFilamentNews extends ListRecords
{
    protected static string $resource = FilamentNewsResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\CreateAction::make(),
        ];
    }
}
