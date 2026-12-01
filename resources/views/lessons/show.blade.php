{{-- Data comes from LessonController. $xpEarned is the lesson's XP when this visit completed it, otherwise null. --}}
@extends('layouts.app')

@section('title', $lesson->title.' · CodeQuest')

@section('content')
    <section class="cq-page cq-study">
        <div class="container cq-study-container">
            @include('partials.level-header', ['language' => $language, 'level' => $level, 'label' => $progressLabel, 'progress' => $progress])

            <article class="cq-study-card" aria-labelledby="cq-lesson-title">
                <h1 class="cq-study-title" id="cq-lesson-title">{{ $lesson->title }}</h1>
                @if ($xpEarned)
                    <p class="cq-xp-earned" role="status">
                        <i class="pixelart-icons-font-zap" aria-hidden="true"></i> Pelajaran selesai! +{{ $xpEarned }} XP
                    </p>
                @endif
                <div class="cq-lesson-body">
                    {!! $body !!}
                </div>
            </article>

            <nav class="cq-study-nav" aria-label="Navigasi pelajaran">
                @if ($previousUrl)
                    <a href="{{ $previousUrl }}" class="btn btn-ghost">
                        <i class="pixelart-icons-font-arrow-left" aria-hidden="true"></i> Sebelumnya
                    </a>
                @endif
                <a href="{{ $nextUrl }}" class="btn btn-primary ms-auto">
                    {{ $nextLabel }} <i class="pixelart-icons-font-arrow-right" aria-hidden="true"></i>
                </a>
            </nav>
        </div>
    </section>
@endsection
