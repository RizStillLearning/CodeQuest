<?php

namespace App\Models;

// use Illuminate\Contracts\Auth\MustVerifyEmail;
use App\Content\Level;
use Carbon\CarbonImmutable;
use Carbon\CarbonInterface;
use Database\Factories\UserFactory;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Illuminate\Support\Collection;
use Illuminate\Support\Str;

class User extends Authenticatable
{
    /** @use HasFactory<UserFactory> */
    use HasFactory, Notifiable;

    /**
     * The attributes that are mass assignable.
     *
     * @var list<string>
     */
    protected $fillable = [
        'name',
        'email',
        'password',
    ];

    /**
     * The attributes that should be hidden for serialization.
     *
     * @var list<string>
     */
    protected $hidden = [
        'password',
        'remember_token',
    ];

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
        ];
    }

    /**
     * First word of the name, used in greetings.
     */
    public function firstName(): string
    {
        return Str::before(trim($this->name), ' ');
    }

    /**
     * First name plus the initial of the last name ("Siti A."), for lists other
     * learners see, like the leaderboard.
     */
    public function shortName(): string
    {
        $words = preg_split('/\s+/', trim($this->name));

        return count($words) > 1 ? $words[0].' '.mb_strtoupper(mb_substr(end($words), 0, 1)).'.' : $words[0];
    }

    /**
     * Single letter shown in the avatar circle.
     */
    public function initial(): string
    {
        return mb_strtoupper(mb_substr(trim($this->name), 0, 1)) ?: '?';
    }

    /**
     * @return HasMany<Completion, $this>
     */
    public function completions(): HasMany
    {
        return $this->hasMany(Completion::class);
    }

    /**
     * @return HasMany<Answer, $this>
     */
    public function answers(): HasMany
    {
        return $this->hasMany(Answer::class);
    }

    /**
     * @return HasMany<XpAward, $this>
     */
    public function xpAwards(): HasMany
    {
        return $this->hasMany(XpAward::class);
    }

    /**
     * @return HasMany<Discussion, $this>
     */
    public function discussions(): HasMany
    {
        return $this->hasMany(Discussion::class);
    }

    /**
     * @return HasMany<Reply, $this>
     */
    public function replies(): HasMany
    {
        return $this->hasMany(Reply::class);
    }

    /**
     * The questions of a level's practice the learner may answer again: the wrong
     * ones, once every question is answered. Correct answers are kept, so there's
     * nothing to retry when all of them are right.
     *
     * @return list<string> question ids, in the level's order
     */
    public function questionsToRetry(Level $level): array
    {
        $correct = $this->answers()->whereIn('question_id', $level->questionIds())->pluck('correct', 'question_id');

        if ($correct->count() < count($level->questions)) {
            return [];
        }

        return array_values(array_filter($level->questionIds(), fn (string $id) => ! $correct[$id]));
    }

    /**
     * Gives the XP for a lesson or question once: opening a lesson or answering
     * a question again earns nothing more. Returns whether it's new XP.
     */
    public function awardXp(string $type, string $contentId, int $xp): bool
    {
        return $this->xpAwards()->createOrFirst(['type' => $type, 'content_id' => $contentId], ['xp' => $xp])->wasRecentlyCreated;
    }

    public function xp(): int
    {
        return (int) $this->xpAwards()->sum('xp');
    }

    /**
     * XP earned from these lessons and questions, e.g. one language's or one level's.
     *
     * @param  list<string>  $contentIds
     */
    public function xpFor(array $contentIds): int
    {
        return (int) $this->xpAwards()->whereIn('content_id', $contentIds)->sum('xp');
    }

    /**
     * Learners with XP, most XP first, each with their rank. Equal XP shares a
     * rank, and the learner who reached it first is listed first. With $since,
     * only XP earned from then on counts.
     *
     * @return Collection<int, array{user: User, xp: int, rank: int}>
     */
    public static function leaderboard(?CarbonInterface $since = null): Collection
    {
        $period = fn (Builder $awards) => $since ? $awards->where('created_at', '>=', $since) : $awards;

        $rows = static::query()
            ->whereHas('xpAwards', $period)
            ->withSum(['xpAwards as period_xp' => $period], 'xp')
            ->withMax(['xpAwards as reached_at' => $period], 'created_at')
            ->get()
            ->map(fn (User $user) => ['user' => $user, 'xp' => (int) $user->period_xp, 'reached_at' => $user->reached_at])
            ->sortBy([['xp', 'desc'], ['reached_at', 'asc']])
            ->values();

        return $rows->map(fn (array $row) => [
            'user' => $row['user'],
            'xp' => $row['xp'],
            'rank' => $rows->where('xp', '>', $row['xp'])->count() + 1,
        ]);
    }

    /**
     * XP earned on each of the last $days days, oldest first. Days follow the
     * learners' clock (config codequest.timezone), not the UTC stored times.
     *
     * @return list<array{date: CarbonImmutable, xp: int}>
     */
    public function xpByDay(int $days): array
    {
        $timezone = config('codequest.timezone');
        $today = CarbonImmutable::now($timezone)->startOfDay();
        $first = $today->subDays($days - 1);

        $totals = $this->xpAwards()
            ->where('created_at', '>=', $first->setTimezone(config('app.timezone')))
            ->get(['xp', 'created_at'])
            ->groupBy(fn (XpAward $award) => $award->created_at->setTimezone($timezone)->toDateString())
            ->map(fn ($awards) => $awards->sum('xp'));

        $byDay = [];

        for ($day = $first; $day <= $today; $day = $day->addDay()) {
            $byDay[] = ['date' => $day, 'xp' => $totals->get($day->toDateString(), 0)];
        }

        return $byDay;
    }
}
