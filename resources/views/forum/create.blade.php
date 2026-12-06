{{-- Data comes from ForumController@create. --}}
@extends('layouts.app')

@section('title', 'Mulai diskusi · CodeQuest')

@section('content')
    <section class="cq-page" aria-labelledby="cq-new-discussion-title">
        <div class="container cq-forum">
            <a href="{{ route('forum') }}" class="cq-back-link">
                <i class="pixelart-icons-font-arrow-left" aria-hidden="true"></i> Forum diskusi
            </a>

            <div class="cq-section-head">
                <span class="cq-kicker">Diskusi baru</span>
                <h1 id="cq-new-discussion-title">Mulai diskusi</h1>
                <p>Sebutkan soal atau materi yang kamu maksud, kode yang sudah kamu coba, dan bagian yang membingungkan.</p>
            </div>

            <div class="cq-card">
                <form method="POST" action="{{ route('forum.store') }}" data-submit-once novalidate>
                    @csrf

                    <div class="cq-field">
                        <label class="form-label" for="field-topic">Topik</label>
                        <select id="field-topic" name="topic" required
                                @class(['form-select', 'is-invalid' => $errors->has('topic')])
                                @error('topic') aria-invalid="true" aria-describedby="field-topic-error" @enderror>
                            <option value="" disabled @selected(old('topic') === null)>Pilih topik</option>
                            @foreach ($topics as $key => $name)
                                <option value="{{ $key }}" @selected(old('topic') === $key)>{{ $name }}</option>
                            @endforeach
                        </select>
                        @error('topic')
                            <div class="invalid-feedback d-block" id="field-topic-error">{{ $message }}</div>
                        @enderror
                    </div>

                    @include('partials.form-input', [
                        'name' => 'title',
                        'label' => 'Judul',
                        'maxlength' => 120,
                        'hint' => 'Satu kalimat singkat, misalnya "Kenapa kodeku error di baris 3?"',
                    ])

                    @include('partials.form-input', [
                        'name' => 'body',
                        'label' => 'Isi',
                        'type' => 'textarea',
                        'rows' => 10,
                        'maxlength' => 5000,
                        'tabIndent' => true,
                        'hint' => 'Tempel kodemu di sini kalau ada. Spasi dan baris baru tetap seperti yang kamu ketik. Tab maju ke kelipatan 4 spasi berikutnya, Shift+Tab mundur. Untuk keluar dari kotak ini dengan keyboard, tekan Esc lalu Tab.',
                    ])

                    <button type="submit" class="btn btn-primary" data-loading-text="Mengirim…">
                        <i class="pixelart-icons-font-message" aria-hidden="true"></i> Kirim diskusi
                    </button>
                </form>
            </div>
        </div>
    </section>
@endsection
