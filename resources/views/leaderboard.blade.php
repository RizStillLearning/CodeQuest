{{-- Data comes from LeaderboardController. --}}
@extends('layouts.app')

@section('title', 'Papan peringkat · CodeQuest')

@section('content')
    <section class="cq-page" aria-labelledby="cq-leaderboard-title">
        <div class="container cq-leaderboard">
            <div class="cq-section-head">
                <span class="cq-kicker">Peringkat</span>
                <h1 id="cq-leaderboard-title">Papan peringkat</h1>
                <p>Kumpulkan XP dari pelajaran dan latihan soal untuk naik peringkat.</p>
            </div>

            <nav class="cq-period-tabs" aria-label="Periode peringkat">
                <a href="{{ route('leaderboard') }}" @class(['is-active' => $weekly]) @if ($weekly) aria-current="true" @endif>Minggu ini</a>
                <a href="{{ route('leaderboard', ['periode' => 'semua']) }}" @class(['is-active' => ! $weekly]) @if (! $weekly) aria-current="true" @endif>Sepanjang waktu</a>
            </nav>

            @if ($top->isEmpty())
                <div class="cq-message">
                    <span class="cq-icon-tile mx-auto" aria-hidden="true"><i class="pixelart-icons-font-trophy"></i></span>
                    <h2>Belum ada XP {{ $weekly ? 'minggu ini' : 'yang terkumpul' }}</h2>
                    <p>Selesaikan satu pelajaran dan jadilah yang pertama di papan peringkat.</p>
                    <a href="{{ route('learn') }}" class="btn btn-primary">
                        Mulai belajar <i class="pixelart-icons-font-arrow-right" aria-hidden="true"></i>
                    </a>
                </div>
            @else
                <p class="cq-rank-summary">{{ $learners }} pelajar mengumpulkan XP {{ $weekly ? 'minggu ini' : 'sejauh ini' }}.</p>

                <ol class="cq-rank-list">
                    @foreach ($top as $row)
                        @include('partials.leaderboard-row', ['row' => $row])
                    @endforeach
                </ol>

                @if ($me && ! $meInTop)
                    <p class="cq-rank-gap" aria-hidden="true">· · ·</p>
                    <ol class="cq-rank-list" aria-label="Posisimu">
                        @include('partials.leaderboard-row', ['row' => $me])
                    </ol>
                @elseif (! $me)
                    <p class="cq-rank-invite">
                        Kamu belum punya XP{{ $weekly ? ' minggu ini' : '' }}.
                        <a href="{{ route('learn') }}">Selesaikan satu pelajaran</a> untuk masuk papan peringkat.
                    </p>
                @endif
            @endif

            @if ($weekly)
                <p class="cq-rank-note">Peringkat minggu ini dimulai ulang setiap Senin.</p>
            @endif
        </div>
    </section>
@endsection
