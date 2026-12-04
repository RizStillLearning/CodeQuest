<?php

namespace App\Piston;

/**
 * What a learner's program did: what it printed, and what went wrong, if anything.
 */
final readonly class Run
{
    /**
     * @param  string  $output  what the program printed (stdout)
     * @param  ?string  $error  the compiler or runtime error, or why the program was stopped
     */
    public function __construct(
        public string $output,
        public ?string $error = null,
    ) {}
}
