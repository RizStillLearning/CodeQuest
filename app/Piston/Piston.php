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

    /**
     * @param  string  $language  language key from config/codequest.php, e.g. "python"
     *
     * @throws PistonUnavailable when the server can't be reached or can't run the code
     */
    public function run(string $language, string $code): Run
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
        return match ($stage['status']) {
            null => null,
            'TO' => 'Programmu dihentikan karena berjalan lebih dari '.self::RUN_SECONDS.' detik. Mungkin ada perulangan yang tidak pernah berhenti.',
            'OL', 'EL' => 'Programmu dihentikan karena menampilkan terlalu banyak teks.',
            'SG' => trim($stage['stderr']) ?: "Programmu berhenti tiba-tiba ({$stage['signal']}).",
            'XX' => throw new PistonUnavailable("Piston internal error: {$stage['message']}"),
            default => trim($stage['stderr']) ?: "Programmu berhenti dengan kode {$stage['code']}.",
        };
    }
}
