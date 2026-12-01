<?php

namespace App\Content;

final readonly class Language
{
    /**
     * @param  string  $key  folder name under content/, e.g. "python"
     * @param  string  $fileName  example file name shown above code, e.g. "main.py"
     * @param  non-empty-list<Level>  $levels  sorted by order
     */
    public function __construct(
        public string $key,
        public string $name,
        public string $tagline,
        public string $fileName,
        public array $levels,
    ) {}

    public function firstLevel(): Level
    {
        return $this->levels[0];
    }

    public function level(int $order): ?Level
    {
        foreach ($this->levels as $level) {
            if ($level->order === $order) {
                return $level;
            }
        }

        return null;
    }

    public function levelAfter(Level $level): ?Level
    {
        foreach ($this->levels as $candidate) {
            if ($candidate->order > $level->order) {
                return $candidate;
            }
        }

        return null;
    }

    /**
     * Every lesson and question id in the language, e.g. to pick its XP out of a learner's total.
     *
     * @return list<string>
     */
    public function contentIds(): array
    {
        $ids = [];

        foreach ($this->levels as $level) {
            foreach ($level->lessons as $lesson) {
                $ids[] = $lesson->id;
            }

            array_push($ids, ...$level->questionIds());
        }

        return $ids;
    }

    /**
     * All the XP the language's lessons and questions can give.
     */
    public function totalXp(): int
    {
        return array_sum(array_map(fn (Level $level) => $level->totalXp(), $this->levels));
    }

    /**
     * File extension used as the language badge, e.g. "py".
     */
    public function extension(): string
    {
        return pathinfo($this->fileName, PATHINFO_EXTENSION);
    }
}
