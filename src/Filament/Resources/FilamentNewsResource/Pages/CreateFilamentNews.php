<?php

namespace Muensmedia\FilamentNewsFeed\Filament\Resources\FilamentNewsResource\Pages;

use Filament\Resources\Pages\CreateRecord;
use Muensmedia\FilamentNewsFeed\Filament\Resources\FilamentNewsResource;

class CreateFilamentNews extends CreateRecord
{
    protected static string $resource = FilamentNewsResource::class;

    protected static bool $canCreateAnother = false;
}
