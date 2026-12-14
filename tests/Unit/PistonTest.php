<?php

namespace Tests\Unit;

use App\Piston\Piston;
use App\Piston\PistonUnavailable;
use Illuminate\Http\Client\ConnectionException;
use Illuminate\Http\Client\Request;
use Illuminate\Support\Facades\Exceptions;
use Illuminate\Support\Facades\Http;
use Tests\TestCase;

class PistonTest extends TestCase
{
    protected function setUp(): void
    {
        parent::setUp();

        config(['services.piston.url' => 'http://piston.test/api/v2', 'services.piston.fallback_url' => null, 'services.piston.token' => null]);
    }

    public function test_sends_the_code_to_the_server_and_returns_what_it_printed(): void
    {
        Http::fake(['piston.test/*' => Http::response(['run' => $this->pistonStage("Halo\n")])]);

        $run = app(Piston::class)->run('java', 'class Main {}');

        $this->assertSame("Halo\n", $run->output);
        $this->assertNull($run->error);
        Http::assertSent(fn (Request $request) => $request->url() === 'http://piston.test/api/v2/execute'
            && $request['language'] === 'java'
            && $request['files'] === [['name' => 'Main.java', 'content' => 'class Main {}']]
            && $request['stdin'] === ''
            && $request['run_timeout'] === 3000
            && ! $request->hasHeader('Authorization'));
    }

    public function test_sends_the_input_the_program_reads_with_plain_line_breaks(): void
    {
        Http::fake(['piston.test/*' => Http::response(['run' => $this->pistonStage("Halo, Budi!\n")])]);

        app(Piston::class)->run('python', 'print("Halo, " + input() + "!")', "Budi\r\n20");

        Http::assertSent(fn (Request $request) => $request['stdin'] === "Budi\n20");
    }

    public function test_sends_the_token_when_the_server_needs_one(): void
    {
        config(['services.piston.token' => 'rahasia']);
        Http::fake(['piston.test/*' => Http::response(['run' => $this->pistonStage('')])]);

        app(Piston::class)->run('python', 'pass');

        Http::assertSent(fn (Request $request) => $request->hasHeader('Authorization', 'Bearer rahasia'));
    }

    public function test_a_compile_error_is_reported_and_nothing_runs(): void
    {
        Http::fake(['piston.test/*' => Http::response([
            'compile' => $this->pistonStage('', 'RE', "main.c:4: error: expected ';'"),
            'run' => $this->pistonStage(''),
        ])]);

        $run = app(Piston::class)->run('c', 'int main(void) { return 0 }');

        $this->assertSame('', $run->output);
        $this->assertSame("main.c:4: error: expected ';'", $run->error);
    }

    public function test_compiler_warnings_are_not_errors(): void
    {
        Http::fake(['piston.test/*' => Http::response([
            'compile' => $this->pistonStage('', null, 'warning: unused variable'),
            'run' => $this->pistonStage("125\n"),
        ])]);

        $this->assertNull(app(Piston::class)->run('c', '...')->error);
    }

    public function test_a_runtime_error_keeps_what_was_printed_before_it(): void
    {
        Http::fake(['piston.test/*' => Http::response(['run' => $this->pistonStage("Skor:\n", 'RE', 'TypeError: can only concatenate str')])]);

        $run = app(Piston::class)->run('python', 'print("Skor:")');

        $this->assertSame("Skor:\n", $run->output);
        $this->assertSame('TypeError: can only concatenate str', $run->error);
    }

    public function test_a_java_file_that_starts_with_another_class_says_to_put_main_first(): void
    {
        Http::fake(['piston.test/*' => Http::response(['run' => $this->pistonStage('', 'RE', "error: can't find main(String[]) method in class: Player\n")])]);

        $error = app(Piston::class)->run('java', "class Player {}\n\npublic class Main {}")->error;

        $this->assertStringContainsString('class pertama di file, yaitu Player', $error);
        $this->assertStringContainsString('Tulis public class Main, yang berisi main, paling atas', $error);
    }

    public function test_a_program_that_runs_too_long_is_stopped_with_a_message(): void
    {
        Http::fake(['piston.test/*' => Http::response(['run' => $this->pistonStage('', 'TO')])]);

        $this->assertStringContainsString('lebih dari 3 detik', app(Piston::class)->run('python', 'while True: pass')->error);
    }

    public function test_a_crash_without_a_message_names_the_signal(): void
    {
        Http::fake(['piston.test/*' => Http::response(['run' => $this->pistonStage('', 'SG')])]);

        $this->assertSame('Programmu berhenti tiba-tiba (SIGSEGV).', app(Piston::class)->run('c', '...')->error);
    }

    public function test_an_unreachable_server_is_unavailable(): void
    {
        Http::fake(fn () => throw new ConnectionException('Connection refused'));

        $this->expectException(PistonUnavailable::class);

        app(Piston::class)->run('python', 'print(1)');
    }

    public function test_a_server_that_refuses_the_request_is_unavailable(): void
    {
        Http::fake(['piston.test/*' => Http::response(['message' => 'Unauthorized'], 401)]);

        $this->expectException(PistonUnavailable::class);

        app(Piston::class)->run('python', 'print(1)');
    }

    public function test_an_unreachable_main_server_hands_the_run_to_the_fallback_server(): void
    {
        Exceptions::fake();
        config(['services.piston.fallback_url' => 'http://cadangan.test/api/v2', 'services.piston.token' => 'rahasia']);
        Http::fake([
            'piston.test/*' => fn () => throw new ConnectionException('Connection timed out'),
            'cadangan.test/*' => Http::response(['run' => $this->pistonStage("Halo\n")]),
        ]);

        $this->assertSame("Halo\n", app(Piston::class)->run('python', 'print("Halo")')->output);
        Http::assertSent(fn (Request $request) => $request->url() === 'http://cadangan.test/api/v2/execute'
            && $request['files'] === [['name' => 'main.py', 'content' => 'print("Halo")']]
            && $request->hasHeader('Authorization', 'Bearer rahasia'));
        // The outage still shows up in the logs.
        Exceptions::assertReported(PistonUnavailable::class);
    }

    public function test_a_working_main_server_is_used_even_with_a_fallback(): void
    {
        config(['services.piston.fallback_url' => 'http://cadangan.test/api/v2']);
        Http::fake([
            'piston.test/*' => Http::response(['run' => $this->pistonStage("utama\n")]),
            'cadangan.test/*' => Http::response(['run' => $this->pistonStage("cadangan\n")]),
        ]);

        $this->assertSame("utama\n", app(Piston::class)->run('python', 'print(1)')->output);
        Http::assertNotSent(fn (Request $request) => str_starts_with($request->url(), 'http://cadangan.test/'));
    }

    public function test_a_failed_main_server_is_skipped_for_a_minute(): void
    {
        config(['services.piston.fallback_url' => 'http://cadangan.test/api/v2']);
        Http::fake([
            'piston.test/*' => Http::response('Bad Gateway', 502),
            'cadangan.test/*' => Http::response(['run' => $this->pistonStage("1\n")]),
        ]);
        $mainRuns = fn () => Http::recorded(fn (Request $request) => str_starts_with($request->url(), 'http://piston.test/'))->count();

        app(Piston::class)->run('python', 'print(1)');
        app(Piston::class)->run('python', 'print(1)');

        $this->assertSame(1, $mainRuns());

        $this->travel(61)->seconds();
        app(Piston::class)->run('python', 'print(1)');

        $this->assertSame(2, $mainRuns());
    }

    public function test_when_both_servers_are_down_it_is_unavailable(): void
    {
        config(['services.piston.fallback_url' => 'http://cadangan.test/api/v2']);
        Http::fake(fn () => throw new ConnectionException('Connection refused'));

        $this->expectException(PistonUnavailable::class);

        app(Piston::class)->run('python', 'print(1)');
    }

    public function test_an_internal_piston_error_is_unavailable(): void
    {
        Http::fake(['piston.test/*' => Http::response(['run' => $this->pistonStage('', 'XX')])]);

        $this->expectException(PistonUnavailable::class);

        app(Piston::class)->run('python', 'print(1)');
    }
}
