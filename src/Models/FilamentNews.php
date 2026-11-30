<?php
namespace Muensmedia\FilamentNewsFeed\Models;

use App\Models\User;
use Muensmedia\FilamentNewsFeed\Enums\FilamentNewsTypeEnum;
use Muensmedia\FilamentNewsFeed\Observers\FilamentNewsObserver;
use Illuminate\Database\Eloquent\Attributes\ObservedBy;
use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\Auth;

/**
 * @property string $uuid
 * @property string $creator_uuid
 * @property string $name
 * @property string $headline
 * @property FilamentNewsTypeEnum $type
 * @property string $content
 * @property Carbon $published_at
 * @property Carbon $created_at
 * @property Carbon $updated_at
 */
#[ObservedBy(FilamentNewsObserver::class)]
class FilamentNews extends Model
{
    use HasUuids;
    protected $primaryKey = 'uuid';

    protected $fillable = [
        'name',
        'creator_uuid',
        'headline',
        'type',
        'content',
        'published_at',
        'created_at',
        'updated_at',
    ];

    protected $casts = [
        'type' => FilamentNewsTypeEnum::class,
        'published_at' => 'datetime',
        'created_at' => 'datetime',
        'updated_at' => 'datetime',
    ];

    public function creator(): BelongsTo
    {
        return $this->belongsTo(User::class, 'creator_uuid', (new User)->getKeyName());
    }

    public function users(): BelongsToMany
    {
        return $this->belongsToMany(
            User::class,
            'filament_news_users',
            'news_uuid',
            'user_uuid',
            $this->getKeyName(),
            (new User)->getKeyName(),
        )->withTimestamps();
    }

    public function markAsReadByUser(?User $user = null): void
    {
        $this->users()->attach($user ?? Auth::user());
    }

    public function markAsUnreadByUser(?User $user = null): void
    {
        $this->users()->detach($user ?? Auth::user());
    }
}
