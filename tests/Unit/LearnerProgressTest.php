<?php

namespace Tests\Unit;

use App\Content\Language;
use App\Content\Lesson;
use App\Content\Level;
use App\Content\Question;
use App\Content\QuestionType;
use App\Progress\LearnerProgress;
use PHPUnit\Framework\TestCase;

class LearnerProgressTest extends TestCase
{
    public function test_steps_open_one_at_a_time_in_order(): void
    {
        $this->assertSame(['l1-a'], $this->openSteps());
        $this->assertSame(['l1-a', 'l1-b'], $this->openSteps(['python-l1-a']));
        $this->assertSame(['l1-a', 'l1-b', 'l1-practice'], $this->openSteps(['python-l1-a', 'python-l1-b']));
        $this->assertSame(['l1-a', 'l1-b', 'l1-practice', 'l2-a'], $this->openSteps(['python-l1-a', 'python-l1-b'], ['python-l1']));
    }

    public function test_the_next_level_stays_locked_until_the_practice_is_passed(): void
    {
        [$level1, $level2] = $this->language()->levels;
        $progress = new LearnerProgress($this->language(), ['python-l1-a', 'python-l1-b', 'python-l2-a']);

        $this->assertTrue($progress->isPracticeOpen($level1));
        $this->assertFalse($progress->isPracticeDone($level1));
        // Finished before, so it stays open for review.
        $this->assertTrue($progress->isLessonOpen($level2->lessons[0]));
        $this->assertFalse($progress->isLessonOpen($level2->lessons[1]));
    }

    public function test_a_level_opens_with_its_first_step_and_is_done_when_all_its_steps_are(): void
    {
        [$level1, $level2] = $this->language()->levels;

        $fresh = new LearnerProgress($this->language());
        $this->assertTrue($fresh->isLevelOpen($level1));
        $this->assertFalse($fresh->isLevelOpen($level2));
        $this->assertFalse($fresh->isLevelDone($level1));

        $lessonsRead = new LearnerProgress($this->language(), ['python-l1-a', 'python-l1-b']);
        $this->assertFalse($lessonsRead->isLevelDone($level1));
        $this->assertFalse($lessonsRead->isLevelOpen($level2));

        $passed = new LearnerProgress($this->language(), ['python-l1-a', 'python-l1-b'], ['python-l1']);
        $this->assertTrue($passed->isLevelDone($level1));
        $this->assertTrue($passed->isLevelOpen($level2));
        $this->assertFalse($passed->isLevelDone($level2));
    }

    public function test_current_level_holds_the_next_step_and_stays_on_the_last_level_at_the_end(): void
    {
        $language = $this->language();

        $this->assertSame('python-l1', (new LearnerProgress($language))->currentLevel()->id);
        $this->assertSame('python-l1', (new LearnerProgress($language, ['python-l1-a', 'python-l1-b']))->currentLevel()->id);
        $this->assertSame('python-l2', (new LearnerProgress($language, ['python-l1-a', 'python-l1-b'], ['python-l1']))->currentLevel()->id);

        $everything = new LearnerProgress($language, ['python-l1-a', 'python-l1-b', 'python-l2-a', 'python-l2-b'], ['python-l1', 'python-l2']);
        $this->assertSame('python-l2', $everything->currentLevel()->id);
    }

    public function test_unlock_all_opens_every_step_while_done_and_current_level_follow_what_was_finished(): void
    {
        $language = $this->language();
        $level2 = $language->levels[1];
        $progress = new LearnerProgress($language, ['python-l2-a'], [], unlockAll: true);

        $this->assertSame(['l1-a', 'l1-b', 'l1-practice', 'l2-a', 'l2-b', 'l2-practice'], $this->openSteps(unlockAll: true));
        $this->assertTrue($progress->isLevelOpen($level2));
        $this->assertTrue($progress->isLessonDone($level2->lessons[0]));
        $this->assertFalse($progress->isLevelDone($level2));
        $this->assertSame('python-l1', $progress->currentLevel()->id);
    }

    public function test_started_once_any_step_in_the_language_is_done(): void
    {
        $language = $this->language();

        $this->assertFalse((new LearnerProgress($language))->hasStarted());
        // Another language's progress doesn't count.
        $this->assertFalse((new LearnerProgress($language, ['java-l1-a'], ['java-l1']))->hasStarted());
        $this->assertTrue((new LearnerProgress($language, ['python-l1-a']))->hasStarted());
        $this->assertTrue((new LearnerProgress($language, [], ['python-l2']))->hasStarted());
    }

    public function test_counts_what_is_done_in_this_language_only(): void
    {
        $fresh = new LearnerProgress($this->language());

        $this->assertSame([0, 0, 0, 6], [$fresh->lessonsDone(), $fresh->practicesDone(), $fresh->levelsDone(), $fresh->stepCount()]);

        $progress = new LearnerProgress($this->language(), ['python-l1-a', 'python-l1-b', 'python-l2-a', 'java-l1-a'], ['python-l1', 'java-l1']);

        $this->assertSame([3, 1, 1, 6], [$progress->lessonsDone(), $progress->practicesDone(), $progress->levelsDone(), $progress->stepCount()]);
    }

    /**
     * @param  list<string>  $lessons
     * @param  list<string>  $practices
     * @return list<string>
     */
    private function openSteps(array $lessons = [], array $practices = [], bool $unlockAll = false): array
    {
        $language = $this->language();
        $progress = new LearnerProgress($language, $lessons, $practices, $unlockAll);
        $open = [];

        foreach ($language->levels as $level) {
            foreach ($level->lessons as $lesson) {
                if ($progress->isLessonOpen($lesson)) {
                    $open[] = substr($lesson->id, strlen('python-'));
                }
            }

            if ($progress->isPracticeOpen($level)) {
                $open[] = substr($level->id, strlen('python-')).'-practice';
            }
        }

        return $open;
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
            lessons: [
                new Lesson("python-l{$order}-a", 'Pengenalan', 1, 20, '## Coba ini'),
                new Lesson("python-l{$order}-b", 'Variabel', 2, 20, '## Coba ini'),
            ],
            questions: [
                new Question("python-l{$order}-q1", 'python', QuestionType::PredictOutput, 'Apa outputnya?', '1', 'Karena.', 10),
            ],
        );
    }
}
