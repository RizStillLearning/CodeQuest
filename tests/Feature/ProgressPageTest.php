<?php

namespace Tests\Feature;

use App\Content\ContentRepository;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

/**
 * /progres with the real content/.
 */
class ProgressPageTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        $this->withoutVite();
    }

    public function test_guests_are_sent_to_login(): void
    {
        $this->get('/progres')->assertRedirect(route('login'));
    }

    public function test_a_new_learner_sees_every_language_at_the_start(): void
    {
        $this->actingAs(User::factory()->create(['name' => 'Siti Aminah']))
            ->get('/progres')
            ->assertOk()
            ->assertViewIs('progress')
            ->assertViewHas(['xp' => 0, 'lessonsDone' => 0, 'practicesDone' => 0, 'levelsDone' => 0])
            ->assertSee('Terus naik level, Siti!')
            ->assertSeeInOrder(['Mulai belajar Python', 'Mulai belajar Java', 'Mulai belajar C'])
            ->assertSee('Aktif 0 dari 7 hari.')
            ->assertSee('Belum ada soal yang salah.')
            ->assertSee('class="nav-link active" href="'.route('progress').'"', false);
    }

    public function test_progress_counts_finished_steps_and_xp_per_language(): void
    {
        $content = app(ContentRepository::class)->languages();
        $pythonLevel = $content['python']->level(1);
        $javaLesson = $content['java']->level(1)->lessons[0];

        $this->actingAs(User::factory()->create());
        $this->readLessons('python', 1);
        $this->answerQuestions('python', 1);
        $this->get('/belajar/java/1/pelajaran/1');

        $this->get('/progres')
            ->assertViewHas([
                'xp' => $pythonLevel->totalXp() + $javaLesson->xp,
                'lessonsDone' => count($pythonLevel->lessons) + 1,
                'practicesDone' => 1,
                'levelsDone' => 1,
            ])
            ->assertViewHas('tracks', function (array $tracks) use ($pythonLevel, $javaLesson) {
                [$python, $java, $c] = $tracks;

                return $python['stepsDone'] === count($pythonLevel->lessons) + 1
                    && $python['xp'] === $pythonLevel->totalXp()
                    && $python['levelsDone'] === 1
                    && $python['currentLevel']->order === 2
                    && $java['xp'] === $javaLesson->xp
                    && $java['started']
                    && ! $c['started']
                    && $c['stepsDone'] === 0;
            })
            ->assertSeeInOrder(['Lanjutkan belajar Python', 'Lanjutkan belajar Java', 'Mulai belajar C'])
            ->assertSee('Aktif 1 dari 7 hari.')
            ->assertSee('Belum ada soal yang salah.');
    }

    public function test_practice_with_wrong_answers_is_listed_to_review(): void
    {
        $this->actingAs(User::factory()->create());
        $this->readLessons('python', 1);
        $this->answerQuestions('python', 1, correct: 15);

        $this->get('/progres')
            ->assertSeeInOrder(['Perlu diulang', 'Python · Level 1', 'Dasar Pemrograman', '7 salah', 'latihan belum lulus'])
            ->assertSee('href="'.url('/belajar/python/1/latihan/hasil').'"', false);

        // Starting a retry and leaving it changes nothing here.
        $this->post('/belajar/python/1/latihan/ulangi');
        $this->get('/progres')->assertSeeInOrder(['Perlu diulang', 'Python · Level 1', '7 salah']);

        $this->answerQuestions('python', 1);

        $this->get('/progres')->assertSee('Belum ada soal yang salah.');
    }
}
