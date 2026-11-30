<?php
namespace Muensmedia\FilamentNewsFeed\Traits;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Muensmedia\FilamentNewsFeed\Models\FilamentNews;

trait ReadsFilamentNews
{
    public function filamentNews(): BelongsToMany
    {
        return $this->belongsToMany(
            FilamentNews::class,
            'filament_news_users',
            'user_uuid',
            'news_uuid',
            $this->getKeyName(),
            (new FilamentNews)->getKeyName(),
        )->withTimestamps();
    }

    public function markFilamentNewsAsRead(FilamentNews $filamentNews): void
    {
        $this->filamentNews()->attach($filamentNews);
    }

    public function markFilamentNewsAsUnread(FilamentNews $filamentNews): void
    {
        $this->filamentNews()->detach($filamentNews);
    }
}
