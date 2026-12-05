<?php

namespace Tests\Feature;

use App\Content\ContentRepository;
use App\Content\Level;
use App\Models\Completion;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

/**
 * User-testing mode (config codequest.unlock_all): a new learner can open any
 * level, lesson, or practice, while finished steps and XP count as usual. Uses
 * the real content/.
 */
class UnlockAllTest extends TestCase
{
    use RefreshDatabase;

    private User $user;

    protected function setUp(): void
    {
        parent::setUp();

        $this->withoutVite();
        config(['codequest.unlock_all' => true]);
        $this->user = User::factory()->create();
        $this->actingAs($this->user);
    }

    public function test_a_new_learner_can_open_any_level_lesson_and_practice(): void
    {
        $this->get('/belajar/python/10')->assertOk();
        $this->get('/belajar/java/5/pelajaran/2')->assertOk();
        $this->get('/belajar/c/7/latihan/3')->assertOk();
        $this->get('/belajar/c/7/latihan/hasil')->assertOk();
    }

    public function test_the_path_and_level_pages_lock_nothing(): void
    {
        $path = $this->get('/belajar/python')->assertOk()->getContent();

        // Only the "coming soon" node after the last level.
        $this->assertSame(1, substr_count($path, '(terkunci)'));
        $this->assertSame(10, substr_count($path, 'is-level is-open'));
        $this->assertSame(0, preg_match_all('/Level \d+ terkunci/', $path));

        $this->get('/belajar/python/5')
            ->assertOk()
            ->assertDontSee('(terkunci)')
            ->assertSee('href="'.url('/belajar/python/5/latihan/1').'"', false)
            ->assertSee('href="'.url('/belajar/python/6').'"', false);
    }

    public function test_steps_opened_out_of_order_still_count_as_progress_and_xp(): void
    {
        $lesson = $this->level('python', 3)->lessons[0];

        $this->get('/belajar/python/3/pelajaran/1')->assertOk();

        $this->assertDatabaseHas('completions', ['user_id' => $this->user->id, 'type' => Completion::LESSON, 'content_id' => $lesson->id]);
        $this->assertSame($lesson->xp, $this->user->xp());
    }

    public function test_a_skipped_levels_practice_still_needs_its_minimum_score(): void
    {
        $level = $this->level('python', 4);

        $this->answerQuestions('python', 4, correct: $level->requiredCorrect() - 1);
        $this->assertDatabaseMissing('completions', ['type' => Completion::PRACTICE, 'content_id' => $level->id]);

        $this->post('/belajar/python/4/latihan/ulangi');
        $this->answerQuestions('python', 4);
        $this->assertDatabaseHas('completions', ['type' => Completion::PRACTICE, 'content_id' => $level->id]);
    }

    private function level(string $language, int $order): Level
    {
        return app(ContentRepository::class)->languages()[$language]->level($order);
    }
}
