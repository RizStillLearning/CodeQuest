<?php

namespace App\Models;

use App\Content\ContentRepository;
use App\Content\Language;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

/**
 * A question a learner asks in the forum. Other learners answer it with replies.
 */
class Discussion extends Model
{
    /** Topic for questions that aren't about one language. */
    public const GENERAL = 'umum';

    protected $fillable = ['topic', 'title', 'body'];

    /**
     * Topics a discussion can be filed under, keyed by the stored value: each
     * language learners can study, then general questions.
     *
     * @return array<string, string>
     */
    public static function topics(): array
    {
        $languages = array_map(fn (Language $language) => $language->name, app(ContentRepository::class)->languages());

        return [...$languages, self::GENERAL => 'Umum'];
    }

    /**
     * @return BelongsTo<User, $this>
     */
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    /**
     * @return HasMany<Reply, $this>
     */
    public function replies(): HasMany
    {
        return $this->hasMany(Reply::class);
    }

    /**
     * Only the author may delete a discussion.
     */
    public function isAuthoredBy(User $user): bool
    {
        return $this->user()->is($user);
    }
}
