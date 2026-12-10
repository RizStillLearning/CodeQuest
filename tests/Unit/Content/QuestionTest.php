<?php

namespace Tests\Unit\Content;

use App\Content\Check;
use App\Content\Question;
use App\Content\QuestionType;
use App\Piston\Run;
use PHPUnit\Framework\TestCase;

class QuestionTest extends TestCase
{
    public function test_exact_answer_is_correct(): void
    {
        $this->assertTrue($this->question('53')->isCorrect('53'));
        $this->assertFalse($this->question('53')->isCorrect('8'));
    }

    public function test_spaces_and_newlines_around_the_answer_are_ignored(): void
    {
        $this->assertTrue($this->question('53')->isCorrect("  53\n"));
    }

    public function test_multiline_output_matches_with_any_line_endings(): void
    {
        $question = $this->question("Halo\nCodeQuest");

        $this->assertTrue($question->isCorrect("Halo\r\nCodeQuest"));
        $this->assertFalse($question->isCorrect('Halo CodeQuest'));
    }

    public function test_spaces_at_the_end_of_a_line_are_ignored(): void
    {
        $question = $this->question("Nama: Siti\nLevel: 1");

        $this->assertTrue($question->isCorrect("Nama: Siti   \nLevel: 1\t"));
        $this->assertFalse($question->isCorrect("Nama:  Siti\nLevel: 1"));
    }

    public function test_output_is_case_sensitive(): void
    {
        $this->assertFalse($this->question('print')->isCorrect('Print'));
    }

    public function test_also_accept_answers_are_correct(): void
    {
        $question = new Question('q', 'python', QuestionType::FillIn, 'Lengkapi.', 'print', 'Karena.', 10, alsoAccept: ['print ']);

        $this->assertTrue($question->isCorrect('print '));
    }

    public function test_check_output_is_compared_like_an_answer(): void
    {
        $question = new Question('q', 'python', QuestionType::WriteCode, 'Tambahkan 25.', '125', 'Karena.', 15,
            solution: "coins = 100\nprint(coins + 25)", check: new Check(['coins = 100' => 'coins = 37'], '62'));

        $this->assertTrue($question->passesCheck(new Run("62  \r\n")));
        $this->assertFalse($question->passesCheck(new Run('125')));
    }

    public function test_a_run_that_hit_an_error_never_passes(): void
    {
        $question = new Question('q', 'python', QuestionType::WriteCode, 'Tambahkan 25.', '125', 'Karena.', 15,
            check: new Check([], '62', '37'));

        $this->assertTrue($question->passes(new Run("125\n")));
        $this->assertFalse($question->passes(new Run("125\n", 'TypeError')));
        $this->assertFalse($question->passesCheck(new Run("62\n", 'TypeError')));
    }

    public function test_a_run_with_the_sample_input_can_be_compared_with_the_answer(): void
    {
        $question = new Question('q', 'python', QuestionType::WriteCode, 'Jumlahkan.', '30', 'Karena.', 15, input: "10\n20");

        $this->assertTrue($question->isSampleInput("10\r\n20\n"));
        $this->assertFalse($question->isSampleInput("10\n21"));
        $this->assertFalse($question->isSampleInput(null));
    }

    public function test_every_run_of_a_question_without_input_can_be_compared(): void
    {
        $question = new Question('q', 'python', QuestionType::WriteCode, 'Tampilkan.', 'Halo', 'Karena.', 15);

        $this->assertTrue($question->isSampleInput(null));
        $this->assertTrue($question->isSampleInput('7'));
    }

    private function question(string $answer): Question
    {
        return new Question('q', 'python', QuestionType::PredictOutput, 'Apa outputnya?', $answer, 'Karena.', 10);
    }
}
