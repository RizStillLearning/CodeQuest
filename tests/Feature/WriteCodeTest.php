<?php

namespace Tests\Feature;

use App\Models\User;
use App\Models\XpAward;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\Client\ConnectionException;
use Illuminate\Http\Client\Request;
use Illuminate\Support\Facades\Http;
use Tests\TestCase;

/**
 * "Tulis Kode" questions: learners write a program, run it on Piston (faked here)
 * as often as they need, and the answer is correct when the program prints the
 * expected output in every test case. Uses the real python-l1-q11 (question 2: print Halo, CodeQuest!);
 * python-l1-q15 (question 10: read coins, add 25), graded with input 100 and checked
 * with input 37, which expects 62; and python-l1-q17 (question 14: print the types of
 * score = 85 and height = 1.68), whose check replaces them with 8.5 and 168.
 */
class WriteCodeTest extends TestCase
{
    use RefreshDatabase;

    private const URL = '/belajar/python/1/latihan/2';

    private const SOLUTION = 'print("Halo, CodeQuest!")';

    private const INPUT_URL = '/belajar/python/1/latihan/10';

    private const VALUES_URL = '/belajar/python/1/latihan/14';

    private const TYPES = "<class 'int'>\n<class 'float'>\n<class 'str'>\n";

    private User $user;

    protected function setUp(): void
    {
        parent::setUp();

        $this->withoutVite();
        $this->user = User::factory()->create();
        $this->actingAs($this->user);
        $this->readLessons('python', 1);
    }

    public function test_question_shows_the_expected_output_and_an_editor_with_the_starter_code(): void
    {
        $this->get(self::URL)
            ->assertOk()
            ->assertSee('Tulis Kode')
            ->assertSeeInOrder(['Output yang diharapkan', 'Halo, CodeQuest!', 'main.py', "# Tulis kodemu di bawah ini\n</textarea>"], false)
            // The language the editor colors and suggests words for, and the kinds it labels them with.
            ->assertSee('data-code-editor="python"', false)
            // Tab works the same in the plain textarea while the editor loads, or if it can't.
            ->assertSee('data-tab-indent', false)
            ->assertSee('&quot;function&quot;:&quot;fungsi&quot;', false)
            ->assertSee('formaction="'.url(self::URL.'/jalankan').'"', false)
            ->assertSee('Jalankan')
            ->assertSee('Kirim jawaban');
    }

    public function test_running_shows_the_output_and_keeps_the_code_without_grading_it(): void
    {
        Http::fake(['*' => Http::response(['run' => $this->pistonStage("Halo, codequest!\n")])]);

        $this->post(self::URL.'/jalankan', ['answer' => 'print("Halo, codequest!")'])
            ->assertRedirect(url(self::URL).'#cq-run');

        $this->get(self::URL)
            ->assertSeeInOrder(['print(&quot;Halo, codequest!&quot;)</textarea>', 'Output kodemu', 'Halo, codequest!'], false)
            ->assertSee('Kirim jawaban');
        $this->assertDatabaseCount('answers', 0);
        $this->assertSame(0, $this->user->xpAwards()->where('type', XpAward::QUESTION)->count());
    }

    public function test_running_says_when_the_output_matches_the_expected_output(): void
    {
        Http::fake(['*' => Http::response(['run' => $this->pistonStage("Halo, CodeQuest!\n")])]);

        $this->post(self::URL.'/jalankan', ['answer' => self::SOLUTION]);

        $this->get(self::URL)
            ->assertSeeInOrder(['Semua test case benar.', 'Test case 1', 'Benar', 'Output kodemu', 'cq-answer is-correct', 'Halo, CodeQuest!'], false)
            ->assertDontSee('Belum benar')
            ->assertDontSee('Test case 2');
        $this->assertDatabaseCount('answers', 0);
    }

    public function test_running_says_when_the_output_does_not_match_yet(): void
    {
        Http::fake(['*' => Http::response(['run' => $this->pistonStage("Halo, codequest!\n")])]);

        $this->post(self::URL.'/jalankan', ['answer' => 'print("Halo, codequest!")']);

        $this->get(self::URL)
            ->assertSeeInOrder(['0 dari 1 test case benar.', 'Test case 1', 'Belum benar', 'Output kodemu', 'cq-answer is-wrong', 'Halo, codequest!', 'Output yang diharapkan', 'Halo, CodeQuest!'], false)
            ->assertDontSee('Semua test case benar');
    }

    public function test_running_with_the_sample_input_shows_the_output_of_every_test_case(): void
    {
        $this->fakeOutputs(['100' => "125\n", '37' => "62\n"]);

        $this->post(self::INPUT_URL.'/jalankan', ['answer' => "coins = int(input())\nprint(coins + 25)", 'input' => '100']);

        $this->get(self::INPUT_URL)
            ->assertSee('Semua test case benar.')
            ->assertSeeInOrder([
                'Test case 1: contoh input', 'Benar', '100', 'Output kodemu', '125', 'Output yang diharapkan', '125',
                'Test case 2: input lain', 'Benar', '37', 'Output kodemu', '62', 'Output yang diharapkan', '62',
            ])
            ->assertDontSee('Belum benar');
        $this->assertDatabaseCount('answers', 0);
        $this->assertSame(0, $this->user->xpAwards()->where('type', XpAward::QUESTION)->count());
    }

    public function test_running_says_which_test_case_is_not_right_yet(): void
    {
        Http::fake(['*' => Http::response(['run' => $this->pistonStage("125\n")])]);

        $this->post(self::INPUT_URL.'/jalankan', ['answer' => "coins = int(input())\nprint(125)", 'input' => '100']);

        $this->get(self::INPUT_URL)->assertSeeInOrder([
            '1 dari 2 test case benar.',
            'Test case 1: contoh input', 'Benar',
            'Test case 2: input lain', 'Belum benar', '37', 'Output kodemu', '125', 'Output yang diharapkan', '62',
        ]);
    }

    public function test_running_with_a_changed_given_value_says_why_the_second_test_case_is_not_run(): void
    {
        Http::fake(['*' => Http::response(['run' => $this->pistonStage(self::TYPES)])]);

        $this->post(self::VALUES_URL.'/jalankan', ['answer' => "score = 90\nheight = 1.68\nprint(type(score))"])
            ->assertSessionHasNoErrors();

        Http::assertSentCount(1);
        $this->get(self::VALUES_URL)->assertSeeInOrder([
            '1 dari 2 test case benar.',
            'Test case 2: nilai lain', 'Belum diperiksa', 'Tidak dijalankan karena kode yang sudah diberikan berubah: score = 85.',
        ]);
    }

    public function test_reset_button_keeps_the_starter_code_while_the_editor_shows_the_learners(): void
    {
        Http::fake(['*' => Http::response(['run' => $this->pistonStage("125\n")])]);

        $this->post(self::INPUT_URL.'/jalankan', ['answer' => "coins = 125\nprint(coins)"]);

        $this->get(self::INPUT_URL)
            ->assertSee('data-code-reset="answer" data-code="coins = int(input())'."\n".'"', false)
            ->assertSee('Reset kode')
            ->assertSee("coins = 125\nprint(coins)</textarea>", false);
    }

    public function test_question_that_reads_input_shows_the_sample_input_and_a_console_with_it(): void
    {
        $this->get(self::INPUT_URL)
            ->assertSeeInOrder(['Contoh input', '100', 'Output yang diharapkan', '125', 'main.py', 'coins = int(input())', 'name="input"', '>100</textarea>', 'Jalankan'], false)
            ->assertSee('Programmu diperiksa dengan 2 test case: dengan contoh input, lalu dengan input lain.');

        $this->get(self::URL)
            ->assertDontSee('Contoh input')
            ->assertDontSee('name="input"', false);
    }

    public function test_running_reads_the_input_typed_in_the_console_and_keeps_it(): void
    {
        Http::fake(['*' => Http::response(['run' => $this->pistonStage("32\n")])]);

        $this->post(self::INPUT_URL.'/jalankan', ['answer' => "coins = int(input())\nprint(coins + 25)", 'input' => '7'])
            ->assertRedirect(url(self::INPUT_URL).'#cq-run');

        Http::assertSent(fn (Request $request) => $request['stdin'] === '7');
        $this->get(self::INPUT_URL)
            ->assertSee('>7</textarea>', false)
            ->assertSeeInOrder(['Output kodemu', '32', 'Input di konsol berbeda dari contoh input, jadi output kodemu tidak diperiksa.'])
            ->assertDontSee('Test case 1')
            ->assertDontSee('test case benar');
        Http::assertSentCount(1);
        $this->assertDatabaseCount('answers', 0);
    }

    public function test_console_input_that_is_too_long_is_rejected(): void
    {
        Http::fake();

        $this->post(self::INPUT_URL.'/jalankan', ['answer' => 'print(input())', 'input' => str_repeat('1', 2001)])
            ->assertSessionHasErrors(['input' => 'Input tidak boleh lebih dari 2000 karakter.']);

        Http::assertNothingSent();
    }

    public function test_program_that_reads_the_input_passes_with_the_sample_and_the_other_input(): void
    {
        $this->fakeOutputs(['100' => "125\n", '37' => "62\n"]);

        // The console holds other input; only the question's input is graded.
        $this->post(self::INPUT_URL, ['answer' => "coins = int(input())\ncoins += 25\nprint(coins)", 'input' => '5'])
            ->assertRedirect(url(self::INPUT_URL));

        Http::assertSentCount(2);
        Http::assertSent(fn (Request $request) => $request['stdin'] === '100' && $request['files'][0]['content'] === "coins = int(input())\ncoins += 25\nprint(coins)");
        Http::assertSent(fn (Request $request) => $request['stdin'] === '37' && $request['files'][0]['content'] === "coins = int(input())\ncoins += 25\nprint(coins)");
        $this->assertDatabaseHas('answers', ['question_id' => 'python-l1-q15', 'output' => "125\n", 'check_output' => "62\n", 'correct' => true]);
        $this->assertDatabaseHas('xp_awards', ['type' => XpAward::QUESTION, 'content_id' => 'python-l1-q15']);
        $this->get(self::INPUT_URL)
            ->assertSeeInOrder(['Test case 1: contoh input', 'Benar', '125', 'Test case 2: input lain', 'Benar', '37', '62', 'Tepat sekali!'])
            ->assertDontSee('Belum benar');
    }

    public function test_program_that_prints_the_answer_directly_fails_with_the_other_input_and_shows_why(): void
    {
        Http::fake(['*' => Http::response(['run' => $this->pistonStage("125\n")])]);

        $this->post(self::INPUT_URL, ['answer' => "coins = int(input())\nprint(125)"])->assertRedirect(url(self::INPUT_URL));

        Http::assertSentCount(2);
        Http::assertSent(fn (Request $request) => $request['stdin'] === '37');
        $this->assertDatabaseHas('answers', ['question_id' => 'python-l1-q15', 'output' => "125\n", 'check_output' => "125\n", 'correct' => false]);
        $this->assertSame(0, $this->user->xpAwards()->where('type', XpAward::QUESTION)->count());
        $this->get(self::INPUT_URL)
            ->assertSeeInOrder(['Test case 1: contoh input', 'Benar', '125', 'Test case 2: input lain', 'Belum benar', '37', 'Output kodemu', '125', 'Output yang diharapkan', '62', 'Belum tepat.'])
            ->assertSee('belum benar saat programmu membaca input lain di atas');
    }

    public function test_removing_the_line_that_reads_input_is_graded_and_fails_the_check(): void
    {
        Http::fake(['*' => Http::response(['run' => $this->pistonStage("125\n")])]);

        // Unlike given values, nothing has to stay: the other input already catches it.
        $this->post(self::INPUT_URL, ['answer' => "coins = 100\nprint(coins + 25)"])->assertSessionHasNoErrors();

        Http::assertSentCount(2);
        $this->assertDatabaseHas('answers', ['question_id' => 'python-l1-q15', 'correct' => false]);
    }

    public function test_running_shows_the_error_the_program_hit(): void
    {
        Http::fake(['*' => Http::response(['run' => $this->pistonStage('', 'RE', "NameError: name 'prin' is not defined")])]);

        $this->post(self::URL.'/jalankan', ['answer' => 'prin("Halo")']);

        $this->get(self::URL)
            ->assertSeeInOrder(['0 dari 1 test case benar.', 'Belum benar', 'Tidak ada output.', 'Pesan error', 'NameError: name &#039;prin&#039; is not defined'], false);
    }

    public function test_the_questions_own_solution_is_correct_and_earns_its_xp(): void
    {
        $this->fakePiston();

        $this->post(self::URL, ['answer' => self::SOLUTION])->assertRedirect(url(self::URL));

        $this->assertDatabaseHas('answers', ['question_id' => 'python-l1-q11', 'correct' => true]);
        $this->assertDatabaseHas('xp_awards', ['type' => XpAward::QUESTION, 'content_id' => 'python-l1-q11', 'xp' => 10]);
    }

    public function test_correct_program_is_saved_with_its_output_and_shows_an_example_answer(): void
    {
        Http::fake(['*' => Http::response(['run' => $this->pistonStage("Halo, CodeQuest!  \n")])]);

        $this->post(self::URL, ['answer' => self::SOLUTION])->assertRedirect(url(self::URL));

        $this->assertDatabaseHas('answers', [
            'question_id' => 'python-l1-q11',
            'answer' => self::SOLUTION,
            'output' => "Halo, CodeQuest!  \n",
            'error' => null,
            'correct' => true,
        ]);
        $this->get(self::URL)
            ->assertSee('Tepat sekali!')
            ->assertSee('+10 XP')
            ->assertSeeInOrder(['Kodemu', 'Output kodemu', 'Tepat sekali!', 'Contoh jawaban'])
            ->assertDontSee('Kirim jawaban');
    }

    public function test_wrong_output_is_wrong_and_shows_the_expected_output_next_to_it(): void
    {
        Http::fake(['*' => Http::response(['run' => $this->pistonStage("Halo CodeQuest\n")])]);

        $this->post(self::URL, ['answer' => 'print("Halo CodeQuest")']);

        $this->assertDatabaseHas('answers', ['question_id' => 'python-l1-q11', 'correct' => false]);
        $this->get(self::URL)
            ->assertSee('Belum tepat.')
            ->assertSeeInOrder(['Output kodemu', 'Halo CodeQuest', 'Output yang diharapkan', 'Halo, CodeQuest!'])
            ->assertDontSee('cq-xp-earned', false);
    }

    public function test_program_that_crashes_after_the_right_output_is_wrong(): void
    {
        Http::fake(['*' => Http::response(['run' => $this->pistonStage("Halo, CodeQuest!\n", 'RE', 'TypeError')])]);

        $this->post(self::URL, ['answer' => self::SOLUTION."\nprint(1 + '1')"]);

        $this->assertDatabaseHas('answers', ['question_id' => 'python-l1-q11', 'error' => 'TypeError', 'correct' => false]);
    }

    public function test_when_piston_is_down_nothing_is_graded_and_the_code_stays_in_the_editor(): void
    {
        Http::fake(fn () => throw new ConnectionException('Connection refused'));

        $this->post(self::URL, ['answer' => self::SOLUTION])
            ->assertRedirect(url(self::URL))
            ->assertSessionHasErrors(['answer' => 'Kodemu belum bisa dijalankan karena ada gangguan di server. Kodemu masih ada di editor, coba lagi sebentar lagi.']);

        $this->assertDatabaseCount('answers', 0);
        $this->get(self::URL)
            ->assertSee('print(&quot;Halo, CodeQuest!&quot;)</textarea>', false)
            ->assertSee('Kirim jawaban');

        $this->post(self::URL.'/jalankan', ['answer' => self::SOLUTION])
            ->assertSessionHasErrors(['answer' => 'Kodemu belum bisa dijalankan karena ada gangguan di server. Kodemu masih ada di editor, coba lagi sebentar lagi.']);
    }

    public function test_question_with_given_values_says_the_program_also_runs_with_other_values(): void
    {
        $hint = 'Programmu diperiksa dengan 2 test case: seperti yang kamu tulis, lalu dengan nilai yang berbeda dari soal.';

        $this->get(self::VALUES_URL)->assertSee($hint)->assertDontSee('name="input"', false);
        $this->get(self::INPUT_URL)->assertDontSee($hint);
        $this->get(self::URL)->assertDontSee($hint);
    }

    public function test_program_that_uses_the_given_values_passes_the_check_and_earns_xp(): void
    {
        $program = "score = 85\nheight = 1.68\nname = \"Siti\"\nprint(type(score))\nprint(type(height))\nprint(type(name))";
        Http::fake(fn (Request $request) => Http::response([
            'run' => $this->pistonStage(str_contains($request['files'][0]['content'], 'score = 8.5') ? "<class 'float'>\n<class 'int'>\n<class 'str'>\n" : self::TYPES),
        ]));

        $this->post(self::VALUES_URL, ['answer' => $program])->assertRedirect(url(self::VALUES_URL));

        Http::assertSent(fn (Request $request) => $request['files'][0]['content'] === str_replace(['score = 85', 'height = 1.68'], ['score = 8.5', 'height = 168'], $program));
        $this->assertDatabaseHas('answers', ['question_id' => 'python-l1-q17', 'output' => self::TYPES, 'correct' => true]);
        $this->assertDatabaseHas('xp_awards', ['type' => XpAward::QUESTION, 'content_id' => 'python-l1-q17']);
        $this->get(self::VALUES_URL)
            ->assertSeeInOrder(['Test case 1', 'Benar', 'Test case 2: nilai lain', 'Benar', 'score = 85 → score = 8.5', 'height = 1.68 → height = 168', 'Tepat sekali!'])
            ->assertDontSee('Belum benar');
    }

    public function test_program_that_prints_the_answer_directly_fails_the_check_and_shows_why(): void
    {
        $program = "score = 85\nheight = 1.68\nname = \"Siti\"\nprint(\"<class 'int'>\")\nprint(\"<class 'float'>\")\nprint(\"<class 'str'>\")";
        Http::fake(['*' => Http::response(['run' => $this->pistonStage(self::TYPES)])]);

        $this->post(self::VALUES_URL, ['answer' => $program])->assertRedirect(url(self::VALUES_URL));

        Http::assertSentCount(2);
        Http::assertSent(fn (Request $request) => str_starts_with($request['files'][0]['content'], "score = 8.5\nheight = 168\n"));
        $this->assertDatabaseHas('answers', ['question_id' => 'python-l1-q17', 'check_output' => self::TYPES, 'correct' => false]);
        $this->assertSame(0, $this->user->xpAwards()->where('type', XpAward::QUESTION)->count());
        $this->get(self::VALUES_URL)
            ->assertSeeInOrder(['Test case 1', 'Benar', 'Test case 2: nilai lain', 'Belum benar', 'Output yang diharapkan', 'float', 'Belum tepat.'])
            ->assertSee('belum benar saat programmu dijalankan lagi dengan <code>score = 8.5, height = 168</code>', false)
            ->assertDontSee('input lain');
    }

    public function test_wrong_output_still_runs_and_shows_the_other_test_case(): void
    {
        $this->fakeOutputs(['100' => "120\n", '37' => "57\n"]);

        $this->post(self::INPUT_URL, ['answer' => "coins = int(input())\nprint(coins + 20)"]);

        $this->assertDatabaseHas('answers', ['question_id' => 'python-l1-q15', 'output' => "120\n", 'check_output' => "57\n", 'correct' => false]);
        $this->get(self::INPUT_URL)
            ->assertSeeInOrder([
                'Test case 1: contoh input', 'Belum benar', '120', 'Output yang diharapkan', '125',
                'Test case 2: input lain', 'Belum benar', '57', 'Output yang diharapkan', '62',
                'Belum tepat.',
            ])
            ->assertDontSee('Outputmu sudah benar');
    }

    public function test_right_output_only_for_the_other_input_is_wrong(): void
    {
        $this->fakeOutputs(['100' => "120\n", '37' => "62\n"]);

        $this->post(self::INPUT_URL, ['answer' => "coins = int(input())\nprint(62 if coins == 37 else 120)"]);

        $this->assertDatabaseHas('answers', ['question_id' => 'python-l1-q15', 'correct' => false]);
        $this->assertSame(0, $this->user->xpAwards()->where('type', XpAward::QUESTION)->count());
    }

    public function test_program_that_hits_an_error_is_not_run_again_for_the_other_test_case(): void
    {
        Http::fake(['*' => Http::response(['run' => $this->pistonStage('', 'RE', 'NameError')])]);

        $this->post(self::INPUT_URL, ['answer' => 'print(coin + 25)']);

        Http::assertSentCount(1);
        $this->assertDatabaseHas('answers', ['question_id' => 'python-l1-q15', 'error' => 'NameError', 'check_output' => null, 'correct' => false]);
        $this->get(self::INPUT_URL)->assertSeeInOrder([
            'Test case 1: contoh input', 'Belum benar', 'NameError',
            'Test case 2: input lain', 'Belum diperiksa', 'Tidak dijalankan karena programmu error di test case 1.',
            'Belum tepat.',
        ]);
    }

    public function test_answer_saved_before_the_other_test_case_was_kept_still_opens(): void
    {
        $this->user->answers()->create(['question_id' => 'python-l1-q15', 'answer' => 'print(120)', 'output' => "120\n", 'correct' => false]);

        $this->get(self::INPUT_URL)
            ->assertOk()
            ->assertSeeInOrder(['Test case 2: input lain', 'Belum diperiksa', 'Tidak dijalankan untuk jawaban ini.']);
    }

    public function test_changing_a_given_value_is_not_graded_and_keeps_the_code_in_the_editor(): void
    {
        Http::fake();

        $this->post(self::VALUES_URL, ['answer' => "score = 90\nheight = 1.68\nprint(type(score))"])
            ->assertRedirect(url(self::VALUES_URL))
            ->assertSessionHasErrors(['answer' => 'Kode yang sudah diberikan jangan diubah atau dihapus: score = 85. Kembalikan seperti semula, lalu kirim lagi.']);

        Http::assertNothingSent();
        $this->assertDatabaseCount('answers', 0);
        $this->get(self::VALUES_URL)
            ->assertSee("score = 90\nheight = 1.68\nprint(type(score))</textarea>", false)
            ->assertSee('Kirim jawaban');
    }

    public function test_when_piston_goes_down_during_the_check_nothing_is_graded(): void
    {
        Http::fakeSequence()
            ->push(['run' => $this->pistonStage("125\n")])
            ->pushFailedConnection();

        $this->post(self::INPUT_URL, ['answer' => "coins = int(input())\nprint(coins + 25)"])
            ->assertSessionHasErrors(['answer' => 'Kodemu belum bisa dijalankan karena ada gangguan di server. Kodemu masih ada di editor, coba lagi sebentar lagi.']);

        $this->assertDatabaseCount('answers', 0);
    }

    public function test_running_too_often_asks_the_learner_to_wait(): void
    {
        Http::fake(['*' => Http::response(['run' => $this->pistonStage("Halo\n")])]);

        for ($i = 0; $i < 20; $i++) {
            $this->post(self::URL.'/jalankan', ['answer' => self::SOLUTION])->assertSessionHasNoErrors();
        }

        $this->post(self::URL.'/jalankan', ['answer' => self::SOLUTION])
            ->assertSessionHasErrors('answer');
        Http::assertSentCount(20);
    }

    public function test_empty_code_is_rejected(): void
    {
        $this->from(self::URL)->post(self::URL.'/jalankan', ['answer' => ''])
            ->assertSessionHasErrors(['answer' => 'Jawaban wajib diisi.']);
        $this->post(self::URL, ['answer' => ''])
            ->assertSessionHasErrors(['answer' => 'Jawaban wajib diisi.']);
    }

    public function test_only_write_code_questions_can_be_run(): void
    {
        $this->post('/belajar/python/1/latihan/1/jalankan', ['answer' => 'print(1)'])->assertNotFound();
    }

    public function test_running_a_locked_practice_sends_the_learner_back_to_the_path(): void
    {
        $this->post('/belajar/python/2/latihan/2/jalankan', ['answer' => 'print(1)'])
            ->assertRedirect(url('/belajar/python'));
    }

    /**
     * Piston prints these outputs, by the input the program reads.
     *
     * @param  array<int|string, string>  $outputs
     */
    private function fakeOutputs(array $outputs): void
    {
        Http::fake(fn (Request $request) => Http::response(['run' => $this->pistonStage($outputs[$request['stdin']])]));
    }
}
