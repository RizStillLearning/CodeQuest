<?php

namespace App\Http\Controllers;

use App\Content\Language;
use App\Content\Level;
use App\Content\Question;
use App\Content\QuestionType;
use App\Models\Answer;
use App\Models\Completion;
use App\Models\XpAward;
use App\Piston\Piston;
use App\Piston\PistonUnavailable;
use App\Progress\LearnerProgress;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

/**
 * A level's practice questions, one per page. Answers are checked here, never in
 * the browser, and each one is saved as soon as it's given. The practice is done,
 * and the next level unlocks, once every question is answered with at least the
 * level's minimum score. Each question gives its XP for its first correct answer.
 * A write_code answer is a program: Piston runs it with the question's `input`, and
 * it's correct when it prints the question's `answer`. A question with a `check` then
 * runs it again with other input or other starting values, so a program that prints
 * the answer directly instead of computing it fails. Before answering, learners can
 * run their code, with input they type, to see what it prints and, when it read the
 * sample input, whether that matches the expected output; only the answer is graded.
 */
class PracticeController extends Controller
{
    // Each run takes a moment of the Piston server, so one learner can't keep it busy.
    private const RUNS_PER_MINUTE = 20;

    private const PISTON_DOWN = 'Kodemu belum bisa dijalankan karena ada gangguan di server. Kodemu masih ada di editor, coba lagi sebentar lagi.';

    public function show(Request $request, Language $language, Level $level, int $number): View
    {
        $question = $level->questions[$number - 1] ?? abort(404);
        $this->ensureUnlocked(LearnerProgress::of($request->user(), $language)->isPracticeOpen($level), $language);

        $answers = $request->user()->answers()->whereIn('question_id', $level->questionIds())->get()->keyBy('question_id');
        $total = count($level->questions);
        $isLast = $number === $total;

        return view('practice.show', [
            'language' => $language,
            'level' => $level,
            'question' => $question,
            'number' => $number,
            'progressLabel' => "Soal {$number} dari {$total}",
            'progress' => intdiv($number * 100, $total),
            'attempt' => $answers->get($question->id),
            'questions' => $this->review($language, $level, $answers),
            'answered' => $answers->count(),
            'nextUrl' => $isLast
                ? route('practice.results', [$language->key, $level->order])
                : route('practice.show', [$language->key, $level->order, $number + 1]),
            'nextLabel' => $isLast ? 'Lihat hasil' : 'Soal berikutnya',
            // Set by answer() only when this answer earned new XP.
            'xpEarned' => $request->session()->get('xpEarned'),
            // Set by run(): what the learner's code printed, before they answer, and whether it
            // matches the expected output (null when it read other input than the sample).
            'run' => $request->session()->get('run'),
        ]);
    }

    /**
     * Runs a write_code answer without grading it, so the learner can check it first.
     */
    public function run(Request $request, Piston $piston, Language $language, Level $level, int $number): RedirectResponse
    {
        $question = $level->questions[$number - 1] ?? abort(404);
        $this->ensureUnlocked(LearnerProgress::of($request->user(), $language)->isPracticeOpen($level), $language);
        abort_unless($question->type->expectsProgram(), 404);

        $data = $request->validate([
            'answer' => $this->answerRules($question),
            'input' => ['nullable', 'string', 'max:2000'],
        ]);
        // Back to the editor, with the output right under it.
        $back = redirect()->to(route('practice.show', [$language->key, $level->order, $number]).'#cq-editor')->withInput();
        $limit = "code-runs:{$request->user()->id}";

        if (RateLimiter::tooManyAttempts($limit, self::RUNS_PER_MINUTE)) {
            return $back->withErrors(['answer' => 'Kamu menjalankan kode terlalu sering. Tunggu '.RateLimiter::availableIn($limit).' detik, lalu coba lagi.']);
        }

        RateLimiter::hit($limit);

        try {
            $result = $piston->run($language->key, $data['answer'], $data['input'] ?? '');
        } catch (PistonUnavailable $e) {
            report($e);

            return $back->withErrors(['answer' => self::PISTON_DOWN]);
        }

        // Output for other input can't be compared: only the sample's expected output is known.
        $matches = $question->isSampleInput($data['input'] ?? null)
            ? $result->error === null && $question->isCorrect($result->output)
            : null;

        return $back->with('run', ['output' => $result->output, 'error' => $result->error, 'matches' => $matches]);
    }

    public function answer(Request $request, Piston $piston, Language $language, Level $level, int $number): RedirectResponse
    {
        $question = $level->questions[$number - 1] ?? abort(404);
        $user = $request->user();
        $this->ensureUnlocked(LearnerProgress::of($user, $language)->isPracticeOpen($level), $language);

        $redirect = redirect()->route('practice.show', [$language->key, $level->order, $number]);

        // The first answer counts: a resubmitted form (Back button, double click) doesn't replace it.
        if ($user->answers()->where('question_id', $question->id)->exists()) {
            return $redirect;
        }

        $answer = $request->validate(['answer' => $this->answerRules($question)])['answer'];
        $result = $check = null;

        if ($question->type->expectsProgram()) {
            $changed = $question->check?->missing($answer) ?? [];

            // Not graded, like a form error: the check needs the given code to replace its values.
            if ($changed !== []) {
                return $redirect->withInput()->withErrors(['answer' => 'Kode yang sudah diberikan jangan diubah atau dihapus: '.implode(', ', $changed).'. Kembalikan seperti semula, lalu kirim lagi.']);
            }

            try {
                $result = $piston->run($language->key, $answer, $question->input ?? '');
                $correct = $result->error === null && $question->isCorrect($result->output);

                // A wrong output is wrong already; the check only catches a right one printed directly.
                if ($correct && $question->check !== null) {
                    $check = $piston->run($language->key, $question->check->program($answer), $question->check->input ?? '');
                    $correct = $check->error === null && $question->passesCheck($check->output);
                }
            } catch (PistonUnavailable $e) {
                report($e);

                // Nothing is saved: the code wasn't checked, so it isn't wrong either.
                return $redirect->withInput()->withErrors(['answer' => self::PISTON_DOWN]);
            }
        } else {
            $correct = $question->isCorrect($answer);
        }

        $user->answers()->create([
            'question_id' => $question->id,
            'answer' => $answer,
            'output' => $result?->output,
            'error' => $result?->error,
            'check_output' => $check?->output,
            'check_error' => $check?->error,
            'correct' => $correct,
        ]);

        $results = $user->answers()->whereIn('question_id', $level->questionIds())->pluck('correct');

        if ($results->count() === count($level->questions) && $results->filter()->count() >= $level->requiredCorrect()) {
            $user->completions()->firstOrCreate(['type' => Completion::PRACTICE, 'content_id' => $level->id]);
        }

        // A question's XP comes with its first correct answer, so retrying a practice doesn't earn it again.
        if ($correct && $user->awardXp(XpAward::QUESTION, $question->id, $question->xp)) {
            return $redirect->with('xpEarned', $question->xp);
        }

        return $redirect;
    }

    public function results(Request $request, Language $language, Level $level): View
    {
        $progress = LearnerProgress::of($request->user(), $language);
        $this->ensureUnlocked($progress->isPracticeOpen($level), $language);

        $answers = $request->user()->answers()->whereIn('question_id', $level->questionIds())->get()->keyBy('question_id');
        $review = $this->review($language, $level, $answers);
        $states = array_column($review, 'state');
        $correct = count(array_keys($states, 'correct', true));
        $unanswered = count(array_keys($states, 'unanswered', true));
        $nextLevel = $language->levelAfter($level);

        return view('practice.results', [
            'language' => $language,
            'level' => $level,
            'review' => $review,
            'total' => count($review),
            'correct' => $correct,
            'unanswered' => $unanswered,
            'required' => $level->requiredCorrect(),
            'failed' => $unanswered === 0 && $correct < $level->requiredCorrect(),
            'xp' => $request->user()->xpFor($level->questionIds()),
            'maxXp' => $level->questionXp(),
            // Shown once the next level is unlocked, which also covers a pass in an earlier run.
            'nextLevel' => $nextLevel && $progress->isLevelOpen($nextLevel) ? $nextLevel : null,
            'nextLevelUrl' => $nextLevel ? route('levels.show', [$language->key, $nextLevel->order]) : null,
        ]);
    }

    /**
     * Every question of the level and how it was answered in the current run: the
     * question numbers beside each question and the list on the results page.
     *
     * @param  Collection<string, Answer>  $answers  the level's answers, keyed by question id
     * @return list<array{number: int, type: QuestionType, prompt: string, state: string, url: string}>
     */
    private function review(Language $language, Level $level, Collection $answers): array
    {
        $review = [];

        foreach ($level->questions as $index => $question) {
            $review[] = [
                'number' => $index + 1,
                'type' => $question->type,
                'prompt' => $question->prompt,
                'state' => match ($answers->get($question->id)?->correct) {
                    true => 'correct',
                    false => 'wrong',
                    null => 'unanswered',
                },
                'url' => route('practice.show', [$language->key, $level->order, $index + 1]),
            ];
        }

        return $review;
    }

    private function answerRules(Question $question): array
    {
        return match ($question->type) {
            QuestionType::MultipleChoice, QuestionType::CaseStudy => ['required', 'string', Rule::in($question->options)],
            QuestionType::WriteCode => ['required', 'string', 'max:5000'],
            default => ['required', 'string', 'max:1000'],
        };
    }

    /**
     * Starts a fresh run. The level's practice stays completed.
     */
    public function restart(Request $request, Language $language, Level $level): RedirectResponse
    {
        $this->ensureUnlocked(LearnerProgress::of($request->user(), $language)->isPracticeOpen($level), $language);

        $request->user()->answers()->whereIn('question_id', $level->questionIds())->delete();

        return redirect()->route('practice.show', [$language->key, $level->order, 1]);
    }
}
