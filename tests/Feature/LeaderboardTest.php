<?php

namespace Tests\Feature;

use App\Models\User;
use App\Models\XpAward;
use Carbon\CarbonImmutable;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

/**
 * /peringkat and User::leaderboard(). "Now" is Wednesday 2 December 2026, 10:00
 * in Jakarta, so this week started on Monday 30 November at 00:00 Jakarta time.
 */
class LeaderboardTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        $this->withoutVite();
        $this->travelTo(CarbonImmutable::parse('2026-12-02 10:00', 'Asia/Jakarta'));
    }

    public function test_guests_are_sent_to_login(): void
    {
        $this->get('/peringkat')->assertRedirect(route('login'));
    }

    public function test_learners_are_ranked_by_xp_and_equal_xp_shares_a_rank(): void
    {
        $this->learner('Andi', [[50, '2026-11-30 08:00']]);
        $this->learner('Budi', [[30, '2026-11-30 09:00'], [50, '2026-12-01 09:00']]);
        $this->learner('Citra', [[50, '2026-12-01 10:00']]);
        $this->learner('Dewi', []);

        $ranking = User::leaderboard();

        $this->assertSame(['Budi', 'Andi', 'Citra'], $ranking->map(fn (array $row) => $row['user']->name)->all());
        $this->assertSame([80, 50, 50], $ranking->pluck('xp')->all());
        // Andi and Citra tie; Andi reached 50 XP first, so is listed first.
        $this->assertSame([1, 2, 2], $ranking->pluck('rank')->all());
    }

    public function test_this_week_counts_only_xp_since_monday_on_the_learners_clock(): void
    {
        // Sunday 23:00 in Jakarta is last week; Monday 00:30 in Jakarta (still Sunday in UTC) is this week.
        $this->learner('Andi Saputra', [[100, '2026-11-29 23:00'], [10, '2026-11-30 00:30']]);
        $this->learner('Budi', [[30, '2026-12-01 09:00']]);
        $this->actingAs($this->learner('Siti Aminah', []));

        $this->get('/peringkat')
            ->assertOk()
            ->assertViewIs('leaderboard')
            ->assertSeeInOrder(['#1', 'Budi', '30 XP', '#2', 'Andi S.', '10 XP'])
            ->assertSee('2 pelajar mengumpulkan XP minggu ini.')
            ->assertSee('Peringkat minggu ini dimulai ulang setiap Senin.');

        $this->get('/peringkat?periode=semua')
            ->assertSeeInOrder(['#1', 'Andi S.', '110 XP', '#2', 'Budi', '30 XP'])
            ->assertDontSee('Andi Saputra')
            ->assertDontSee('dimulai ulang setiap Senin');
    }

    public function test_the_top_ten_are_listed_and_a_learner_further_down_sees_their_own_row(): void
    {
        foreach (range(1, 11) as $n) {
            $this->learner("Pelajar{$n}", [[200 - $n, '2026-12-01 08:00']]);
        }
        $this->actingAs($this->learner('Siti Aminah', [[5, '2026-12-01 08:00']]));

        $this->get('/peringkat')
            ->assertSee('Pelajar10')
            ->assertDontSee('Pelajar11')
            ->assertSeeInOrder(['· · ·', '#12', 'Siti A.', 'Kamu', '5 XP']);
    }

    public function test_a_learner_in_the_top_ten_is_marked_in_place(): void
    {
        $this->learner('Budi', [[30, '2026-12-01 08:00']]);
        $this->actingAs($this->learner('Siti Aminah', [[20, '2026-12-01 08:00']]));

        $this->get('/peringkat')
            ->assertSeeInOrder(['Budi', 'is-me', 'Siti A.', 'Kamu'], false)
            ->assertDontSee('· · ·');
    }

    public function test_a_learner_without_xp_is_invited_to_earn_some(): void
    {
        $this->learner('Budi', [[30, '2026-12-01 08:00']]);
        $this->actingAs($this->learner('Siti Aminah', []));

        $this->get('/peringkat')
            ->assertSee('Kamu belum punya XP minggu ini.')
            ->assertSee('href="'.route('learn').'"', false);
    }

    public function test_an_empty_board_invites_to_be_first_and_the_navbar_marks_peringkat(): void
    {
        $this->actingAs($this->learner('Siti Aminah', []));

        $this->get('/peringkat')
            ->assertSee('Belum ada XP minggu ini')
            ->assertSee('class="nav-link active" href="'.route('leaderboard').'"', false);
    }

    public function test_short_names_keep_the_first_name_and_the_last_initial(): void
    {
        $this->assertSame('Siti A.', User::factory()->make(['name' => 'Siti Aminah'])->shortName());
        $this->assertSame('Muhammad P.', User::factory()->make(['name' => '  Muhammad Rizky  Pratama '])->shortName());
        $this->assertSame('Budi', User::factory()->make(['name' => 'Budi'])->shortName());
    }

    /**
     * @param  list<array{int, string}>  $awards  XP and when it was earned, in Jakarta time
     */
    private function learner(string $name, array $awards): User
    {
        $user = User::factory()->create(['name' => $name]);

        foreach ($awards as $i => [$xp, $at]) {
            $user->xpAwards()
                ->create(['type' => XpAward::QUESTION, 'content_id' => "question-{$i}", 'xp' => $xp])
                ->forceFill(['created_at' => CarbonImmutable::parse($at, 'Asia/Jakarta')->utc()])
                ->save();
        }

        return $user;
    }
}
