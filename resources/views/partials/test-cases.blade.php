{{-- @include('partials.test-cases', ['tests' => $tests]) — how a program did in each test case, from App\ViewModels\TestCases::results(). --}}
<ol class="cq-tests">
    @foreach ($tests as $test)
        <li class="cq-test">
            <div class="cq-test-bar">
                <span>{{ $test['name'] }}</span>
                @if ($test['passed'] === true)
                    <span class="cq-test-state is-correct"><i class="pixelart-icons-font-check" aria-hidden="true"></i> Benar</span>
                @elseif ($test['passed'] === false)
                    <span class="cq-test-state is-wrong"><i class="pixelart-icons-font-close" aria-hidden="true"></i> Belum benar</span>
                @else
                    <span class="cq-test-state">Belum diperiksa</span>
                @endif
            </div>

            @if ($test['input'] !== null)
                <p class="cq-answer-label">Input</p>
                <pre class="cq-answer">{{ $test['input'] }}</pre>
            @elseif ($test['replace'])
                <p class="cq-answer-label">Yang diganti di kodemu</p>
                <pre class="cq-answer">@foreach ($test['replace'] as $given => $other){{ $given }} → {{ $other }}{{ $loop->last ? '' : "\n" }}@endforeach</pre>
            @endif

            @if ($test['note'] !== null)
                <p class="cq-test-note">{{ $test['note'] }}</p>
            @else
                <div class="cq-test-outputs">
                    <div>
                        <p class="cq-answer-label">Output kodemu</p>
                        @include('partials.program-output', ['output' => $test['output'], 'error' => null, 'correct' => $test['passed']])
                    </div>
                    <div>
                        <p class="cq-answer-label">Output yang diharapkan</p>
                        <pre class="cq-answer">{{ $test['expected'] }}</pre>
                    </div>
                </div>
                @if ($test['error'] !== null)
                    <p class="cq-answer-label">Pesan error</p>
                    <pre class="cq-program-error">{{ $test['error'] }}</pre>
                @endif
            @endif
        </li>
    @endforeach
</ol>
