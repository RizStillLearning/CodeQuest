{{-- Data comes from LearnController. The signed-in home: pick a language. --}}
@extends('layouts.app')

@section('title', 'Belajar · CodeQuest')

@section('content')
    <section class="cq-page" aria-labelledby="cq-learn-title">
        <div class="container">
            <div class="cq-section-head">
                <span class="cq-kicker">Halo, {{ $user->firstName() }}!</span>
                <h1 id="cq-learn-title">Pilih bahasamu, ikuti jalurnya</h1>
                <p>Setiap bahasa punya jalur belajarnya sendiri. Level 1 dimulai dari nol, jadi kamu tidak perlu pengalaman coding sebelumnya.</p>
            </div>

            @if ($languages === [])
                @include('partials.content-notice')
            @else
                <div class="cq-lang-grid">
                    @foreach ($languages as $language)
                        <div class="cq-lang-card">
                            @include('partials.language-summary', ['language' => $language])
                            @include('partials.level-summary', ['level' => $progress[$language->key]->currentLevel()])
                            <a href="{{ route('paths.show', $language->key) }}" class="btn btn-primary w-100 mt-auto cq-lang-start">
                                {{ $progress[$language->key]->hasStarted() ? 'Lanjutkan' : 'Mulai' }} belajar {{ $language->name }}
                                <i class="pixelart-icons-font-arrow-right" aria-hidden="true"></i>
                            </a>
                        </div>
                    @endforeach
                </div>
            @endif
        </div>
    </section>
@endsection
