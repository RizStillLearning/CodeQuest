{{--
    The practice's question numbers, to jump between questions. Each number shows how
    that question was answered in the current run.

    @include('partials.question-numbers', [
        'questions' => $questions,   list of ['number' => 3, 'state' => 'correct', 'wrong' or 'unanswered', 'url' => ...]
        'current' => 3,              number of the question on screen
        'answered' => 8,             how many questions are answered
    ])
--}}
<nav class="cq-question-nav cq-sticky-lg" aria-labelledby="cq-question-nav-title">
    <p class="cq-question-nav-title" id="cq-question-nav-title">Nomor soal</p>
    <ol class="cq-question-numbers">
        @foreach ($questions as $item)
            <li>
                <a href="{{ $item['url'] }}" class="cq-question-number is-{{ $item['state'] }}" @if ($item['number'] === $current) aria-current="page" @endif>
                    <span class="visually-hidden">Soal</span> {{ $item['number'] }}
                    <span class="visually-hidden">
                        @if ($item['state'] === 'correct')
                            (benar)
                        @elseif ($item['state'] === 'wrong')
                            (salah)
                        @else
                            (belum dijawab)
                        @endif
                    </span>
                </a>
            </li>
        @endforeach
    </ol>
    <p class="cq-question-nav-count">{{ $answered }} dari {{ count($questions) }} soal dijawab</p>
    <ul class="cq-legend" aria-label="Keterangan">
        <li><span class="cq-legend-dot is-correct" aria-hidden="true"></span> Benar</li>
        <li><span class="cq-legend-dot is-wrong" aria-hidden="true"></span> Salah</li>
        <li><span class="cq-legend-dot" aria-hidden="true"></span> Belum dijawab</li>
    </ul>
</nav>
