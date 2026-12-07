<?php

namespace Tests\Feature;

use App\Content\ContentException;
use App\Content\ContentRepository;
use App\Models\User;
use App\ViewModels\LearningPath;
use Tests\TestCase;

class HomePageTest extends TestCase
{
    protected function setUp(): void
    {
        parent::setUp();

        $this->withoutVite();
    }

    public function test_homepage_shows_languages_and_level_paths_from_content(): void
    {
        $response = $this->get('/');

        $response->assertOk();
        $response->assertSee('Belajar coding lewat');
        $response->assertSeeInOrder(['id="cq-tab-python"', 'id="cq-tab-java"', 'id="cq-tab-c"'], false);
        // The preview is Level 1's path, ending with Level 2 as a teaser.
        $response->assertSeeInOrder(['Level 1', 'Dasar Pemrograman', 'Pengenalan Pemrograman', '20 soal latihan', 'Level 2', 'Hitung, Pilih, dan Ulangi']);
        $response->assertSee(count(app(ContentRepository::class)->languages()['python']->levels).' level tersedia');
    }

    public function test_homepage_shows_the_configured_demo_question(): void
    {
        $question = app(ContentRepository::class)->findQuestion(config('codequest.home.demo_question'));

        $response = $this->get('/');

        $response->assertOk();
        $response->assertSee('data-try-question', false);
        $response->assertSee($question->prompt);
        $response->assertSee($question->explanation);
    }

    public function test_homepage_still_loads_when_the_demo_question_is_missing(): void
    {
        config(['codequest.home.demo_question' => 'does-not-exist']);

        $response = $this->get('/');

        $response->assertOk();
        $response->assertDontSee('data-try-question', false);
        $response->assertSee('Pengenalan Pemrograman');
    }

    public function test_homepage_shows_a_friendly_message_when_content_cannot_be_loaded(): void
    {
        $this->mock(ContentRepository::class, function ($mock) {
            $mock->shouldReceive('languages')->andThrow(ContentException::invalid('content/python/level.yaml', 'broken'));
        });

        $response = $this->get('/');

        $response->assertOk();
        $response->assertSee('Daftar bahasa belum bisa dimuat.');
        $response->assertSee('Muat ulang');
        $response->assertDontSee('data-try-question', false);
    }

    public function test_guests_see_sign_up_and_sign_in_links(): void
    {
        $this->get('/')
            ->assertOk()
            ->assertSee(route('register'))
            ->assertSee(route('login'))
            ->assertSee('Daftar sekarang');
    }

    public function test_links_stay_on_https_behind_the_hosting_proxy(): void
    {
        $this->get('/', ['X-Forwarded-Proto' => 'https', 'X-Forwarded-Host' => 'codequest.up.railway.app', 'X-Forwarded-Port' => '443'])
            ->assertOk()
            ->assertSee('href="https://codequest.up.railway.app/login"', false)
            ->assertDontSee('http://codequest.up.railway.app', false);
    }

    public function test_signed_in_users_go_to_learn_instead_of_the_landing_page(): void
    {
        $this->actingAs(User::factory()->make())
            ->get('/')
            ->assertRedirect(route('learn'));
    }

    public function test_controller_prepares_the_page_data(): void
    {
        $this->get('/')
            ->assertViewIs('home')
            ->assertViewHas('paths', fn (array $paths) => array_map(fn (LearningPath $path) => $path->language->key, $paths) === ['python', 'java', 'c'])
            ->assertViewHas('reasons', fn (array $reasons) => count($reasons) === 3)
            ->assertViewHas('steps', fn (array $steps) => count($steps) === 5)
            ->assertViewHas('questionTypes', fn (array $types) => count($types) === 5);
    }
}
