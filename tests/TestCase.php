<?php

namespace Tests;

use App\Content\ContentRepository;
use App\Content\Level;
use Illuminate\Foundation\Testing\TestCase as BaseTestCase;
use Illuminate\Http\Client\Request;
use Illuminate\Support\Facades\Http;

abstract class TestCase extends BaseTestCase
{
    protected function setUp(): void
    {
        parent::setUp();

        // Tests never reach a real Piston server; a test that runs code fakes it.
        Http::preventStrayRequests();
    }

    /**
     * Opens every lesson of a level in the real content/, which completes them.
     */
    protected function readLessons(string $language, int $level): void
    {
        foreach ($this->contentLevel($language, $level)->lessons as $lesson) {
            $this->get("/belajar/{$language}/{$level}/pelajaran/{$lesson->order}")->assertOk();
        }
    }

    /**
     * Answers every practice question of a level in the real content/: the first
     * $correct of them right (all when null) and the rest wrong. A write_code
     * question is answered with its solution, run by fakePiston(), and answered wrong
     * with its starter code, which keeps the given values its check needs.
     */
    protected function answerQuestions(string $language, int $level, ?int $correct = null): void
    {
        $this->fakePiston();

        foreach ($this->contentLevel($language, $level)->questions as $index => $question) {
            $answer = match (true) {
                $correct === null || $index < $correct => $question->solution ?? $question->answer,
                $question->type->hasOptions() => current(array_diff($question->options, [$question->answer])),
                $question->type->expectsProgram() => $question->code,
                default => 'jawaban salah',
            };
            $url = "/belajar/{$language}/{$level}/latihan/".($index + 1);

            $this->post($url, ['answer' => $answer])->assertRedirect(url($url));
        }
    }

    /**
     * Stands in for the Piston server: each write_code solution in the real content/
     * prints its question's answer when it reads the question's input, or its check's
     * answer with the check's input or replaced starting values, and any other program
     * or input prints nothing. Programs are trimmed, as TrimStrings does to the submitted code.
     */
    protected function fakePiston(): void
    {
        $run = fn (string $program, ?string $input) => trim($program)."\0".$input;
        $outputs = [];

        foreach (app(ContentRepository::class)->languages() as $language) {
            foreach ($language->levels as $level) {
                foreach ($level->questions as $question) {
                    if ($question->solution !== null) {
                        $outputs[$run($question->solution, $question->input)] = $question->answer;
                    }

                    if ($question->check !== null) {
                        $outputs[$run($question->check->program($question->solution), $question->check->input)] = $question->check->answer;
                    }
                }
            }
        }

        Http::fake(fn (Request $request) => Http::response([
            'run' => $this->pistonStage($outputs[$run($request['files'][0]['content'], $request['stdin'])] ?? ''),
        ]));
    }

    /**
     * One stage (compile or run) of a Piston response. A $status means it failed:
     * RE (runtime error), TO (timeout), SG (signal), OL (too much output), XX (Piston's own error).
     */
    protected function pistonStage(string $stdout, ?string $status = null, string $stderr = ''): array
    {
        return [
            'stdout' => $stdout,
            'stderr' => $stderr,
            'output' => $stdout.$stderr,
            'code' => $status === null ? 0 : 1,
            'signal' => $status === 'SG' ? 'SIGSEGV' : null,
            'message' => null,
            'status' => $status,
        ];
    }

    private function contentLevel(string $language, int $level): Level
    {
        return app(ContentRepository::class)->languages()[$language]->level($level);
    }
}
