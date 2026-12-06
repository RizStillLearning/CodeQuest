<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

/**
 * A learner's answer to a discussion.
 */
class Reply extends Model
{
    protected $fillable = ['user_id', 'body'];

    /** A new reply brings its discussion back to the top of the forum. */
    protected $touches = ['discussion'];

    /**
     * @return BelongsTo<Discussion, $this>
     */
    public function discussion(): BelongsTo
    {
        return $this->belongsTo(Discussion::class);
    }

    /**
     * @return BelongsTo<User, $this>
     */
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    /**
     * Only the author may delete a reply.
     */
    public function isAuthoredBy(User $user): bool
    {
        return $this->user()->is($user);
    }
}
