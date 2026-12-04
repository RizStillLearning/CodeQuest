<?php

namespace App\Content;

/**
 * A second run of a write_code answer with other starting values. A program that
 * prints the expected output directly, instead of computing it from the variables
 * it was given, prints the same thing again and fails.
 */
final readonly class Check
{
    /**
     * @param  array<string, string>  $replace  text from the starter code => what it becomes in this run, e.g. "coins = 100" => "coins = 37"
     * @param  string  $answer  what a correct program prints after the replacements
     */
    public function __construct(
        public array $replace,
        public string $answer,
    ) {}

    /**
     * The given values the learner changed or removed, so the check can't replace them.
     *
     * @return list<string>
     */
    public function missing(string $program): array
    {
        return array_values(array_filter(array_keys($this->replace), fn (string $given) => ! str_contains($program, $given)));
    }

    public function program(string $program): string
    {
        return strtr($program, $this->replace);
    }
}
