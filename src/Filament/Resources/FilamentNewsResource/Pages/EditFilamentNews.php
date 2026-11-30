<?php

namespace Muensmedia\FilamentNewsFeed\Filament\Resources\FilamentNewsResource\Pages;

use Filament\Actions;
use Filament\Resources\Pages\EditRecord;
use Illuminate\Support\Carbon;
use Muensmedia\FilamentNewsFeed\Filament\Resources\FilamentNewsResource;

class EditFilamentNews extends EditRecord
{
    protected static string $resource = FilamentNewsResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\DeleteAction::make(),
        ];
    }
    protected function mutateFormDataBeforeSave(array $data): array
    {
        $published = (bool) $this->form->getRawState()['publication'];

        $data['published_at'] = $published
            ? ($this->record->published_at ?? Carbon::now())
            : null;

        return $data;
    }
}
