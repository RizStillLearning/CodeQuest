<?php

namespace Tests\Unit\Content;

use App\Content\ContentException;
use App\Content\ContentRepository;
use App\Content\QuestionType;
use FilesystemIterator;
use PHPUnit\Framework\TestCase;
use RecursiveDirectoryIterator;
use RecursiveIteratorIterator;

class ContentRepositoryTest extends TestCase
{
    private string $root;

    protected function setUp(): void
    {
        parent::setUp();

        $this->root = sys_get_temp_dir().'/codequest-content-'.bin2hex(random_bytes(6));
        mkdir($this->root, 0777, true);
    }

    protected function tearDown(): void
    {
        $items = new RecursiveIteratorIterator(
            new RecursiveDirectoryIterator($this->root, FilesystemIterator::SKIP_DOTS),
            RecursiveIteratorIterator::CHILD_FIRST,
        );

        foreach ($items as $item) {
            $item->isDir() ? rmdir($item->getPathname()) : unlink($item->getPathname());
        }

        rmdir($this->root);

        parent::tearDown();
    }

    public function test_languages_follow_config_order_and_skip_languages_without_content(): void
    {
        $this->writeLevel('python', 'level-01-basics', order: 1);
        $this->writeLevel('c', 'level-01-basics', order: 1);

        $repository = $this->repository('c', 'java', 'python');

        $this->assertSame(['c', 'python'], array_keys($repository->languages()));
    }

    public function test_language_uses_config_metadata(): void
    {
        $this->writeLevel('python', 'level-01-basics', order: 1);

        $language = (new ContentRepository($this->root, ['python' => ['name' => 'Python', 'tagline' => 'Mudah dibaca.', 'file' => 'main.py']]))
            ->languages()['python'];

        $this->assertSame('Python', $language->name);
        $this->assertSame('Mudah dibaca.', $language->tagline);
        $this->assertSame('main.py', $language->fileName);
        $this->assertSame('py', $language->extension());
    }

    public function test_level_summary_counts_lessons_questions_and_xp(): void
    {
        $this->writeLevel('python', 'level-01-basics', order: 1);
        $this->write('python/level-01-basics/lessons/01-intro.md', $this->lesson('python-l1-intro', 'Pengenalan', order: 1, xp: 20));
        $this->write('python/level-01-basics/lessons/02-variables.md', $this->lesson('python-l1-variables', 'Variabel', order: 2, xp: 15));
        $this->write('python/level-01-basics/questions.yaml', <<<'YAML'
            - id: python-l1-q01
              type: predict_output
              prompt: Apa output dari kode ini?
              code: |
                print(1 + 1)
              answer: "2"
              explanation: >-
                1 + 1 adalah 2.
              xp: 10

            - id: python-l1-q02
              type: multiple_choice
              prompt: Pilih yang benar.
              options:
                - "a"
                - "b"
              answer: "a"
              explanation: >-
                Jawabannya a.
              xp: 5
            YAML);

        $level = $this->repository('python')->languages()['python']->firstLevel();

        $this->assertSame('python-l1', $level->id);
        $this->assertSame('Dasar Pemrograman', $level->title);
        $this->assertSame('Deskripsi level.', $level->description);
        $this->assertSame(70, $level->minScore);
        $this->assertSame(['Pengenalan', 'Variabel'], array_map(fn ($lesson) => $lesson->title, $level->lessons));
        $this->assertCount(2, $level->questions);
        $this->assertSame(15, $level->questionXp());
        $this->assertSame(50, $level->totalXp());
        $this->assertSame(2, $level->questionTypeCount());
    }

    public function test_lessons_are_sorted_by_order_not_file_name(): void
    {
        $this->writeLevel('python', 'level-01-basics', order: 1);
        $this->write('python/level-01-basics/lessons/01-a.md', $this->lesson('python-l1-a', 'Kedua', order: 2, xp: 10));
        $this->write('python/level-01-basics/lessons/02-b.md', $this->lesson('python-l1-b', 'Pertama', order: 1, xp: 10));

        $level = $this->repository('python')->languages()['python']->firstLevel();

        $this->assertSame(['Pertama', 'Kedua'], array_map(fn ($lesson) => $lesson->title, $level->lessons));
    }

    public function test_levels_are_sorted_by_order_and_level_after_returns_the_next_one(): void
    {
        $this->writeLevel('python', 'level-01-basics', order: 1, id: 'python-l1');
        $this->writeLevel('python', 'level-02-next', order: 2, id: 'python-l2');

        $language = $this->repository('python')->languages()['python'];

        $this->assertSame(['python-l1', 'python-l2'], array_map(fn ($level) => $level->id, $language->levels));
        $this->assertSame('python-l2', $language->levelAfter($language->levels[0])?->id);
        $this->assertNull($language->levelAfter($language->levels[1]));
    }

    public function test_a_level_without_questions_file_has_no_questions(): void
    {
        $this->writeLevel('python', 'level-01-basics', order: 1);

        $level = $this->repository('python')->languages()['python']->firstLevel();

        $this->assertSame([], $level->questions);
        $this->assertSame(0, $level->questionXp());
    }

    public function test_find_question_returns_the_question_with_all_accepted_answers(): void
    {
        $this->writeLevel('python', 'level-01-basics', order: 1);
        $this->write('python/level-01-basics/questions.yaml', <<<'YAML'
            - id: python-l1-q03
              type: fill_in
              prompt: Lengkapi kodenya.
              code: |
                ____("Halo")
              answer: "print"
              also_accept:
                - "print "
              explanation: >-
                print() menampilkan teks.
              xp: 10
            YAML);

        $repository = $this->repository('python');
        $question = $repository->findQuestion('python-l1-q03');

        $this->assertNotNull($question);
        $this->assertSame('python', $question->language);
        $this->assertSame(QuestionType::FillIn, $question->type);
        $this->assertSame("____(\"Halo\")\n", $question->code);
        $this->assertSame(['print', 'print '], $question->acceptedAnswers());
        $this->assertFalse($question->expectsMultilineAnswer());
        $this->assertNull($question->input);
        $this->assertNull($repository->findQuestion('does-not-exist'));
    }

    public function test_question_input_is_what_the_user_types(): void
    {
        $this->writeLevel('python', 'level-01-basics', order: 1);
        $this->write('python/level-01-basics/questions.yaml', <<<'YAML'
            - id: python-l1-q01
              type: predict_output
              prompt: Jika pengguna mengetik 7, apa outputnya?
              input: "7"
              code: |
                print(int(input()) * 2)
              answer: "14"
              explanation: >-
                7 * 2 = 14.
              xp: 10
            YAML);

        $this->assertSame('7', $this->repository('python')->findQuestion('python-l1-q01')?->input);
    }

    public function test_write_code_question_has_starter_code_and_a_solution(): void
    {
        $this->writeLevel('python', 'level-01-basics', order: 1);
        $this->write('python/level-01-basics/questions.yaml', <<<'YAML'
            - id: python-l1-q01
              type: write_code
              prompt: Tampilkan Halo.
              code: |
                # Tulis kodemu di bawah ini
              answer: "Halo"
              solution: |
                print("Halo")
              explanation: >-
                print() menampilkan teks.
              xp: 15
            YAML);

        $question = $this->repository('python')->findQuestion('python-l1-q01');

        $this->assertTrue($question->type->expectsProgram());
        $this->assertSame("# Tulis kodemu di bawah ini\n", $question->code);
        $this->assertSame("print(\"Halo\")\n", $question->solution);
    }

    public function test_write_code_question_can_have_a_check_with_other_values(): void
    {
        $this->writeLevel('python', 'level-01-basics', order: 1);
        $this->write('python/level-01-basics/questions.yaml', <<<'YAML'
            - id: python-l1-q01
              type: write_code
              prompt: Tambahkan bonus ke xp.
              code: |
                xp = 80
                bonus = 15
              answer: "95"
              solution: |
                xp = 80
                bonus = 15
                print(xp + bonus)
              check:
                replace:
                  "xp = 80": "xp = 50"
                  "bonus = 15": "bonus = 20"
                answer: "70"
              explanation: >-
                xp + bonus menjumlahkan keduanya.
              xp: 15
            YAML);

        $check = $this->repository('python')->findQuestion('python-l1-q01')->check;

        $this->assertSame(['xp = 80' => 'xp = 50', 'bonus = 15' => 'bonus = 20'], $check->replace);
        $this->assertSame('70', $check->answer);
    }

    public function test_check_that_is_not_pairs_of_text_is_rejected(): void
    {
        $this->writeLevel('python', 'level-01-basics', order: 1);
        $this->write('python/level-01-basics/questions.yaml', <<<'YAML'
            - id: python-l1-q01
              type: write_code
              prompt: Tambahkan 25 ke coins.
              code: |
                coins = 100
              answer: "125"
              solution: |
                coins = 100
                print(coins + 25)
              check:
                replace:
                  - "coins = 37"
                answer: "62"
              explanation: >-
                coins + 25 memakai nilai coins.
              xp: 15
            YAML);

        $this->expectException(ContentException::class);
        $this->expectExceptionMessage('field `check.replace`');

        $this->repository('python')->languages();
    }

    public function test_write_code_question_that_reads_input_is_checked_with_other_input(): void
    {
        $this->writeLevel('python', 'level-01-basics', order: 1);
        $this->write('python/level-01-basics/questions.yaml', <<<'YAML'
            - id: python-l1-q01
              type: write_code
              prompt: Tambahkan bonus ke xp.
              code: |
                xp = int(input())
                bonus = int(input())
              input: |-
                80
                15
              answer: "95"
              solution: |
                xp = int(input())
                bonus = int(input())
                print(xp + bonus)
              check:
                input: |-
                  50
                  20
                answer: "70"
              explanation: >-
                xp + bonus menjumlahkan keduanya.
              xp: 15
            YAML);

        $question = $this->repository('python')->findQuestion('python-l1-q01');

        $this->assertSame("80\n15", $question->input);
        $this->assertSame("50\n20", $question->check->input);
        $this->assertSame([], $question->check->replace);
        $this->assertSame('70', $question->check->answer);
    }

    public function test_question_that_reads_input_cannot_be_checked_by_replacing_values(): void
    {
        $this->writeLevel('python', 'level-01-basics', order: 1);
        $this->write('python/level-01-basics/questions.yaml', <<<'YAML'
            - id: python-l1-q01
              type: write_code
              prompt: Tambahkan 25 ke coins.
              code: |
                coins = int(input())
              input: "100"
              answer: "125"
              solution: |
                coins = int(input())
                print(coins + 25)
              check:
                replace:
                  "coins = int(input())": "coins = 37"
                answer: "62"
              explanation: >-
                coins + 25 memakai nilai coins.
              xp: 15
            YAML);

        $this->expectException(ContentException::class);
        $this->expectExceptionMessage('field `check.replace`');

        $this->repository('python')->languages();
    }

    public function test_check_input_needs_a_question_input(): void
    {
        $this->writeLevel('python', 'level-01-basics', order: 1);
        $this->write('python/level-01-basics/questions.yaml', <<<'YAML'
            - id: python-l1-q01
              type: write_code
              prompt: Tambahkan 25 ke coins.
              code: |
                coins = int(input())
              answer: "125"
              solution: |
                coins = int(input())
                print(coins + 25)
              check:
                input: "37"
                answer: "62"
              explanation: >-
                coins + 25 memakai nilai coins.
              xp: 15
            YAML);

        $this->expectException(ContentException::class);
        $this->expectExceptionMessage('field `check.input`');

        $this->repository('python')->languages();
    }

    public function test_check_without_an_answer_is_rejected(): void
    {
        $this->writeLevel('python', 'level-01-basics', order: 1);
        $this->write('python/level-01-basics/questions.yaml', <<<'YAML'
            - id: python-l1-q01
              type: write_code
              prompt: Tambahkan 25 ke coins.
              code: |
                coins = 100
              answer: "125"
              solution: |
                coins = 100
                print(coins + 25)
              check:
                replace:
                  "coins = 100": "coins = 37"
              explanation: >-
                coins + 25 memakai nilai coins.
              xp: 15
            YAML);

        $this->expectException(ContentException::class);
        $this->expectExceptionMessage('field `check.answer`');

        $this->repository('python')->languages();
    }

    public function test_write_code_question_without_a_solution_is_rejected(): void
    {
        $this->writeLevel('python', 'level-01-basics', order: 1);
        $this->write('python/level-01-basics/questions.yaml', <<<'YAML'
            - id: python-l1-q01
              type: write_code
              prompt: Tampilkan Halo.
              answer: "Halo"
              explanation: >-
                print() menampilkan teks.
              xp: 15
            YAML);

        $this->expectException(ContentException::class);
        $this->expectExceptionMessage('field `solution`');

        $this->repository('python')->languages();
    }

    public function test_invalid_yaml_throws_a_content_exception_naming_the_file(): void
    {
        $this->write('python/level-01-basics/level.yaml', "id: [not closed\n");

        $this->expectException(ContentException::class);
        $this->expectExceptionMessage('content/python/level-01-basics/level.yaml');

        $this->repository('python')->languages();
    }

    public function test_unquoted_answer_is_rejected(): void
    {
        $this->writeLevel('python', 'level-01-basics', order: 1);
        $this->write('python/level-01-basics/questions.yaml', <<<'YAML'
            - id: python-l1-q01
              type: predict_output
              prompt: Apa outputnya?
              answer: 10
              explanation: >-
                Sepuluh.
              xp: 10
            YAML);

        $this->expectException(ContentException::class);
        $this->expectExceptionMessage('field `answer`');

        $this->repository('python')->languages();
    }

    public function test_unknown_question_type_is_rejected(): void
    {
        $this->writeLevel('python', 'level-01-basics', order: 1);
        $this->write('python/level-01-basics/questions.yaml', <<<'YAML'
            - id: python-l1-q01
              type: true_false
              prompt: Benar atau salah?
              answer: "benar"
              explanation: >-
                Benar.
              xp: 5
            YAML);

        $this->expectException(ContentException::class);
        $this->expectExceptionMessage('field `type`');

        $this->repository('python')->languages();
    }

    public function test_lesson_without_front_matter_is_rejected(): void
    {
        $this->writeLevel('python', 'level-01-basics', order: 1);
        $this->write('python/level-01-basics/lessons/01-intro.md', "## Tanpa front matter\n");

        $this->expectException(ContentException::class);
        $this->expectExceptionMessage('front matter');

        $this->repository('python')->languages();
    }

    public function test_lesson_body_is_the_markdown_after_the_front_matter(): void
    {
        $this->writeLevel('python', 'level-01-basics', order: 1);
        $this->write('python/level-01-basics/lessons/01-intro.md', $this->lesson('python-l1-intro', 'Pengenalan', order: 1, xp: 20));

        $lesson = $this->repository('python')->languages()['python']->firstLevel()->lessons[0];

        $this->assertSame('## Coba ini', $lesson->body);
    }

    public function test_lesson_without_content_is_rejected(): void
    {
        $this->writeLevel('python', 'level-01-basics', order: 1);
        $this->write('python/level-01-basics/lessons/01-intro.md', "---\nid: python-l1-intro\ntitle: Pengenalan\norder: 1\nxp: 20\n---\n\n");

        $this->expectException(ContentException::class);
        $this->expectExceptionMessage('no content after the front matter');

        $this->repository('python')->languages();
    }

    public function test_level_without_description_is_rejected(): void
    {
        $this->write('python/level-01-basics/level.yaml', "id: python-l1\ntitle: Dasar\norder: 1\nunlock:\n  min_score: 70\n");

        $this->expectException(ContentException::class);
        $this->expectExceptionMessage('field `description`');

        $this->repository('python')->languages();
    }

    public function test_level_without_unlock_score_is_rejected(): void
    {
        $this->write('python/level-01-basics/level.yaml', "id: python-l1\ntitle: Dasar\norder: 1\ndescription: Deskripsi.\n");

        $this->expectException(ContentException::class);
        $this->expectExceptionMessage('field `unlock.min_score`');

        $this->repository('python')->languages();
    }

    private function repository(string ...$languages): ContentRepository
    {
        $config = [];

        foreach ($languages as $key) {
            $config[$key] = ['name' => ucfirst($key), 'tagline' => "Belajar {$key}.", 'file' => "main.{$key}"];
        }

        return new ContentRepository($this->root, $config);
    }

    private function writeLevel(string $language, string $folder, int $order, ?string $id = null): void
    {
        $id ??= "{$language}-l{$order}";

        $this->write("{$language}/{$folder}/level.yaml", <<<YAML
            id: {$id}
            title: Dasar Pemrograman
            order: {$order}
            description: Deskripsi level.
            unlock:
              min_score: 70
            YAML);
    }

    private function lesson(string $id, string $title, int $order, int $xp): string
    {
        return "---\nid: {$id}\ntitle: {$title}\norder: {$order}\nxp: {$xp}\n---\n\n## Coba ini\n";
    }

    private function write(string $path, string $contents): void
    {
        $file = $this->root.'/'.$path;

        if (! is_dir(dirname($file))) {
            mkdir(dirname($file), 0777, true);
        }

        file_put_contents($file, $contents);
    }
}
