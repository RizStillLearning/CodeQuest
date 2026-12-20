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
use App\Piston\Run;
use App\Progress\LearnerProgress;
use App\ViewModels\TestCases;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

/**
 * A level's practice questions, one per page. Answers are checked here, never in
 * the browser, and each one is saved as soon as it's given. The practice is done,
 * and the next level unlocks, once every question is answered with at least the
 * level's minimum score. Each question gives its XP for its first correct answer.
 * Once every question is answered, only the wrong ones can be answered again
 * (User::questionsToRetry).
 * A write_code answer is a program: Piston runs it with the question's `input`, and
 * it's correct when it prints the question's `answer`. A question with a `check` then
 * runs it again with other input or other starting values, so a program that prints
 * the answer directly instead of computing it fails. Learners see both runs as test
 * cases, each with its output and whether it's right. Before answering, they can run
 * their code through the same test cases, or with input they type just to see what it
 * prints; only the answer is graded.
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
        $saved = $answers->get($question->id);
        // A question being retried is answered from scratch, without its old feedback.
        $attempt = $saved?->retrying ? null : $saved;
        // How the learner's code did in each test case: their answer, or what run() just ran.
        $tests = $attempt && $question->type->expectsProgram()
            ? TestCases::results($question, $attempt->answer, ...$attempt->runs())
            : $request->session()->get('tests');
        $passed = array_column($tests ?? [], 'passed');
        $total = count($level->questions);
        $questions = $this->review($language, $level, $answers);
        // The newest answer is the one that finished the run, once nothing is left to answer.
        $next = $this->nextQuestion($questions, $number, isNewest: $attempt?->id === $answers->max('id'));

        return view('practice.show', [
            'language' => $language,
            'level' => $level,
            'question' => $question,
            'number' => $number,
            'progressLabel' => "Soal {$number} dari {$total}",
            'progress' => intdiv($number * 100, $total),
            'attempt' => $attempt,
            'questions' => $questions,
            'answered' => $answers->count(),
            'nextUrl' => $next['url'] ?? route('practice.results', [$language->key, $level->order]),
            'nextLabel' => $next ? 'Soal berikutnya' : 'Lihat hasil',
            // Set by answer() only when this answer earned new XP.
            'xpEarned' => $request->session()->get('xpEarned'),
            'tests' => $tests,
            'passed' => count(array_filter($passed)),
            // The sample's output is right but the check's isn't: likely printed instead of computed.
            'onlyCheckFailed' => $passed === [true, false],
            // Set by run() instead of the test cases when the code read other input than the sample.
            'run' => $request->session()->get('run'),
        ]);
    }

    /**
     * Runs a write_code answer without grading it, so the learner can check it first: through
     * the test cases, or with the input they typed in the console instead of the sample.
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
        $page = route('practice.show', [$language->key, $level->order, $number]);
        $back = redirect()->to("{$page}#cq-editor")->withInput();
        // The buttons, with the output right under them.
        $results = redirect()->to("{$page}#cq-run")->withInput();
        $limit = "code-runs:{$request->user()->id}";

        if (RateLimiter::tooManyAttempts($limit, self::RUNS_PER_MINUTE)) {
            return $back->withErrors(['answer' => 'Kamu menjalankan kode terlalu sering. Tunggu '.RateLimiter::availableIn($limit).' detik, lalu coba lagi.']);
        }

        RateLimiter::hit($limit);

        try {
            if ($question->isSampleInput($data['input'] ?? null)) {
                return $results->with('tests', TestCases::results($question, $data['answer'], ...$this->runTests($piston, $language, $question, $data['answer'])));
            }

            // Only the test cases' expected output is known, so this one can't be compared.
            $result = $piston->run($language->key, $data['answer'], $data['input'] ?? '');
        } catch (PistonUnavailable $e) {
            report($e);

            return $back->withErrors(['answer' => self::PISTON_DOWN]);
        }

        return $results->with('run', ['output' => $result->output, 'error' => $result->error]);
    }

    /**
     * Runs a program through the question's test cases. The check is left out when the
     * program already hit an error, or changed the given code whose values it replaces.
     *
     * @return array{Run, ?Run} the run with the question's input, and the check's
     *
     * @throws PistonUnavailable
     */
    private function runTests(Piston $piston, Language $language, Question $question, string $program): array
    {
        $run = $piston->run($language->key, $program, $question->input ?? '');
        $check = $question->check;

        if ($check === null || $run->error !== null || $check->missing($program) !== []) {
            return [$run, null];
        }

        return [$run, $piston->run($language->key, $check->program($program), $check->input ?? '')];
    }

    public function answer(Request $request, Piston $piston, Language $language, Level $level, int $number): RedirectResponse
    {
        $question = $level->questions[$number - 1] ?? abort(404);
        $user = $request->user();
        $this->ensureUnlocked(LearnerProgress::of($user, $language)->isPracticeOpen($level), $language);

        $redirect = redirect()->route('practice.show', [$language->key, $level->order, $number]);

        // The first answer counts: a resubmitted form (Back button, double click) doesn't replace it.
        if ($user->answers()->where('question_id', $question->id)->where('retrying', false)->exists()) {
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
                [$result, $check] = $this->runTests($piston, $language, $question, $answer);
                $correct = $question->passes($result) && ($check === null || $question->passesCheck($check));
            } catch (PistonUnavailable $e) {
                report($e);

                // Nothing is saved: the code wasn't checked, so it isn't wrong either.
                return $redirect->withInput()->withErrors(['answer' => self::PISTON_DOWN]);
            }
        } else {
            $correct = $question->isCorrect($answer);
        }

        DB::transaction(function () use ($user, $question, $answer, $result, $check, $correct) {
            // A new row rather than an update, so the newest answer keeps the highest id (see show).
            $user->answers()->where('question_id', $question->id)->where('retrying', true)->delete();
            $user->answers()->create([
                'question_id' => $question->id,
                'answer' => $answer,
                'output' => $result?->output,
                'error' => $result?->error,
                'check_output' => $check?->output,
                'check_error' => $check?->error,
                'correct' => $correct,
            ]);
        });

        $results = $user->answers()->whereIn('question_id', $level->questionIds())->pluck('correct');

        if ($results->count() === count($level->questions) && $results->filter()->count() >= $level->requiredCorrect()) {
            $user->completions()->firstOrCreate(['type' => Completion::PRACTICE, 'content_id' => $level->id]);
        }

        // A question's XP comes with its first correct answer, so it can't be earned again.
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
        $open = array_values(array_filter($review, fn (array $item) => $item['open']));
        $nextLevel = $language->levelAfter($level);

        return view('practice.results', [
            'language' => $language,
            'level' => $level,
            'review' => $review,
            'total' => count($review),
            'correct' => $correct,
            'unanswered' => $unanswered,
            'retrying' => count($open) - $unanswered,
            'continueUrl' => $open[0]['url'] ?? null,
            'retryCount' => count($request->user()->questionsToRetry($level)),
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
     * question numbers beside each question and the list on the results page. An open
     * one can be answered: it's unanswered, or wrong and being retried.
     *
     * @param  Collection<string, Answer>  $answers  the level's answers, keyed by question id
     * @return list<array{number: int, type: QuestionType, prompt: string, state: string, open: bool, url: string}>
     */
    private function review(Language $language, Level $level, Collection $answers): array
    {
        $review = [];

        foreach ($level->questions as $index => $question) {
            $answer = $answers->get($question->id);
            $review[] = [
                'number' => $index + 1,
                'type' => $question->type,
                'prompt' => $question->prompt,
                'state' => match ($answer?->correct) {
                    true => 'correct',
                    false => 'wrong',
                    null => 'unanswered',
                },
                'open' => $answer === null || $answer->retrying,
                'url' => route('practice.show', [$language->key, $level->order, $index + 1]),
            ];
        }

        return $review;
    }

    /**
     * Where "next" leads from a question, or null for the results: to the next open
     * question, passing over the ones a retry kept. Once none is open, the last answer
     * given leads to the results, and any other question to the one after it, to review
     * them in order.
     *
     * @param  list<array{number: int, type: QuestionType, prompt: string, state: string, open: bool, url: string}>  $questions  from review()
     * @return ?array{number: int, type: QuestionType, prompt: string, state: string, open: bool, url: string}
     */
    private function nextQuestion(array $questions, int $number, bool $isNewest): ?array
    {
        $after = array_slice($questions, $number);

        if (! in_array(true, array_column($questions, 'open'), true)) {
            return $isNewest ? null : ($after[0] ?? null);
        }

        foreach ($after as $question) {
            if ($question['open']) {
                return $question;
            }
        }

        return null;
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
     * Opens the wrong questions of a finished run again. They stay marked wrong until
     * they get a new answer, so leaving halfway loses nothing, and the level's practice
     * stays completed if it already was.
     */
    public function retry(Request $request, Language $language, Level $level): RedirectResponse
    {
        $user = $request->user();
        $this->ensureUnlocked(LearnerProgress::of($user, $language)->isPracticeOpen($level), $language);

        $questionIds = $user->questionsToRetry($level);

        // An old results page can still have the button, e.g. in another tab.
        if ($questionIds === []) {
            return redirect()->route('practice.results', [$language->key, $level->order]);
        }

        $user->answers()->whereIn('question_id', $questionIds)->update(['retrying' => true]);

        $first = array_search($questionIds[0], $level->questionIds(), true) + 1;

        return redirect()->route('practice.show', [$language->key, $level->order, $first]);
    }
}
