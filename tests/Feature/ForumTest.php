<?php

namespace Tests\Feature;

use App\Models\Discussion;
use App\Models\Reply;
use App\Models\User;
use Carbon\CarbonImmutable;
use Illuminate\Foundation\Testing\RefreshDatabase;
use PHPUnit\Framework\Attributes\DataProvider;
use Tests\TestCase;

/**
 * The forum at /diskusi: Discussion and Reply, and the list, new discussion,
 * and discussion pages.
 */
class ForumTest extends TestCase
{
    use RefreshDatabase;

    private User $siti;

    private User $budi;

    protected function setUp(): void
    {
        parent::setUp();

        $this->withoutVite();
        $this->travelTo(CarbonImmutable::parse('2026-12-06 10:00'));
        $this->siti = User::factory()->create(['name' => 'Siti Aminah']);
        $this->budi = User::factory()->create(['name' => 'Budi Santoso']);
    }

    /**
     * @return array<string, array{string, string}>
     */
    public static function forumRoutes(): array
    {
        return [
            'list' => ['get', '/diskusi'],
            'new discussion form' => ['get', '/diskusi/baru'],
            'send discussion' => ['post', '/diskusi'],
            'discussion' => ['get', '/diskusi/1'],
            'delete discussion' => ['delete', '/diskusi/1'],
            'send reply' => ['post', '/diskusi/1/balasan'],
            'delete reply' => ['delete', '/diskusi/1/balasan/1'],
        ];
    }

    #[DataProvider('forumRoutes')]
    public function test_guests_are_sent_to_login(string $method, string $url): void
    {
        $this->discussion($this->siti);

        $this->{$method}($url)->assertRedirect(route('login'));
    }

    public function test_topics_are_the_languages_then_general_questions(): void
    {
        $this->assertSame(['python' => 'Python', 'java' => 'Java', 'c' => 'C', 'umum' => 'Umum'], Discussion::topics());
    }

    public function test_only_the_author_wrote_a_discussion_or_reply(): void
    {
        $discussion = $this->discussion($this->siti);
        $reply = $this->reply($discussion, $this->budi);

        $this->assertTrue($discussion->isAuthoredBy($this->siti));
        $this->assertFalse($discussion->isAuthoredBy($this->budi));
        $this->assertTrue($reply->isAuthoredBy($this->budi));
        $this->assertFalse($reply->isAuthoredBy($this->siti));
    }

    public function test_a_reply_brings_its_discussion_back_to_the_top(): void
    {
        $older = $this->discussion($this->siti, ['title' => 'Kenapa print butuh kurung?']);
        $this->travel(5)->minutes();
        $this->discussion($this->budi, ['title' => 'Bedanya int dan float apa?']);

        $this->actingAs($this->siti)->get('/diskusi')
            ->assertSeeInOrder(['Bedanya int dan float apa?', 'Kenapa print butuh kurung?']);

        $this->travel(5)->minutes();
        $this->reply($older, $this->budi);

        $this->assertTrue($older->fresh()->updated_at->equalTo(now()));
        $this->get('/diskusi')
            ->assertSeeInOrder(['Kenapa print butuh kurung?', 'Bedanya int dan float apa?']);
    }

    public function test_the_list_shows_each_discussion_with_its_author_and_replies(): void
    {
        $mine = $this->discussion($this->siti, ['topic' => 'java', 'title' => 'Scanner tidak membaca angka']);
        $this->reply($mine, $this->budi);
        $this->reply($mine, $this->budi);
        $this->travel(1)->minutes();
        $this->discussion($this->budi, ['topic' => 'umum', 'title' => 'Tips belajar rutin?']);

        $this->actingAs($this->siti)->get('/diskusi')
            ->assertOk()
            ->assertViewIs('forum.index')
            ->assertSee('aria-current="page"', false)
            ->assertSeeInOrder(['Umum', 'Belum dibalas', 'Tips belajar rutin?', 'Budi S.'])
            ->assertSeeInOrder(['Java', '2 balasan', 'Scanner tidak membaca angka', 'Siti A.', 'Kamu'])
            ->assertSee(route('forum.show', $mine))
            ->assertDontSee('Budi Santoso')
            ->assertSee(route('forum.create'));
    }

    public function test_the_list_can_show_one_topic(): void
    {
        $this->discussion($this->siti, ['topic' => 'python', 'title' => 'Soal perulangan nomor 3']);
        $this->discussion($this->siti, ['topic' => 'umum', 'title' => 'Tips belajar rutin?']);

        $this->actingAs($this->siti)->get('/diskusi?topik=python')
            ->assertOk()
            ->assertSee('Soal perulangan nomor 3')
            ->assertDontSee('Tips belajar rutin?')
            ->assertSeeInOrder(['href="'.route('forum', ['topik' => 'python']).'"', 'class="is-active"', 'aria-current="true"', '>Python</a>'], false);

        $this->get('/diskusi?topik=umum')
            ->assertSee('Tips belajar rutin?')
            ->assertDontSee('Soal perulangan nomor 3');

        $this->get('/diskusi?topik=java')
            ->assertSee('Belum ada diskusi tentang Java');
    }

    public function test_an_unknown_topic_is_not_found(): void
    {
        $this->actingAs($this->siti)->get('/diskusi?topik=ruby')->assertNotFound();
        $this->get('/diskusi?topik[]=python')->assertNotFound();
    }

    public function test_an_empty_forum_invites_the_first_question(): void
    {
        $this->actingAs($this->siti)->get('/diskusi')
            ->assertOk()
            ->assertSee('Belum ada diskusi')
            ->assertSee('Jadilah yang pertama bertanya.');
    }

    public function test_the_list_shows_fifteen_discussions_a_page(): void
    {
        foreach (range(1, 16) as $n) {
            $this->discussion($this->siti, ['title' => "Pertanyaan ke-{$n}."]);
            $this->travel(1)->minutes();
        }

        $this->actingAs($this->siti)->get('/diskusi')
            ->assertSee('Pertanyaan ke-16.')
            ->assertSee('Pertanyaan ke-2.')
            ->assertDontSee('Pertanyaan ke-1.')
            ->assertSee('Halaman 1')
            ->assertSee(route('forum', ['halaman' => 2]))
            ->assertDontSee('Lebih baru');

        $this->get('/diskusi?halaman=2')
            ->assertSee('Pertanyaan ke-1.')
            ->assertDontSee('Pertanyaan ke-2.')
            ->assertSee('Lebih baru')
            ->assertDontSee('Lebih lama');
    }

    public function test_the_new_discussion_form_lists_the_topics(): void
    {
        $this->actingAs($this->siti)->get('/diskusi/baru')
            ->assertOk()
            ->assertViewIs('forum.create')
            ->assertSeeInOrder(['Pilih topik', 'Python', 'Java', 'C', 'Umum'])
            ->assertSee('name="title"', false)
            ->assertSee('name="body"', false);
    }

    public function test_the_post_boxes_indent_code_with_tab(): void
    {
        $discussion = $this->discussion($this->siti);

        foreach (['/diskusi/baru', route('forum.show', $discussion)] as $url) {
            $this->actingAs($this->siti)->get($url)
                ->assertSee('data-tab-indent', false)
                ->assertSee('Tab maju ke kelipatan 4 spasi berikutnya, Shift+Tab mundur.')
                ->assertSee('tekan Esc lalu Tab');
        }
    }

    public function test_a_learner_can_start_a_discussion(): void
    {
        $response = $this->actingAs($this->siti)->post('/diskusi', [
            'topic' => 'python',
            'title' => '  Kenapa input() tidak bisa dijumlahkan?  ',
            'body' => "Kodeku:\n    a = input()\n    print(a + 1)",
        ]);

        $discussion = Discussion::sole();
        $response->assertRedirect(route('forum.show', $discussion))
            ->assertSessionHas('status', 'Diskusimu sudah dikirim.');
        $this->assertTrue($discussion->isAuthoredBy($this->siti));
        $this->assertSame('python', $discussion->topic);
        $this->assertSame('Kenapa input() tidak bisa dijumlahkan?', $discussion->title);
        $this->assertSame("Kodeku:\n    a = input()\n    print(a + 1)", $discussion->body);
    }

    public function test_a_discussion_needs_a_topic_title_and_body(): void
    {
        $this->actingAs($this->siti)
            ->from('/diskusi/baru')
            ->post('/diskusi', ['topic' => '', 'title' => '   ', 'body' => ''])
            ->assertRedirect('/diskusi/baru')
            ->assertSessionHasErrors([
                'topic' => 'Topik wajib diisi.',
                'title' => 'Judul wajib diisi.',
                'body' => 'Isi wajib diisi.',
            ]);

        $this->post('/diskusi', ['topic' => 'ruby', 'title' => str_repeat('a', 121), 'body' => str_repeat('a', 5001)])
            ->assertSessionHasErrors([
                'topic' => 'Topik yang dipilih tidak valid.',
                'title' => 'Judul tidak boleh lebih dari 120 karakter.',
                'body' => 'Isi tidak boleh lebih dari 5000 karakter.',
            ]);

        $this->assertSame(0, Discussion::count());
    }

    public function test_the_form_keeps_what_was_typed_after_an_error(): void
    {
        $this->actingAs($this->siti)
            ->from('/diskusi/baru')
            ->followingRedirects()
            ->post('/diskusi', ['topic' => 'java', 'title' => '', 'body' => 'Kode Java-ku error.'])
            ->assertSee('<option value="java" selected>Java</option>', false)
            ->assertSee('>Kode Java-ku error.</textarea>', false)
            ->assertSee('Judul wajib diisi.');
    }

    public function test_a_discussion_page_shows_the_question_and_its_replies_in_order(): void
    {
        $discussion = $this->discussion($this->siti, ['topic' => 'c', 'title' => 'Pointer itu apa?', 'body' => "Baris satu\nBaris dua"]);
        $this->reply($discussion, $this->budi, 'Alamat sebuah variabel di memori.');
        $this->travel(1)->minutes();
        $this->reply($discussion, $this->siti, 'Terima kasih, sudah paham.');

        $this->actingAs($this->siti)->get(route('forum.show', $discussion))
            ->assertOk()
            ->assertViewIs('forum.show')
            ->assertSee('<title>Pointer itu apa? · Forum diskusi · CodeQuest</title>', false)
            ->assertSee("<div class=\"cq-post-body\">Baris satu\nBaris dua</div>", false)
            ->assertSee('2 balasan')
            ->assertSeeInOrder(['Pointer itu apa?', 'Budi S.', 'Alamat sebuah variabel di memori.', 'Siti A.', 'Terima kasih, sudah paham.'])
            ->assertSee('1 menit yang lalu')
            ->assertSee('name="body"', false);
    }

    public function test_learners_text_is_shown_as_text_not_html(): void
    {
        $discussion = $this->discussion($this->siti, ['title' => '<b>Tebal</b>', 'body' => '<script>alert(1)</script>']);
        $this->reply($discussion, $this->budi, '<img src=x onerror=alert(1)>');

        $this->actingAs($this->budi)->get('/diskusi')
            ->assertSee('&lt;b&gt;Tebal&lt;/b&gt;', false)
            ->assertDontSee('<b>Tebal</b>', false);

        $this->get(route('forum.show', $discussion))
            ->assertSee('&lt;script&gt;alert(1)&lt;/script&gt;', false)
            ->assertDontSee('<script>alert(1)</script>', false)
            ->assertDontSee('<img src=x', false);
    }

    public function test_only_the_author_sees_the_delete_buttons(): void
    {
        $discussion = $this->discussion($this->siti);
        $this->reply($discussion, $this->budi);

        $this->actingAs($this->siti)->get(route('forum.show', $discussion))
            ->assertSee('Hapus diskusi')
            ->assertDontSee('Hapus balasan ini?');

        $this->actingAs($this->budi)->get(route('forum.show', $discussion))
            ->assertDontSee('Hapus diskusi')
            ->assertSee('Hapus balasan ini?');
    }

    public function test_an_unknown_discussion_is_not_found(): void
    {
        $this->actingAs($this->siti)->get('/diskusi/999')->assertNotFound();
    }

    public function test_a_learner_can_reply(): void
    {
        $discussion = $this->discussion($this->siti);

        $response = $this->actingAs($this->budi)->post(route('forum.replies.store', $discussion), ['body' => 'Coba pakai int(input()).']);

        $reply = Reply::sole();
        $response->assertRedirect(route('forum.show', $discussion).'#balasan-'.$reply->id)
            ->assertSessionHas('status', 'Balasanmu sudah dikirim.');
        $this->assertTrue($reply->isAuthoredBy($this->budi));
        $this->assertTrue($reply->discussion->is($discussion));
        $this->assertSame('Coba pakai int(input()).', $reply->body);
    }

    public function test_a_reply_needs_a_body(): void
    {
        $discussion = $this->discussion($this->siti);

        $this->actingAs($this->budi)
            ->from(route('forum.show', $discussion))
            ->post(route('forum.replies.store', $discussion), ['body' => ' '])
            ->assertRedirect(route('forum.show', $discussion))
            ->assertSessionHasErrors(['body' => 'Isi wajib diisi.']);

        $this->assertSame(0, Reply::count());
    }

    public function test_posting_too_fast_keeps_the_text_and_asks_to_wait(): void
    {
        $discussion = $this->discussion($this->siti);
        $this->actingAs($this->budi);

        foreach (range(1, 5) as $n) {
            $this->post(route('forum.replies.store', $discussion), ['body' => "Balasan {$n}"])->assertSessionHasNoErrors();
        }

        $this->from(route('forum.show', $discussion))
            ->post(route('forum.replies.store', $discussion), ['body' => 'Balasan 6'])
            ->assertRedirect(route('forum.show', $discussion))
            ->assertSessionHasErrors(['body' => 'Kamu mengirim terlalu cepat. Tunggu 60 detik, lalu kirim lagi.'])
            ->assertSessionHasInput('body', 'Balasan 6');
        // Discussions and replies share the limit.
        $this->post('/diskusi', ['topic' => 'umum', 'title' => 'Judul', 'body' => 'Isi'])
            ->assertSessionHasErrors('body');

        $this->assertSame(5, Reply::count());
        $this->assertSame(1, Discussion::count());

        $this->travel(1)->minutes();
        $this->post(route('forum.replies.store', $discussion), ['body' => 'Balasan 6'])->assertSessionHasNoErrors();
    }

    public function test_the_author_can_delete_a_discussion_with_its_replies(): void
    {
        $discussion = $this->discussion($this->siti);
        $this->reply($discussion, $this->budi);

        $this->actingAs($this->siti)->delete(route('forum.destroy', $discussion))
            ->assertRedirect(route('forum'))
            ->assertSessionHas('status', 'Diskusimu sudah dihapus.');

        $this->assertModelMissing($discussion);
        $this->assertSame(0, Reply::count());
    }

    public function test_others_cannot_delete_a_discussion(): void
    {
        $discussion = $this->discussion($this->siti);

        $this->actingAs($this->budi)->delete(route('forum.destroy', $discussion))->assertForbidden();

        $this->assertModelExists($discussion);
    }

    public function test_the_author_can_delete_a_reply(): void
    {
        $discussion = $this->discussion($this->siti);
        $reply = $this->reply($discussion, $this->budi);

        $this->actingAs($this->budi)->delete(route('forum.replies.destroy', [$discussion, $reply]))
            ->assertRedirect(route('forum.show', $discussion).'#balasan')
            ->assertSessionHas('status', 'Balasanmu sudah dihapus.');

        $this->assertModelMissing($reply);
        $this->assertModelExists($discussion);
    }

    public function test_others_cannot_delete_a_reply(): void
    {
        $discussion = $this->discussion($this->siti);
        $reply = $this->reply($discussion, $this->budi);

        // Not even the discussion's author.
        $this->actingAs($this->siti)->delete(route('forum.replies.destroy', [$discussion, $reply]))->assertForbidden();

        $this->assertModelExists($reply);
    }

    public function test_a_reply_is_only_found_under_its_own_discussion(): void
    {
        $reply = $this->reply($this->discussion($this->siti), $this->budi);
        $other = $this->discussion($this->budi);

        $this->actingAs($this->budi)->delete("/diskusi/{$other->id}/balasan/{$reply->id}")->assertNotFound();

        $this->assertModelExists($reply);
    }

    public function test_deleting_an_account_deletes_its_discussions_and_replies(): void
    {
        $mine = $this->discussion($this->siti);
        $theirs = $this->discussion($this->budi);
        $this->reply($theirs, $this->siti);
        $this->reply($mine, $this->budi);

        $this->siti->delete();

        $this->assertModelMissing($mine);
        $this->assertModelExists($theirs);
        $this->assertSame(0, Reply::count());
    }

    /**
     * @param  array<string, string>  $attributes
     */
    private function discussion(User $author, array $attributes = []): Discussion
    {
        return $author->discussions()->create([
            'topic' => 'python',
            'title' => 'Kenapa hasilnya 2.5?',
            'body' => 'Aku menjalankan print(5 / 2).',
            ...$attributes,
        ]);
    }

    private function reply(Discussion $discussion, User $author, string $body = 'Karena / selalu menghasilkan float.'): Reply
    {
        return $discussion->replies()->create(['user_id' => $author->id, 'body' => $body]);
    }
}
