{{-- Data comes from ForumController@show. --}}
@extends('layouts.app')

@section('title', $discussion->title.' · Forum diskusi · CodeQuest')

@section('content')
    <section class="cq-page" aria-labelledby="cq-discussion-title">
        <div class="container cq-forum">
            <a href="{{ route('forum') }}" class="cq-back-link">
                <i class="pixelart-icons-font-arrow-left" aria-hidden="true"></i> Forum diskusi
            </a>

            <article class="cq-card cq-discussion">
                <span class="cq-chip cq-topic cq-lang-{{ $discussion->topic }}">{{ $topic }}</span>
                <h1 id="cq-discussion-title">{{ $discussion->title }}</h1>
                @include('partials.post-meta', ['author' => $discussion->user, 'time' => $discussion->created_at, 'mine' => $discussion->isAuthoredBy($user)])
                <div class="cq-post-body">{{ $discussion->body }}</div>

                @if ($discussion->isAuthoredBy($user))
                    <form method="POST" action="{{ route('forum.destroy', $discussion) }}" class="cq-post-actions"
                          data-confirm="Hapus diskusi ini beserta semua balasannya?" data-submit-once>
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="btn btn-sm cq-btn-outline" data-loading-text="Menghapus…">
                            <i class="pixelart-icons-font-trash" aria-hidden="true"></i> Hapus diskusi
                        </button>
                    </form>
                @endif
            </article>

            <section class="cq-replies" id="balasan" aria-labelledby="cq-replies-title">
                <h2 id="cq-replies-title">{{ $replies->isEmpty() ? 'Belum ada balasan' : $replies->count().' balasan' }}</h2>

                @if ($replies->isEmpty())
                    <p>{{ $discussion->isAuthoredBy($user) ? 'Pelajar lain akan membalas di sini.' : 'Tahu jawabannya? Bantu jawab di bawah.' }}</p>
                @else
                    <ol class="cq-reply-list">
                        @foreach ($replies as $reply)
                            <li class="cq-reply" id="balasan-{{ $reply->id }}">
                                @include('partials.post-meta', ['author' => $reply->user, 'time' => $reply->created_at, 'mine' => $reply->isAuthoredBy($user)])
                                <div class="cq-post-body">{{ $reply->body }}</div>

                                @if ($reply->isAuthoredBy($user))
                                    <form method="POST" action="{{ route('forum.replies.destroy', [$discussion, $reply]) }}" class="cq-post-actions"
                                          data-confirm="Hapus balasan ini?" data-submit-once>
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn btn-sm cq-btn-outline" data-loading-text="Menghapus…">
                                            <i class="pixelart-icons-font-trash" aria-hidden="true"></i> Hapus
                                        </button>
                                    </form>
                                @endif
                            </li>
                        @endforeach
                    </ol>
                @endif

                <form method="POST" action="{{ route('forum.replies.store', $discussion) }}" class="cq-card cq-reply-form" data-submit-once novalidate>
                    @csrf

                    @include('partials.form-input', [
                        'name' => 'body',
                        'label' => 'Balasanmu',
                        'type' => 'textarea',
                        'rows' => 5,
                        'maxlength' => 5000,
                        'tabIndent' => true,
                        'hint' => 'Tab maju ke kelipatan 4 spasi berikutnya, Shift+Tab mundur. Untuk keluar dari kotak ini dengan keyboard, tekan Esc lalu Tab.',
                    ])

                    <button type="submit" class="btn btn-primary" data-loading-text="Mengirim…">
                        <i class="pixelart-icons-font-message-reply" aria-hidden="true"></i> Kirim balasan
                    </button>
                </form>
            </section>
        </div>
    </section>
@endsection
