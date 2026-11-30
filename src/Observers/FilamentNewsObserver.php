<?php

namespace Muensmedia\FilamentNewsFeed\Observers;

use Muensmedia\FilamentNewsFeed\Models\FilamentNews;

class FilamentNewsObserver
{
    public function deleting(FilamentNews $filamentNews): void
    {
        $filamentNews->users()->detach();
    }
}
