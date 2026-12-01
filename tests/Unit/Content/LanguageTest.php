<?php

namespace Tests\Unit\Content;

use App\Content\Language;
use App\Content\Lesson;
use App\Content\Level;
use App\Content\Question;
use App\Content\QuestionType;
use PHPUnit\Framework\TestCase;

class LanguageTest extends TestCase
{
    public function test_content_ids_list_every_lesson_and_question_in_level_order(): void
    {
        $this->assertSame(
            ['python-l1-a', 'python-l1-q1', 'python-l1-q2', 'python-l2-a', 'python-l2-q1', 'python-l2-q2'],
            $this->language()->contentIds(),
        );
    }

    public function test_total_xp_adds_up_every_level(): void
    {
        // Each level: a 20 XP lesson and questions worth 10 + 5.
        $this->assertSame(70, $this->language()->totalXp());
    }

    private function language(): Language
    {
        return new Language('python', 'Python', 'Mudah dibaca.', 'main.py', [$this->level(1), $this->level(2)]);
    }

    private function level(int $order): Level
    {
        return new Level(
            id: "python-l{$order}",
            title: 'Dasar',
            order: $order,
            description: '',
            minScore: 70,
            lessons: [new Lesson("python-l{$order}-a", 'Pengenalan', 1, 20, '## Coba ini')],
            questions: [
                new Question("python-l{$order}-q1", 'python', QuestionType::PredictOutput, 'Apa outputnya?', '1', 'Karena.', 10),
                new Question("python-l{$order}-q2", 'python', QuestionType::MultipleChoice, 'Pilih.', 'a', 'Karena.', 5, options: ['a', 'b']),
            ],
        );
    }
}
