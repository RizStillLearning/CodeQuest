<?php

namespace Tests\Feature;

use Illuminate\Http\Client\Request;
use Illuminate\Support\Facades\Http;
use Tests\TestCase;

class CheckSolutionsTest extends TestCase
{
    public function test_passes_when_every_solution_prints_its_answer(): void
    {
        $this->fakePiston();

        $this->artisan('content:check-solutions', ['language' => 'python'])
            ->expectsOutput('ok   python-l1-q11')
            ->expectsOutput('ok   python-l1-q15')
            ->expectsOutput('ok   python-l1-q15 with input 37')
            ->expectsOutput('ok   python-l1-q16 with input 25 | 30')
            ->expectsOutput('ok   python-l1-q17 with score = 8.5, height = 168')
            ->assertSuccessful();
        Http::assertSent(fn (Request $request) => $request['language'] === 'python');
        Http::assertSent(fn (Request $request) => $request['stdin'] === "25\n30");
        Http::assertNotSent(fn (Request $request) => $request['language'] !== 'python');
    }

    public function test_fails_and_shows_both_outputs_when_a_solution_prints_something_else(): void
    {
        // python-l1-q11's solution prints the wrong text; every other one is right.
        Http::fake(fn (Request $request) => $request['files'][0]['content'] === "print(\"Halo, CodeQuest!\")\n"
            ? Http::response(['run' => $this->pistonStage("Halo\n")])
            : null);
        $this->fakePiston();

        $this->artisan('content:check-solutions', ['language' => 'python'])
            ->expectsOutput('FAIL python-l1-q11')
            ->expectsOutput('  printed:  "Halo\n"')
            ->expectsOutput('  expected: "Halo, CodeQuest!"')
            ->assertFailed();
    }

    public function test_fails_when_a_solution_prints_something_else_with_the_checks_input(): void
    {
        // python-l1-q15's solution ignores input 37 in the check run; every other run is right.
        Http::fake(fn (Request $request) => str_starts_with($request['files'][0]['content'], 'coins = int(input())') && $request['stdin'] === '37'
            ? Http::response(['run' => $this->pistonStage("125\n")])
            : null);
        $this->fakePiston();

        $this->artisan('content:check-solutions', ['language' => 'python'])
            ->expectsOutput('ok   python-l1-q15')
            ->expectsOutput('FAIL python-l1-q15 with input 37')
            ->expectsOutput('  printed:  "125\n"')
            ->expectsOutput('  expected: "62"')
            ->assertFailed();
    }

    public function test_fails_when_a_solution_prints_something_else_with_the_checks_values(): void
    {
        // python-l1-q17's solution ignores score = 8.5 in the check run; every other run is right.
        Http::fake(fn (Request $request) => str_starts_with($request['files'][0]['content'], 'score = 8.5')
            ? Http::response(['run' => $this->pistonStage("<class 'int'>\n")])
            : null);
        $this->fakePiston();

        $this->artisan('content:check-solutions', ['language' => 'python'])
            ->expectsOutput('ok   python-l1-q17')
            ->expectsOutput('FAIL python-l1-q17 with score = 8.5, height = 168')
            ->assertFailed();
    }
}
