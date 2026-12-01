<?php

namespace App\Http\Controllers;

use App\Models\User;
use Carbon\CarbonImmutable;
use Carbon\CarbonInterface;
use Illuminate\Http\Request;
use Illuminate\View\View;

/**
 * Learners ranked by XP, this week (from Monday, on the learners' clock) or of
 * all time (?periode=semua). Shows the top 10 and, when the learner is further
 * down, their own row.
 */
class LeaderboardController extends Controller
{
    private const SHOWN = 10;

    public function __invoke(Request $request): View
    {
        // This week by default: a fresh race each Monday gives new learners a chance near the top.
        $weekly = $request->query('periode') !== 'semua';
        $since = $weekly
            ? CarbonImmutable::now(config('codequest.timezone'))->startOfWeek(CarbonInterface::MONDAY)->setTimezone(config('app.timezone'))
            : null;

        $ranking = User::leaderboard($since)
            ->map(fn (array $row) => [...$row, 'me' => $row['user']->is($request->user())]);
        $top = $ranking->take(self::SHOWN);

        return view('leaderboard', [
            'weekly' => $weekly,
            'top' => $top,
            'me' => $ranking->firstWhere('me', true),
            'meInTop' => $top->contains('me', true),
            'learners' => $ranking->count(),
        ]);
    }
}
