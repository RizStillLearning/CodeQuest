<?php

namespace App\Console\Commands;

use App\Content\ContentRepository;
use App\Piston\Piston;
use Illuminate\Console\Command;

/**
 * Runs every write_code solution in content/ on the Piston server with its question's
 * input and checks that it prints the question's answer, and, for a question with a
 * check, the check's answer with the check's input or replaced starting values, on the
 * same compilers learners use. The test suite can't do this: it never reaches a real
 * Piston server.
 */
class CheckSolutions extends Command
{
    protected $signature = 'content:check-solutions {language? : Only this language, e.g. python}';

    protected $description = 'Run every write_code solution on Piston and compare what it prints with the answer';

    public function handle(ContentRepository $content, Piston $piston): int
    {
        $only = $this->argument('language');
        $failures = 0;

        foreach ($content->languages() as $language) {
            if ($only !== null && $only !== $language->key) {
                continue;
            }

            foreach ($language->levels as $level) {
                foreach ($level->questions as $question) {
                    if (! $question->type->expectsProgram()) {
                        continue;
                    }

                    $run = $piston->run($language->key, $question->solution, $question->input ?? '');
                    $results = [[$question->id, $run, $run->error === null && $question->isCorrect($run->output), $question->answer]];

                    if ($question->check !== null) {
                        $run = $piston->run($language->key, $question->check->program($question->solution), $question->check->input ?? '');
                        $name = "{$question->id} with ".($question->check->input !== null
                            ? 'input '.str_replace("\n", ' | ', $question->check->input)
                            : implode(', ', $question->check->replace));
                        $results[] = [$name, $run, $run->error === null && $question->passesCheck($run->output), $question->check->answer];
                    }

                    foreach ($results as [$name, $run, $passed, $expected]) {
                        if ($passed) {
                            $this->line("ok   {$name}");

                            continue;
                        }

                        $failures++;
                        $this->error("FAIL {$name}");
                        $this->line('  printed:  '.json_encode($run->output, JSON_UNESCAPED_UNICODE));
                        $this->line('  expected: '.json_encode($expected, JSON_UNESCAPED_UNICODE));

                        if ($run->error !== null) {
                            $this->line("  error: {$run->error}");
                        }
                    }
                }
            }
        }

        return $failures === 0 ? self::SUCCESS : self::FAILURE;
    }
}
