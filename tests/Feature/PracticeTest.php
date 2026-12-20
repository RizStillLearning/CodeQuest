<?php

namespace Tests\Feature;

use App\Content\ContentRepository;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

/**
 * Uses the real Python questions in content/python/. Level 1's lessons are read
 * first, since its practice is locked until then.
 */
class PracticeTest extends TestCase
{
    use RefreshDatabase;

    private const MULTIPLE_CHOICE_ANSWER = 'Dari atas ke bawah, satu baris setiap kali';

    protected function setUp(): void
    {
        parent::setUp();

        $this->withoutVite();
        $this->actingAs(User::factory()->create());
        $this->readLessons('python', 1);
    }

    public function test_guests_are_sent_to_login(): void
    {
        auth()->forgetUser();

        $this->get('/belajar/python/1/latihan/1')->assertRedirect(route('login'));
    }

    public function test_question_page_shows_the_question_and_a_form(): void
    {
        $this->get('/belajar/python/1/latihan/1')
            ->assertOk()
            ->assertSee('Soal 1 dari 22')
            ->assertSee('Dalam urutan apa Python menjalankan baris-baris program?')
            ->assertSee('type="radio"', false)
            ->assertSee('Cek jawaban');
    }

    public function test_correct_answer_shows_feedback_with_the_explanation(): void
    {
        $this->post('/belajar/python/1/latihan/1', ['answer' => self::MULTIPLE_CHOICE_ANSWER])
            ->assertRedirect(url('/belajar/python/1/latihan/1'));

        $this->get('/belajar/python/1/latihan/1')
            ->assertSee('Tepat sekali!')
            ->assertSee('Python mulai dari baris pertama')
            ->assertSee('Soal berikutnya')
            ->assertDontSee('Cek jawaban');
    }

    public function test_wrong_text_answer_shows_the_correct_answer(): void
    {
        $this->post('/belajar/python/1/latihan/7', ['answer' => '50']);

        $this->get('/belajar/python/1/latihan/7')
            ->assertSee('Belum tepat.')
            ->assertSee('Jawaban yang benar')
            ->assertSee('65');
    }

    public function test_multiline_output_is_accepted_with_windows_line_endings(): void
    {
        $this->post('/belajar/python/1/latihan/3', ['answer' => "Halo\r\nCodeQuest"]);

        $this->get('/belajar/python/1/latihan/3')->assertSee('Tepat sekali!');
    }

    public function test_answer_is_saved_as_soon_as_it_is_given(): void
    {
        $this->post('/belajar/python/1/latihan/7', ['answer' => '65']);

        $this->assertDatabaseHas('answers', [
            'user_id' => auth()->id(),
            'question_id' => 'python-l1-q04',
            'answer' => '65',
            'correct' => true,
        ]);
    }

    public function test_empty_answer_is_rejected_with_an_indonesian_message(): void
    {
        $this->from('/belajar/python/1/latihan/7')->post('/belajar/python/1/latihan/7', ['answer' => '   '])
            ->assertRedirect('/belajar/python/1/latihan/7')
            ->assertSessionHasErrors(['answer' => 'Jawaban wajib diisi.']);

        $this->assertDatabaseMissing('answers', ['question_id' => 'python-l1-q04']);
    }

    public function test_option_answer_must_be_one_of_the_options(): void
    {
        $this->post('/belajar/python/1/latihan/1', ['answer' => 'Jawaban karangan'])
            ->assertSessionHasErrors(['answer' => 'Jawaban yang dipilih tidak valid.']);
    }

    public function test_first_answer_counts(): void
    {
        $this->post('/belajar/python/1/latihan/7', ['answer' => '50']);
        $this->post('/belajar/python/1/latihan/7', ['answer' => '65']);

        $this->assertDatabaseCount('answers', 1);
        $this->assertDatabaseHas('answers', ['question_id' => 'python-l1-q04', 'answer' => '50', 'correct' => false]);
    }

    public function test_question_numbers_show_which_questions_are_answered(): void
    {
        $this->post('/belajar/python/1/latihan/1', ['answer' => self::MULTIPLE_CHOICE_ANSWER]);
        $this->post('/belajar/python/1/latihan/7', ['answer' => '50']);

        $response = $this->get('/belajar/python/1/latihan/2')
            ->assertSee('Nomor soal')
            ->assertSee('2 dari 22 soal dijawab')
            ->assertSeeInOrder([
                url('/belajar/python/1/latihan/1'), 'is-correct', '(benar)',
                url('/belajar/python/1/latihan/2'), 'is-unanswered', 'aria-current="page"', '(belum dijawab)',
                url('/belajar/python/1/latihan/7'), 'is-wrong', '(salah)',
                url('/belajar/python/1/latihan/22'), 'is-unanswered',
            ], false);

        // Only the question on screen is marked as the current one.
        $this->assertSame(1, substr_count($response->getContent(), 'aria-current="page"'));
    }

    public function test_question_numbers_start_with_nothing_answered(): void
    {
        $response = $this->get('/belajar/python/1/latihan/1')->assertSee('0 dari 22 soal dijawab');

        $this->assertSame(22, substr_count($response->getContent(), 'class="cq-question-number is-unanswered"'));
    }

    public function test_last_question_leads_to_the_results(): void
    {
        $this->post('/belajar/python/1/latihan/22', ['answer' => "1\n3"]);

        $this->get('/belajar/python/1/latihan/22')
            ->assertSee('Lihat hasil')
            ->assertSee(url('/belajar/python/1/latihan/hasil'));
    }

    public function test_results_count_correct_wrong_and_unanswered_questions(): void
    {
        $this->post('/belajar/python/1/latihan/1', ['answer' => self::MULTIPLE_CHOICE_ANSWER]);
        $this->post('/belajar/python/1/latihan/7', ['answer' => '50']);

        $this->get('/belajar/python/1/latihan/hasil')
            ->assertOk()
            ->assertSee('1 dari 22 soal benar')
            ->assertSee('Masih ada 20 soal yang belum kamu jawab.')
            ->assertSeeInOrder(['Soal 1', 'Benar', 'Soal 2', 'Belum dijawab', 'Soal 7', 'Salah'])
            ->assertSeeInOrder(['href="'.url('/belajar/python/1/latihan/2').'" class="btn btn-primary"', 'Lanjutkan latihan'], false)
            ->assertDontSee('Ulangi yang salah');
    }

    public function test_passed_results_lead_to_the_next_level_or_back_to_the_path_after_the_last_one(): void
    {
        $this->answerQuestions('python', 1);

        $this->get('/belajar/python/1/latihan/hasil')
            ->assertSee('Sempurna! Semua jawabanmu benar.')
            ->assertDontSee(route('practice.retry', ['python', 1]))
            ->assertSee('Lanjut ke Level 2')
            ->assertSee('href="'.url('/belajar/python/2').'"', false)
            ->assertSee('href="'.url('/belajar/python').'"', false);

        $levels = app(ContentRepository::class)->languages()['python']->levels;

        foreach (array_slice($levels, 1) as $level) {
            $this->readLessons('python', $level->order);
            $this->answerQuestions('python', $level->order);
        }

        // The last level has no next one.
        $this->get('/belajar/python/'.end($levels)->order.'/latihan/hasil')
            ->assertDontSee('Lanjut ke Level')
            ->assertSee('Kembali ke jalur belajar');
    }

    public function test_question_shows_what_the_user_types_when_the_code_reads_input(): void
    {
        $this->answerQuestions('python', 1);
        $this->readLessons('python', 2);
        $this->answerQuestions('python', 2);
        $this->readLessons('python', 3);

        $this->get('/belajar/python/3/latihan/3')
            ->assertOk()
            ->assertSeeInOrder(['number = int(input())', 'Input pengguna', '<kbd class="cq-code-input-value">7</kbd>'], false);
    }

    public function test_results_at_the_minimum_score_pass(): void
    {
        $this->answerQuestions('python', 1, correct: 16);

        $this->get('/belajar/python/1/latihan/hasil')
            ->assertSee('16 dari 22 soal benar')
            ->assertSee('Latihan selesai!')
            ->assertSee('Ulangi yang salah (6)')
            ->assertSee('Lanjut ke Level 2');
    }

    public function test_results_below_the_minimum_score_ask_for_a_retry(): void
    {
        $this->answerQuestions('python', 1, correct: 15);

        $this->get('/belajar/python/1/latihan/hasil')
            ->assertSee('15 dari 22 soal benar')
            ->assertSee('Kamu butuh minimal 16 jawaban benar (70%) untuk menyelesaikan latihan ini.')
            ->assertSeeInOrder(['class="btn btn-primary"', 'Ulangi yang salah (7)'], false)
            ->assertDontSee('Lanjut ke Level');
    }

    public function test_results_without_answers_invite_to_start(): void
    {
        $this->get('/belajar/python/1/latihan/hasil')
            ->assertOk()
            ->assertSee('Belum ada soal yang dijawab')
            ->assertSee(url('/belajar/python/1/latihan/1'));
    }

    public function test_retry_reopens_only_the_wrong_questions(): void
    {
        $this->answerQuestions('python', 1, correct: 16);

        $this->post('/belajar/python/1/latihan/ulangi')->assertRedirect(url('/belajar/python/1/latihan/17'));

        $this->get('/belajar/python/1/latihan/16')->assertSee('Tepat sekali!');
        $this->get('/belajar/python/1/latihan/17')
            ->assertSee('action="'.route('practice.answer', ['python', 1, 17]).'"', false)
            ->assertDontSee('Belum tepat.');
    }

    public function test_leaving_a_retry_keeps_the_questions_still_to_redo_marked_wrong(): void
    {
        $this->answerQuestions('python', 1, correct: 14);

        $this->post('/belajar/python/1/latihan/ulangi');
        $this->post('/belajar/python/1/latihan/15', ['answer' => $this->rightAnswer(15)]);

        $response = $this->get('/belajar/python/1/latihan/1')->assertSee('22 dari 22 soal dijawab');
        $this->assertSame(7, substr_count($response->getContent(), 'class="cq-question-number is-wrong"'));

        $this->get('/belajar/python/1/latihan/hasil')
            ->assertSee('15 dari 22 soal benar')
            ->assertSee('Masih ada 7 soal salah yang belum kamu kerjakan ulang.')
            ->assertSeeInOrder(['Soal 15', 'Benar', 'Soal 16', 'Salah'])
            ->assertSeeInOrder(['href="'.url('/belajar/python/1/latihan/16').'" class="btn btn-primary"', 'Lanjutkan latihan'], false)
            ->assertDontSee('Ulangi yang salah');
    }

    public function test_a_redone_question_replaces_its_wrong_answer_once(): void
    {
        $this->post('/belajar/python/1/latihan/7', ['answer' => '50']);
        $this->answerQuestions('python', 1);
        $this->post('/belajar/python/1/latihan/ulangi')->assertRedirect(url('/belajar/python/1/latihan/7'));

        $this->post('/belajar/python/1/latihan/7', ['answer' => '60']);
        $this->post('/belajar/python/1/latihan/7', ['answer' => '65']);

        $this->assertDatabaseCount('answers', 22);
        $this->assertDatabaseHas('answers', ['question_id' => 'python-l1-q04', 'answer' => '60', 'correct' => false]);
        $this->get('/belajar/python/1/latihan/7')->assertSee('Belum tepat.');
        $this->get('/belajar/python/1/latihan/hasil')->assertSee('Ulangi yang salah (1)');
    }

    public function test_retry_needs_every_question_answered(): void
    {
        $this->post('/belajar/python/1/latihan/7', ['answer' => '50']);

        $this->post('/belajar/python/1/latihan/ulangi')->assertRedirect(url('/belajar/python/1/latihan/hasil'));

        $this->assertDatabaseHas('answers', ['question_id' => 'python-l1-q04', 'correct' => false]);
    }

    public function test_practice_with_every_answer_right_has_nothing_to_retry(): void
    {
        $this->answerQuestions('python', 1);

        $this->post('/belajar/python/1/latihan/ulangi')->assertRedirect(url('/belajar/python/1/latihan/hasil'));

        $this->assertDatabaseCount('answers', 22);
    }

    public function test_next_passes_over_the_correct_answers_while_retrying(): void
    {
        // Wrong answers at 3 and 7; the rest stay right.
        $this->post('/belajar/python/1/latihan/3', ['answer' => 'jawaban salah']);
        $this->post('/belajar/python/1/latihan/7', ['answer' => '50']);
        $this->answerQuestions('python', 1);

        $this->post('/belajar/python/1/latihan/ulangi')->assertRedirect(url('/belajar/python/1/latihan/3'));

        $this->post('/belajar/python/1/latihan/3', ['answer' => $this->rightAnswer(3)]);
        $this->get('/belajar/python/1/latihan/3')->assertViewHas('nextUrl', url('/belajar/python/1/latihan/7'));

        // The last one to retry finishes the practice, though it isn't the last question.
        $this->post('/belajar/python/1/latihan/7', ['answer' => $this->rightAnswer(7)]);
        $this->get('/belajar/python/1/latihan/7')
            ->assertViewHas('nextUrl', url('/belajar/python/1/latihan/hasil'))
            ->assertSee('Lihat hasil');

        // Reviewing the others still goes one by one.
        $this->get('/belajar/python/1/latihan/3')->assertViewHas('nextUrl', url('/belajar/python/1/latihan/4'));
    }

    public function test_question_number_outside_the_level_is_not_found(): void
    {
        $this->get('/belajar/python/1/latihan/0')->assertNotFound();
        $this->get('/belajar/python/1/latihan/23')->assertNotFound();
        $this->post('/belajar/python/1/latihan/23', ['answer' => 'x'])->assertNotFound();
    }

    public function test_every_language_has_playable_practice(): void
    {
        foreach (['python', 'java', 'c'] as $language) {
            $this->readLessons($language, 1);
            $this->get("/belajar/{$language}/1/latihan/1")->assertOk()->assertSee('Soal 1 dari 22');
        }
    }

    private function rightAnswer(int $number): string
    {
        $question = app(ContentRepository::class)->languages()['python']->level(1)->questions[$number - 1];

        return $question->solution ?? $question->answer;
    }
}
