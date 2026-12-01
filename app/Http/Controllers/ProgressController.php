<?php

namespace App\Http\Controllers;

use App\Content\ContentException;
use App\Content\ContentRepository;
use App\Progress\LearnerProgress;
use Illuminate\Http\Request;
use Illuminate\View\View;

/**
 * The learner's progress: total XP, how far they are in each language, the XP
 * they earned on each of the last 7 days, and practice runs with wrong answers
 * worth reviewing.
 */
class ProgressController extends Controller
{
    public function __invoke(Request $request, ContentRepository $content): View
    {
        $user = $request->user();

        try {
            $languages = $content->languages();
        } catch (ContentException $e) {
            report($e);

            $languages = [];
        }

        $wrongAnswers = $user->answers()->where('correct', false)->pluck('question_id')->flip();
        $tracks = [];
        $review = [];

        foreach ($languages as $language) {
            $progress = LearnerProgress::of($user, $language);
            $stepsDone = $progress->lessonsDone() + $progress->practicesDone();

            $tracks[] = [
                'language' => $language,
                'currentLevel' => $progress->currentLevel(),
                'started' => $progress->hasStarted(),
                'lessonsDone' => $progress->lessonsDone(),
                'practicesDone' => $progress->practicesDone(),
                'levelsDone' => $progress->levelsDone(),
                'levelCount' => count($language->levels),
                'stepsDone' => $stepsDone,
                'stepCount' => $progress->stepCount(),
                'percent' => intdiv($stepsDone * 100, $progress->stepCount()),
                'xp' => $user->xpFor($language->contentIds()),
                'maxXp' => $language->totalXp(),
            ];

            foreach ($language->levels as $level) {
                $wrong = count(array_filter($level->questionIds(), fn (string $id) => $wrongAnswers->has($id)));

                if ($wrong > 0) {
                    $review[] = [
                        'language' => $language,
                        'level' => $level,
                        'wrong' => $wrong,
                        'passed' => $progress->isPracticeDone($level),
                        'url' => route('practice.results', [$language->key, $level->order]),
                    ];
                }
            }
        }

        // Practice that still blocks the next level comes first.
        usort($review, fn (array $a, array $b) => $a['passed'] <=> $b['passed']);

        $days = $user->xpByDay(7);
        $bestDay = max(array_column($days, 'xp'));

        return view('progress', [
            'user' => $user,
            'xp' => $user->xp(),
            'lessonsDone' => array_sum(array_column($tracks, 'lessonsDone')),
            'practicesDone' => array_sum(array_column($tracks, 'practicesDone')),
            'levelsDone' => array_sum(array_column($tracks, 'levelsDone')),
            'tracks' => $tracks,
            'days' => array_map(fn (array $day) => [
                'label' => $day['date']->locale(app()->getLocale())->isoFormat('ddd'),
                'date' => $day['date']->locale(app()->getLocale())->isoFormat('D MMMM'),
                'xp' => $day['xp'],
                'percent' => $bestDay > 0 ? intdiv($day['xp'] * 100, $bestDay) : 0,
                'today' => $day['date']->isToday(),
            ], $days),
            'activeDays' => count(array_filter(array_column($days, 'xp'))),
            'review' => $review,
        ]);
    }
}
