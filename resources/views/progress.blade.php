{{-- Data comes from ProgressController. --}}
@extends('layouts.app')

@section('title', 'Progres belajar · CodeQuest')

@section('content')
    <section class="cq-page" aria-labelledby="cq-progress-title">
        <div class="container">
            <div class="cq-section-head">
                <span class="cq-kicker">Progres belajar</span>
                <h1 id="cq-progress-title">Terus naik level, {{ $user->firstName() }}!</h1>
                <p>Semua XP dan langkah yang sudah kamu selesaikan, di satu tempat.</p>
            </div>

            @if ($tracks === [])
                @include('partials.content-notice')
            @else
                <ul class="cq-progress-stats">
                    <li class="cq-progress-stat is-xp">
                        <i class="pixelart-icons-font-zap" aria-hidden="true"></i>
                        <strong>{{ number_format($xp, 0, ',', '.') }}</strong> Total XP
                    </li>
                    <li class="cq-progress-stat">
                        <i class="pixelart-icons-font-book-open" aria-hidden="true"></i>
                        <strong>{{ $lessonsDone }}</strong> Pelajaran selesai
                    </li>
                    <li class="cq-progress-stat">
                        <i class="pixelart-icons-font-circle-question" aria-hidden="true"></i>
                        <strong>{{ $practicesDone }}</strong> Latihan lulus
                    </li>
                    <li class="cq-progress-stat">
                        <i class="pixelart-icons-font-trophy" aria-hidden="true"></i>
                        <strong>{{ $levelsDone }}</strong> Level selesai
                    </li>
                </ul>

                <div class="row g-4 align-items-start">
                    <div class="col-lg-7">
                        <h2 class="cq-progress-heading">Per bahasa</h2>
                        <div class="cq-progress-tracks">
                            @foreach ($tracks as $track)
                                <article class="cq-lang-card" aria-labelledby="cq-track-{{ $track['language']->key }}">
                                    <div class="cq-progress-track-head">
                                        <span class="cq-lang-badge cq-lang-{{ $track['language']->key }}" aria-hidden="true">.{{ $track['language']->extension() }}</span>
                                        <div>
                                            <h3 id="cq-track-{{ $track['language']->key }}">{{ $track['language']->name }}</h3>
                                            <span class="cq-level-header-kicker">Level {{ $track['currentLevel']->order }} · {{ $track['currentLevel']->title }}</span>
                                        </div>
                                    </div>
                                    <div class="cq-level-progress">
                                        <span>{{ $track['stepsDone'] }} dari {{ $track['stepCount'] }} langkah selesai</span>
                                        <div class="progress cq-progress" role="progressbar" aria-label="Progres {{ $track['language']->name }}"
                                             aria-valuenow="{{ $track['percent'] }}" aria-valuemin="0" aria-valuemax="100">
                                            <div class="progress-bar" style="width: {{ $track['percent'] }}%"></div>
                                        </div>
                                    </div>
                                    <ul class="cq-stats">
                                        <li><i class="pixelart-icons-font-trophy" aria-hidden="true"></i> <strong>{{ $track['levelsDone'] }}/{{ $track['levelCount'] }}</strong> level</li>
                                        <li><i class="pixelart-icons-font-zap" aria-hidden="true"></i> <strong>{{ $track['xp'] }}/{{ $track['maxXp'] }}</strong> XP</li>
                                    </ul>
                                    <a href="{{ route('paths.show', $track['language']->key) }}" class="btn btn-primary w-100">
                                        {{ $track['started'] ? 'Lanjutkan' : 'Mulai' }} belajar {{ $track['language']->name }}
                                        <i class="pixelart-icons-font-arrow-right" aria-hidden="true"></i>
                                    </a>
                                </article>
                            @endforeach
                        </div>
                    </div>

                    <div class="col-lg-5">
                        <section class="cq-path-panel mb-4" aria-labelledby="cq-week-title">
                            <h2 class="cq-progress-heading" id="cq-week-title">XP 7 hari terakhir</h2>
                            <p>Aktif {{ $activeDays }} dari 7 hari. Belajar sedikit tiap hari lebih mudah dijaga.</p>
                            <ol class="cq-xp-chart">
                                @foreach ($days as $day)
                                    <li @class(['is-today' => $day['today']])>
                                        <span class="visually-hidden">{{ $day['date'] }}{{ $day['today'] ? ' (hari ini)' : '' }}:</span>
                                        <span class="cq-xp-chart-value">{{ $day['xp'] }}<span class="visually-hidden"> XP</span></span>
                                        <span class="cq-xp-chart-track" aria-hidden="true">
                                            <span class="cq-xp-chart-bar" style="height: {{ $day['percent'] }}%"></span>
                                        </span>
                                        <span class="cq-xp-chart-day" aria-hidden="true">{{ $day['label'] }}</span>
                                    </li>
                                @endforeach
                            </ol>
                        </section>

                        <section class="cq-path-panel" aria-labelledby="cq-review-title">
                            <h2 class="cq-progress-heading" id="cq-review-title">Perlu diulang</h2>
                            @if ($review === [])
                                <p class="mb-0">Belum ada soal yang salah. Mantap!</p>
                            @else
                                <p>Baca lagi penjelasan di soal yang salah, lalu kerjakan ulang soal-soal itu.</p>
                                <ul class="cq-review">
                                    @foreach ($review as $item)
                                        <li @class(['cq-review-item', 'is-wrong' => ! $item['passed']])>
                                            <a href="{{ $item['url'] }}">
                                                <i class="pixelart-icons-font-reload" aria-hidden="true"></i>
                                                <span class="cq-review-number">{{ $item['language']->name }} · Level {{ $item['level']->order }}</span>
                                                <span class="cq-review-prompt">{{ $item['level']->title }}</span>
                                                <span class="cq-review-state">
                                                    {{ $item['wrong'] }} salah
                                                    @unless ($item['passed'])
                                                        <span class="visually-hidden">, latihan belum lulus</span>
                                                    @endunless
                                                </span>
                                            </a>
                                        </li>
                                    @endforeach
                                </ul>
                            @endif
                        </section>
                    </div>
                </div>
            @endif
        </div>
    </section>
@endsection
