<?php

namespace Tests\Feature\Content;

use App\Content\ContentRepository;
use App\Content\Question;
use Tests\TestCase;

/**
 * Checks the real files in content/, so a content edit that breaks a rule in
 * content/README.md fails the test suite instead of the website.
 */
class ContentFilesTest extends TestCase
{
    public function test_every_configured_language_has_content_that_loads(): void
    {
        $languages = app(ContentRepository::class)->languages();

        $this->assertSame(array_keys(config('codequest.languages')), array_keys($languages));

        foreach ($languages as $language) {
            foreach ($language->levels as $level) {
                $this->assertNotEmpty($level->lessons, "{$level->id} has no lessons");
                $this->assertNotEmpty($level->questions, "{$level->id} has no questions");
            }
        }
    }

    public function test_ids_are_unique_across_all_content(): void
    {
        $ids = [];

        foreach ($this->allQuestions() as $question) {
            $ids[] = $question->id;
        }

        foreach (app(ContentRepository::class)->languages() as $language) {
            foreach ($language->levels as $level) {
                $ids[] = $level->id;

                foreach ($level->lessons as $lesson) {
                    $ids[] = $lesson->id;
                }
            }
        }

        $duplicates = array_keys(array_filter(array_count_values($ids), fn (int $count) => $count > 1));

        $this->assertSame([], $duplicates, 'Duplicate content ids: '.implode(', ', $duplicates));
    }

    public function test_option_questions_have_their_answer_among_the_options(): void
    {
        foreach ($this->allQuestions() as $question) {
            if ($question->type->hasOptions()) {
                $this->assertContains($question->answer, $question->options, "{$question->id}: answer is not one of the options");
            }
        }
    }

    public function test_fill_in_questions_have_a_blank_to_fill(): void
    {
        foreach ($this->allQuestions() as $question) {
            if ($question->type->value === 'fill_in') {
                $this->assertStringContainsString('____', (string) $question->code, "{$question->id}: code has no ____ blank");
            }
        }
    }

    public function test_questions_say_what_the_user_types_when_the_code_reads_input(): void
    {
        foreach ($this->allQuestions() as $question) {
            // A write_code program is graded with its input, so its solution is what must read it.
            $program = $question->type->expectsProgram() ? $question->solution : (string) $question->code;
            $readsInput = (bool) preg_match('/\binput\(|\bscanf\(|\.next(Int|Line|Double)?\(/', $program);

            if ($question->input !== null) {
                $this->assertContains($question->type->value, ['predict_output', 'case_study', 'write_code'], "{$question->id}: multiple_choice and fill_in questions have no input");
                $this->assertTrue($readsInput, "{$question->id}: has an input but its code doesn't read one");
            } elseif ($question->type->expectsProgram()) {
                $this->assertFalse($readsInput, "{$question->id}: solution reads input but the question has no input to grade it with");
            } elseif ($question->type->value === 'predict_output') {
                // The output can't be predicted without knowing what was typed; a case study's
                // scenario may describe the input in words instead.
                $this->assertFalse($readsInput, "{$question->id}: code reads input but the question has no input");
            }
        }
    }

    public function test_write_code_questions_start_from_a_whole_program_and_leave_something_to_write(): void
    {
        foreach ($this->allQuestions() as $question) {
            if (! $question->type->expectsProgram()) {
                continue;
            }

            // Piston runs exactly what is in the editor, so Java and C need their main() around it.
            $whole = match ($question->language) {
                'java' => 'public static void main(String[] args)',
                'c' => 'int main(void)',
                default => '',
            };

            $this->assertStringContainsString($whole, (string) $question->code, "{$question->id}: starter code is not a whole program");
            $this->assertStringContainsString($whole, $question->solution, "{$question->id}: solution is not a whole program");
            $this->assertNotSame(trim((string) $question->code), trim($question->solution), "{$question->id}: solution is the same as the starter code");
        }
    }

    public function test_write_code_questions_that_give_code_check_it_with_other_values(): void
    {
        foreach ($this->allQuestions() as $question) {
            if (! $question->type->expectsProgram()) {
                continue;
            }

            // An assignment or print in the starter code is given code the answer could skip
            // or replace with the expected output; a starter that is only a comment gives none.
            $givesCode = (bool) preg_match('/ = |print/', (string) $question->code);
            $this->assertSame($givesCode || $question->input !== null, $question->check !== null, "{$question->id}: needs a check exactly when it reads input or its code gives values or code to change");

            if ($question->check === null) {
                continue;
            }

            if ($question->input !== null) {
                $this->assertNotSame(trim($question->input), trim($question->check->input), "{$question->id}: check input is the same as input, so it can't catch a printed answer");
            }

            foreach (array_keys($question->check->replace) as $given) {
                $this->assertSame(1, substr_count($question->code, $given), "{$question->id}: check replaces \"{$given}\", which must appear exactly once in code");
                $this->assertStringContainsString($given, $question->solution, "{$question->id}: solution changed \"{$given}\" from the starter code");
            }

            $this->assertFalse($question->isCorrect($question->check->answer), "{$question->id}: check answer is the same as answer, so it can't catch a printed answer");
        }
    }

    public function test_homepage_demo_question_exists(): void
    {
        $id = config('codequest.home.demo_question');

        $this->assertNotNull(app(ContentRepository::class)->findQuestion($id), "Demo question {$id} is not in content/");
    }

    /**
     * @return list<Question>
     */
    private function allQuestions(): array
    {
        $questions = [];

        foreach (app(ContentRepository::class)->languages() as $language) {
            foreach ($language->levels as $level) {
                array_push($questions, ...$level->questions);
            }
        }

        return $questions;
    }
}
