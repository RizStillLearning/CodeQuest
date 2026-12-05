<?php

namespace App\Piston;

use Illuminate\Http\Client\ConnectionException;
use Illuminate\Http\Client\PendingRequest;
use Illuminate\Http\Client\RequestException;
use Illuminate\Support\Facades\Http;

/**
 * Runs a learner's program on a self-hosted Piston server (config/services.php) and
 * reports what it printed. Piston runs each program in its own sandbox, so the code
 * never runs on the web server.
 */
class Piston
{
    // Piston's own default; learners' programs are small, so a slower one is a mistake.
    private const RUN_SECONDS = 3;

    // Piston runs a Java file the way `java Main.java` does, starting from its first class,
    // so a class written above Main hides main and Java reports this in English.
    private const JAVA_FIRST_CLASS_WITHOUT_MAIN = "/^error: can't find main\\(String\\[\\]\\) method in class: (\\w+)$/";

    /**
     * @param  string  $language  language key from config/codequest.php, e.g. "python"
     * @param  string  $input  what the program reads, as if typed on the keyboard
     *
     * @throws PistonUnavailable when the server can't be reached or can't run the code
     */
    public function run(string $language, string $code, string $input = ''): Run
    {
        $token = config('services.piston.token');

        try {
            $result = Http::baseUrl(config('services.piston.url'))
                ->when($token, fn (PendingRequest $request) => $request->withToken($token))
                ->connectTimeout(3)
                // Room for compiling Java or C before the program itself runs.
                ->timeout(20)
                ->acceptJson()
                ->post('execute', [
                    'language' => config("codequest.languages.{$language}.piston"),
                    'version' => '*',
                    'files' => [['name' => config("codequest.languages.{$language}.file"), 'content' => $code]],
                    // Browsers send a textarea's lines with \r\n, and a program reading a line would keep the \r.
                    'stdin' => str_replace("\r\n", "\n", $input),
                    'run_timeout' => self::RUN_SECONDS * 1000,
                ])
                ->throw()
                ->json();
        } catch (ConnectionException|RequestException $e) {
            throw new PistonUnavailable("Piston could not run {$language} code: {$e->getMessage()}", previous: $e);
        }

        // Only compiled languages (Java, C) have a compile stage.
        if (isset($result['compile']) && ($error = $this->problem($result['compile'])) !== null) {
            return new Run('', $error);
        }

        return new Run($result['run']['stdout'], $this->problem($result['run']));
    }

    /**
     * What went wrong in one stage (compile or run), in words a learner can act on.
     *
     * @param  array{status: ?string, stderr: string, code: ?int, signal: ?string, message: ?string}  $stage
     */
    private function problem(array $stage): ?string
    {
        $stderr = trim($stage['stderr']);

        return match ($stage['status']) {
            null => null,
            'TO' => 'Programmu dihentikan karena berjalan lebih dari '.self::RUN_SECONDS.' detik. Mungkin ada perulangan yang tidak pernah berhenti.',
            'OL', 'EL' => 'Programmu dihentikan karena menampilkan terlalu banyak teks.',
            'SG' => $stderr ?: "Programmu berhenti tiba-tiba ({$stage['signal']}).",
            'XX' => throw new PistonUnavailable("Piston internal error: {$stage['message']}"),
            default => preg_match(self::JAVA_FIRST_CLASS_WITHOUT_MAIN, $stderr, $class)
                ? "Java memulai program dari class pertama di file, yaitu {$class[1]}, tetapi class itu tidak punya method main. Tulis public class Main, yang berisi main, paling atas, lalu class lainnya di bawahnya."
                : ($stderr ?: "Programmu berhenti dengan kode {$stage['code']}."),
        };
    }
}
