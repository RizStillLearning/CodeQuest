<?php

namespace App\ViewModels;

use App\Content\Question;
use App\Piston\Run;

/**
 * A write_code question's test cases and how a program did in each, shown after
 * Jalankan and after answering: the question's own run first, then its check's.
 */
final class TestCases
{
    /**
     * @param  ?Run  $check  null when the question has no check or it didn't run
     * @return non-empty-list<array{name: string, input: ?string, replace: array<string, string>, expected: string, output: ?string, error: ?string, passed: ?bool, note: ?string}> a test case that didn't run has no output or verdict, but a note saying why
     */
    public static function results(Question $question, string $program, Run $run, ?Run $check): array
    {
        $tests = [[
            'name' => $question->input === null ? 'Test case 1' : 'Test case 1: contoh input',
            'input' => $question->input,
            'replace' => [],
            'expected' => $question->answer,
            'output' => $run->output,
            'error' => $run->error,
            'passed' => $question->passes($run),
            'note' => null,
        ]];

        if ($question->check !== null) {
            $tests[] = [
                'name' => $question->check->input === null ? 'Test case 2: nilai lain' : 'Test case 2: input lain',
                'input' => $question->check->input,
                'replace' => $question->check->replace,
                'expected' => $question->check->answer,
                'output' => $check?->output,
                'error' => $check?->error,
                'passed' => $check === null ? null : $question->passesCheck($check),
                'note' => $check === null ? self::whyNotRun($question, $program, $run) : null,
            ];
        }

        return $tests;
    }

    private static function whyNotRun(Question $question, string $program, Run $run): string
    {
        $changed = $question->check->missing($program);

        return match (true) {
            $run->error !== null => 'Tidak dijalankan karena programmu error di test case 1. Perbaiki dulu error itu.',
            $changed !== [] => 'Tidak dijalankan karena kode yang sudah diberikan berubah: '.implode(', ', $changed).'. Kembalikan seperti semula untuk memeriksanya.',
            // Answers saved before every test case was run and kept.
            default => 'Tidak dijalankan untuk jawaban ini.',
        };
    }
}
