<?php

namespace Tests\Feature;

use App\Content\ContentRepository;
use App\Content\Level;
use App\Content\Question;
use App\Models\User;
use App\Models\XpAward;
use Carbon\CarbonImmutable;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

/**
 * XP from the real content/: a lesson gives its XP the first time it's
 * completed, a practice question the first time it's answered correctly.
 */
class XpTest extends TestCase
{
    use RefreshDatabase;

    private User $user;

    protected function setUp(): void
    {
        parent::setUp();

        $this->withoutVite();
        $this->user = User::factory()->create();
        $this->actingAs($this->user);
    }

    public function test_completing_a_lesson_earns_its_xp_once(): void
    {
        $lesson = $this->python(1)->lessons[0];

        $this->get('/belajar/python/1/pelajaran/1')->assertSee("Pelajaran selesai! +{$lesson->xp} XP");
        $this->get('/belajar/python/1/pelajaran/1')->assertDontSee('Pelajaran selesai!');

        $this->assertSame($lesson->xp, $this->user->xp());
        $this->assertDatabaseHas('xp_awards', [
            'user_id' => $this->user->id,
            'type' => XpAward::LESSON,
            'content_id' => $lesson->id,
            'xp' => $lesson->xp,
        ]);
    }

    public function test_a_correct_answer_earns_the_questions_xp_and_a_wrong_one_earns_none(): void
    {
        $level = $this->python(1);
        $this->readLessons('python', 1);
        $lessonXp = $this->user->xp();

        // Question 7 expects "65" (see PracticeTest).
        $this->post('/belajar/python/1/latihan/7', ['answer' => '65']);
        $this->get('/belajar/python/1/latihan/7')->assertSee('+'.$level->questions[6]->xp.' XP');

        $this->post('/belajar/python/1/latihan/3', ['answer' => 'jawaban salah'])->assertSessionHasNoErrors();
        $this->get('/belajar/python/1/latihan/3')
            ->assertSee('Belum tepat.')
            ->assertDontSee('cq-xp-earned', false);

        $this->assertSame($lessonXp + $level->questions[6]->xp, $this->user->xp());
    }

    public function test_retrying_wrong_answers_earns_only_the_xp_still_missing(): void
    {
        $level = $this->python(1);
        $this->readLessons('python', 1);
        $this->answerQuestions('python', 1, correct: 16);

        $missing = array_sum(array_map(fn (Question $question) => $question->xp, array_slice($level->questions, 16)));
        $this->assertSame($level->totalXp() - $missing, $this->user->xp());

        $this->post('/belajar/python/1/latihan/ulangi');
        $this->answerQuestions('python', 1);

        $this->assertSame($level->totalXp(), $this->user->xp());
        $this->get('/belajar/python/1/latihan/22')->assertSee('cq-xp-earned', false);
        $this->get('/belajar/python/1/latihan/1')
            ->assertDontSee('cq-xp-earned', false)
            ->assertSee('XP soal ini sudah pernah kamu dapatkan.');
    }

    public function test_a_question_earns_its_xp_only_once(): void
    {
        $this->assertTrue($this->user->awardXp(XpAward::QUESTION, 'python-l1-q01', 10));
        $this->assertFalse($this->user->awardXp(XpAward::QUESTION, 'python-l1-q01', 10));

        $this->assertSame(10, $this->user->xp());
    }

    public function test_results_show_the_xp_collected_from_the_levels_questions(): void
    {
        $level = $this->python(1);
        $this->readLessons('python', 1);
        $this->answerQuestions('python', 1, correct: 14);

        $earned = array_sum(array_map(fn (Question $question) => $question->xp, array_slice($level->questions, 0, 14)));

        $this->get('/belajar/python/1/latihan/hasil')
            ->assertSee("{$earned} dari {$level->questionXp()} XP soal di level ini sudah terkumpul");
    }

    public function test_navbar_shows_the_total_xp_and_links_to_progress(): void
    {
        $this->readLessons('python', 1);

        $this->get('/belajar')
            ->assertSeeInOrder(['cq-xp-badge', 'href="'.route('progress').'"', $this->user->xp().' XP'], false);
    }

    public function test_each_learner_earns_their_own_xp(): void
    {
        $this->readLessons('python', 1);
        $other = User::factory()->create();

        $this->assertSame(0, $other->xp());

        $this->actingAs($other)->get('/belajar/python/1/pelajaran/1');

        $this->assertSame($this->python(1)->lessons[0]->xp, $other->xp());
        $this->assertSame(array_sum(array_column($this->python(1)->lessons, 'xp')), $this->user->xp());
    }

    public function test_xp_by_day_counts_the_last_seven_days_on_the_learners_clock(): void
    {
        // Just before the window: 23 Nov in Jakarta.
        $this->travelTo(CarbonImmutable::parse('2026-11-23 23:30', 'Asia/Jakarta'));
        $this->user->awardXp(XpAward::LESSON, 'old', 5);

        // 24 Nov in Jakarta, though still 23 Nov in UTC.
        $this->travelTo(CarbonImmutable::parse('2026-11-24 00:30', 'Asia/Jakarta'));
        $this->user->awardXp(XpAward::LESSON, 'first-day', 20);

        // 30 Nov in Jakarta, still 29 Nov in UTC.
        $this->travelTo(CarbonImmutable::parse('2026-11-30 01:00', 'Asia/Jakarta'));
        $this->user->awardXp(XpAward::QUESTION, 'today-a', 10);
        $this->user->awardXp(XpAward::QUESTION, 'today-b', 5);

        $this->travelTo(CarbonImmutable::parse('2026-11-30 09:00', 'Asia/Jakarta'));
        $days = $this->user->xpByDay(7);

        $this->assertSame(
            ['2026-11-24', '2026-11-25', '2026-11-26', '2026-11-27', '2026-11-28', '2026-11-29', '2026-11-30'],
            array_map(fn (array $day) => $day['date']->toDateString(), $days),
        );
        $this->assertSame([20, 0, 0, 0, 0, 0, 15], array_column($days, 'xp'));
    }

    private function python(int $order): Level
    {
        return app(ContentRepository::class)->languages()['python']->level($order);
    }
}
