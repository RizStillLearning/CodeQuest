<?php

namespace App\Content;

/**
 * A second run of a write_code answer with other values: other input for a program
 * that reads input, or other starting values in place of those given in the starter
 * code. A program that prints the expected output directly, instead of computing it,
 * prints the same thing again and fails.
 */
final readonly class Check
{
    /**
     * @param  array<string, string>  $replace  text from the starter code => what it becomes in this run, e.g. "coins = 100" => "coins = 37"; empty when the check gives other input
     * @param  string  $answer  what a correct program prints in this run
     * @param  ?string  $input  what the program reads in this run, in place of the question's input
     */
    public function __construct(
        public array $replace,
        public string $answer,
        public ?string $input = null,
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
