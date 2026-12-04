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
            ->expectsOutput('ok   python-l1-q15 with coins = 37')
            ->assertSuccessful();
        Http::assertSent(fn (Request $request) => $request['language'] === 'python');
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

    public function test_fails_when_a_solution_prints_something_else_with_the_checks_values(): void
    {
        // python-l1-q15's solution ignores coins = 37 in the check run; every other run is right.
        Http::fake(fn (Request $request) => str_starts_with($request['files'][0]['content'], 'coins = 37')
            ? Http::response(['run' => $this->pistonStage("125\n")])
            : null);
        $this->fakePiston();

        $this->artisan('content:check-solutions', ['language' => 'python'])
            ->expectsOutput('ok   python-l1-q15')
            ->expectsOutput('FAIL python-l1-q15 with coins = 37')
            ->expectsOutput('  printed:  "125\n"')
            ->expectsOutput('  expected: "62"')
            ->assertFailed();
    }
}
