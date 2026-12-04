{{-- @include('partials.program-output', ['output' => $output, 'error' => $error, 'correct' => null]) — what a learner's program printed and the error it hit ($error may be null); $correct (true, false, or null before grading) colors the output. --}}
<pre @class(['cq-answer', 'is-correct' => $correct === true, 'is-wrong' => $correct === false])>{{ $output === '' ? 'Tidak ada output.' : $output }}</pre>
@if ($error !== null)
    <p class="cq-answer-label">Pesan error</p>
    <pre class="cq-program-error">{{ $error }}</pre>
@endif
