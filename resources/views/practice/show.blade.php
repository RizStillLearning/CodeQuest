{{-- Data comes from PracticeController@show. $attempt is the saved App\Models\Answer, or null until the question is answered; $questions and $answered feed the question numbers; $xpEarned is set right after an answer earned new XP; $run (output, error, matches: true, false, or null when it read other input than the sample) is set right after a write_code program was run. --}}
@extends('layouts.app')

@section('title', 'Latihan soal · CodeQuest')

@section('content')
    <section class="cq-page cq-study">
        <div class="container cq-study-container cq-practice-container">
            @include('partials.level-header', ['language' => $language, 'level' => $level, 'label' => $progressLabel, 'progress' => $progress])

            <article class="cq-study-card" aria-labelledby="cq-question-prompt">
                <span class="cq-chip mb-3">
                    <i class="pixelart-icons-font-{{ $question->type->icon() }}" aria-hidden="true"></i> {{ $question->type->label() }}
                </span>

                @if ($question->scenario)
                    <p class="cq-question-scenario">{!! nl2br(e($question->scenario)) !!}</p>
                @endif

                <h1 class="cq-study-title" id="cq-question-prompt">{{ $question->prompt }}</h1>

                @if ($question->type->expectsProgram())
                    @if ($question->input !== null)
                        <p class="cq-answer-label">Contoh input</p>
                        <pre class="cq-answer cq-sample-input">{{ $question->input }}</pre>
                    @endif
                    <p class="cq-answer-label">Output yang diharapkan</p>
                    <pre class="cq-answer cq-expected-output">{{ $question->answer }}</pre>
                @elseif ($question->code)
                    @include('partials.code-block', ['code' => $question->code, 'fileName' => $language->fileName, 'input' => $question->input])
                @endif

                @if ($attempt === null)
                    <form method="POST" action="{{ route('practice.answer', [$language->key, $level->order, $number]) }}" data-submit-once novalidate>
                        @csrf

                        @if ($question->type->expectsProgram())
                            @if ($question->check?->input !== null)
                                <p class="cq-editor-hint">Saat dikirim, programmu dijalankan dengan contoh input dan juga dengan input lain. Jadi jangan langsung menulis outputnya, tetapi buat kodemu menghitungnya dari input yang dibaca.</p>
                            @elseif ($question->check)
                                <p class="cq-editor-hint">Saat dikirim, programmu juga dijalankan dengan nilai yang berbeda dari soal. Jadi jangan langsung menulis outputnya, tetapi buat kodemu yang menghasilkannya.</p>
                            @endif
                            {{-- No autocomplete="off": it would stop browsers from bringing the code back after a reload. --}}
                            <figure class="cq-code cq-editor" id="cq-editor">
                                <figcaption class="cq-code-bar">
                                    <span class="cq-code-dots" aria-hidden="true"><span></span><span></span><span></span></span>
                                    <label class="cq-code-file" for="answer">{{ $language->fileName }}</label>
                                    @if ($question->code)
                                        {{-- Shown by code-editor.js, which puts data-code back in the editor. --}}
                                        <button type="button" class="cq-code-reset" data-code-reset="answer" data-code="{{ $question->code }}"
                                                data-confirm="Kembalikan editor ke kode awal soal? Kode yang sudah kamu tulis akan hilang." hidden>
                                            <i class="pixelart-icons-font-undo" aria-hidden="true"></i> Reset kode
                                        </button>
                                    @endif
                                </figcaption>
                                <textarea id="answer" name="answer" rows="{{ max(8, substr_count(trim(old('answer', $question->code ?? '')), "\n") + 4) }}"
                                          @class(['cq-editor-input', 'is-invalid' => $errors->has('answer')])
                                          autocapitalize="off" spellcheck="false" wrap="off" data-tab-indent data-code-editor="{{ $language->key }}"
                                          data-code-labels="{{ json_encode(['keyword' => 'kata kunci', 'value' => 'nilai', 'function' => 'fungsi', 'method' => 'method', 'type' => 'tipe', 'special' => 'nama khusus', 'error' => 'error', 'library' => 'pustaka', 'yours' => 'dari kodemu']) }}"
                                          aria-describedby="cq-editor-hint @error('answer') answer-error @enderror">{{ old('answer', $question->code) }}</textarea>
                            </figure>
                            <p class="cq-editor-hint" id="cq-editor-hint">Saat kamu mengetik, editor menyarankan kata yang cocok: pilih dengan panah, pakai dengan Enter atau Tab, atau tutup dengan Esc. Tab maju ke kelipatan 4 spasi berikutnya, Shift+Tab mundur. Untuk keluar dari editor dengan keyboard, tekan Esc lalu Tab.</p>
                        @elseif ($question->type->hasOptions())
                            <fieldset class="cq-choices" @error('answer') aria-describedby="answer-error" @enderror>
                                <legend class="visually-hidden">Pilih jawaban</legend>
                                @foreach ($question->options as $option)
                                    <label class="cq-choice">
                                        <input type="radio" name="answer" value="{{ $option }}" @checked(old('answer') === $option)>
                                        <span>{{ $option }}</span>
                                    </label>
                                @endforeach
                            </fieldset>
                        @else
                            <label class="form-label fw-semibold" for="answer">Jawabanmu</label>
                            @if ($question->expectsMultilineAnswer())
                                <textarea id="answer" name="answer" rows="{{ substr_count(trim($question->answer), "\n") + 1 }}"
                                          @class(['form-control', 'cq-input-code', 'is-invalid' => $errors->has('answer')])
                                          autocomplete="off" autocapitalize="off" spellcheck="false"
                                          @error('answer') aria-describedby="answer-error" @enderror>{{ old('answer') }}</textarea>
                            @else
                                <input id="answer" name="answer" type="text" value="{{ old('answer') }}"
                                       @class(['form-control', 'cq-input-code', 'is-invalid' => $errors->has('answer')])
                                       autocomplete="off" autocapitalize="off" spellcheck="false"
                                       @error('answer') aria-describedby="answer-error" @enderror>
                            @endif
                        @endif

                        @error('answer')
                            <p class="invalid-feedback d-block" id="answer-error">{{ $message }}</p>
                        @enderror

                        @if ($question->type->expectsProgram())
                            @if ($question->input !== null)
                                {{-- Only for Jalankan: the answer is always graded with the question's own input. --}}
                                <figure class="cq-code cq-editor cq-console">
                                    <figcaption class="cq-code-bar">
                                        <span class="cq-code-dots" aria-hidden="true"><span></span><span></span><span></span></span>
                                        <label class="cq-code-file" for="input">Input</label>
                                    </figcaption>
                                    <textarea id="input" name="input" rows="{{ substr_count(trim((string) old('input', $question->input)), "\n") + 2 }}"
                                              @class(['cq-editor-input', 'is-invalid' => $errors->has('input')])
                                              autocapitalize="off" spellcheck="false" wrap="off"
                                              aria-describedby="cq-console-hint @error('input') input-error @enderror">{{ old('input', $question->input) }}</textarea>
                                </figure>
                                @error('input')
                                    <p class="invalid-feedback d-block" id="input-error">{{ $message }}</p>
                                @enderror
                                <p class="cq-editor-hint" id="cq-console-hint">Ini yang dibaca programmu saat kamu menekan Jalankan, satu baris untuk setiap input. Ganti isinya untuk mencoba input lain.</p>
                            @endif

                            @if ($run)
                                <div class="cq-run" role="status">
                                    <p class="cq-answer-label">Output kodemu</p>
                                    @include('partials.program-output', ['output' => $run['output'], 'error' => $run['error'], 'correct' => $run['matches']])
                                    @if ($run['matches'] === true)
                                        <p class="cq-run-verdict is-correct">
                                            <i class="pixelart-icons-font-check" aria-hidden="true"></i> Output kodemu sudah sesuai dengan output yang diharapkan. Tekan Kirim jawaban untuk menilainya.
                                        </p>
                                    @elseif ($run['matches'] === false)
                                        <p class="cq-run-verdict is-wrong">
                                            <i class="pixelart-icons-font-close" aria-hidden="true"></i> Output kodemu belum sesuai dengan output yang diharapkan. Bandingkan keduanya, lalu perbaiki kodemu.
                                        </p>
                                    @else
                                        <p class="cq-editor-hint">Input di konsol berbeda dari contoh input, jadi output kodemu tidak dibandingkan dengan output yang diharapkan. Pakai contoh input untuk memeriksanya.</p>
                                    @endif
                                </div>
                            @endif

                            <div class="cq-editor-actions">
                                <button type="submit" class="btn btn-ghost btn-lg" formaction="{{ route('practice.run', [$language->key, $level->order, $number]) }}" data-loading-text="Menjalankan…">
                                    <i class="pixelart-icons-font-play" aria-hidden="true"></i> Jalankan
                                </button>
                                <button type="submit" class="btn btn-primary btn-lg" data-loading-text="Memeriksa…">Kirim jawaban</button>
                            </div>
                            <p class="cq-editor-hint">Tekan Jalankan untuk melihat output kodemu. Jawabanmu baru dinilai saat kamu menekan Kirim jawaban.</p>
                        @else
                            <button type="submit" class="btn btn-primary btn-lg mt-3" data-loading-text="Memeriksa…">Cek jawaban</button>
                        @endif
                    </form>
                @else
                    @if ($question->type->expectsProgram())
                        <p class="cq-answer-label">Kodemu</p>
                        @include('partials.code-block', ['code' => $attempt->answer, 'fileName' => $language->fileName])
                        <p class="cq-answer-label">Output kodemu</p>
                        @include('partials.program-output', ['output' => $attempt->output, 'error' => $attempt->error, 'correct' => $attempt->correct || $attempt->failedCheck()])
                        @if ($attempt->failedCheck() && $question->check->input !== null)
                            <p class="cq-answer-label">Input lain</p>
                            <pre class="cq-answer cq-sample-input">{{ $question->check->input }}</pre>
                            <p class="cq-answer-label">Output kodemu dengan input lain</p>
                            @include('partials.program-output', ['output' => $attempt->check_output, 'error' => $attempt->check_error, 'correct' => false])
                            <p class="cq-answer-label">Output yang diharapkan dengan input lain</p>
                            <pre class="cq-answer is-correct">{{ $question->check->answer }}</pre>
                        @elseif ($attempt->failedCheck())
                            <p class="cq-answer-label">Output kodemu dengan nilai lain</p>
                            @include('partials.program-output', ['output' => $attempt->check_output, 'error' => $attempt->check_error, 'correct' => false])
                            <p class="cq-answer-label">Output yang diharapkan dengan nilai lain</p>
                            <pre class="cq-answer is-correct">{{ $question->check->answer }}</pre>
                        @elseif (! $attempt->correct)
                            <p class="cq-answer-label">Output yang diharapkan</p>
                            <pre class="cq-answer is-correct">{{ $question->answer }}</pre>
                        @endif
                    @elseif ($question->type->hasOptions())
                        <ul class="cq-choices">
                            @foreach ($question->options as $option)
                                <li @class([
                                    'cq-choice',
                                    'is-correct' => $option === $question->answer,
                                    'is-wrong' => $option === $attempt->answer && ! $attempt->correct,
                                ])>
                                    <span>{{ $option }}</span>
                                    @if ($option === $attempt->answer)
                                        <span class="cq-choice-tag">Jawabanmu</span>
                                    @endif
                                </li>
                            @endforeach
                        </ul>
                    @else
                        <p class="cq-answer-label">Jawabanmu</p>
                        <pre @class(['cq-answer', 'is-correct' => $attempt->correct, 'is-wrong' => ! $attempt->correct])>{{ $attempt->answer }}</pre>
                        @unless ($attempt->correct)
                            <p class="cq-answer-label">Jawaban yang benar</p>
                            <pre class="cq-answer is-correct">{{ $question->answer }}</pre>
                        @endunless
                    @endif

                    <div @class(['cq-feedback', 'is-correct' => $attempt->correct, 'is-wrong' => ! $attempt->correct]) tabindex="-1" data-autofocus>
                        <p class="cq-feedback-title">
                            @if ($attempt->correct)
                                <i class="pixelart-icons-font-check" aria-hidden="true"></i> Tepat sekali!
                            @else
                                <i class="pixelart-icons-font-close" aria-hidden="true"></i> Belum tepat.
                            @endif
                        </p>
                        @if ($attempt->failedCheck() && $question->check->input !== null)
                            <p>Outputmu sudah benar untuk contoh input, tetapi belum benar saat programmu membaca input lain di atas. Jangan langsung menulis outputnya, tetapi buat kodemu menghitungnya dari input yang dibaca.</p>
                        @elseif ($attempt->failedCheck())
                            <p>Outputmu sudah benar untuk nilai di soal, tetapi belum benar saat programmu dijalankan lagi dengan <code>{{ implode(', ', $question->check->replace) }}</code>. Jangan langsung menulis outputnya, tetapi buat kodemu yang menghasilkannya.</p>
                        @endif
                        <p class="mb-0">{{ $question->explanation }}</p>
                        @if ($xpEarned)
                            <p class="cq-xp-earned mt-3 mb-0">
                                <i class="pixelart-icons-font-zap" aria-hidden="true"></i> +{{ $xpEarned }} XP
                            </p>
                        @elseif ($attempt->correct)
                            <p class="cq-xp-note">XP soal ini sudah pernah kamu dapatkan.</p>
                        @endif
                    </div>

                    @if ($question->type->expectsProgram())
                        <p class="cq-answer-label mt-4">Contoh jawaban</p>
                        @include('partials.code-block', ['code' => $question->solution, 'fileName' => $language->fileName])
                    @endif

                    <div class="cq-study-nav">
                        <a href="{{ $nextUrl }}" class="btn btn-primary btn-lg ms-auto">
                            {{ $nextLabel }} <i class="pixelart-icons-font-arrow-right" aria-hidden="true"></i>
                        </a>
                    </div>
                @endif
            </article>

            @include('partials.question-numbers', ['questions' => $questions, 'current' => $number, 'answered' => $answered])
        </div>
    </section>
@endsection
