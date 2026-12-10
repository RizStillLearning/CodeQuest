<?php

namespace App\Content;

use App\Piston\Run;

final readonly class Question
{
    /**
     * @param  string  $language  language key, e.g. "python"
     * @param  list<string>  $options  choices for multiple_choice and case_study
     * @param  list<string>  $alsoAccept  other correct answers for fill_in
     * @param  ?string  $input  what the user types when the code reads keyboard input; for write_code, what the program reads when it's graded
     * @param  ?string  $solution  a correct program for write_code, whose output is `answer`
     * @param  ?Check  $check  for write_code that reads input or starts with given values: a second run with other ones
     */
    public function __construct(
        public string $id,
        public string $language,
        public QuestionType $type,
        public string $prompt,
        public string $answer,
        public string $explanation,
        public int $xp,
        public ?string $code = null,
        public ?string $scenario = null,
        public array $options = [],
        public array $alsoAccept = [],
        public ?string $input = null,
        public ?string $solution = null,
        public ?Check $check = null,
    ) {}

    /**
     * Every answer that counts as correct. Compare after trimming whitespace
     * at the start and end (see content/README.md).
     *
     * @return list<string>
     */
    public function acceptedAnswers(): array
    {
        return [$this->answer, ...$this->alsoAccept];
    }

    /**
     * Server-side check for practice answers, and for what a write_code program
     * printed. Same rule as content/README.md: compare after trimming the start and
     * end, and the end of every line; line endings don't matter.
     */
    public function isCorrect(string $answer): bool
    {
        foreach ($this->acceptedAnswers() as $accepted) {
            if (self::normalize($accepted) === self::normalize($answer)) {
                return true;
            }
        }

        return false;
    }

    /**
     * Whether a write_code program, run with the question's input, printed `answer`
     * without hitting an error.
     */
    public function passes(Run $run): bool
    {
        return $run->error === null && $this->isCorrect($run->output);
    }

    /**
     * Whether it printed the check's answer in the check run, compared like passes().
     */
    public function passesCheck(Run $run): bool
    {
        return $run->error === null && self::normalize($this->check->answer) === self::normalize($run->output);
    }

    /**
     * Whether a write_code run read the question's own input, so what it printed can be
     * compared with `answer`. A question without input reads nothing, so every run can be.
     */
    public function isSampleInput(?string $input): bool
    {
        return $this->input === null || self::normalize($this->input) === self::normalize($input ?? '');
    }

    // Spaces at the end of a line can't be seen, so they never make an answer wrong.
    private static function normalize(string $text): string
    {
        return trim(preg_replace('/[ \t]+$/m', '', str_replace("\r\n", "\n", $text)));
    }

    public function expectsMultilineAnswer(): bool
    {
        return str_contains(trim($this->answer), "\n");
    }
}
