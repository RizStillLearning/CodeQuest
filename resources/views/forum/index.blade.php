{{-- Data comes from ForumController@index. --}}
@extends('layouts.app')

@section('title', 'Forum diskusi · CodeQuest')

@section('content')
    <section class="cq-page" aria-labelledby="cq-forum-title">
        <div class="container cq-forum">
            <div class="cq-section-head">
                <span class="cq-kicker">Diskusi</span>
                <h1 id="cq-forum-title">Forum diskusi</h1>
                <p>Tanyakan materi atau soal yang membingungkan, dan bantu jawab pertanyaan pelajar lain.</p>
                <a href="{{ route('forum.create') }}" class="btn btn-primary cq-forum-ask">
                    <i class="pixelart-icons-font-plus" aria-hidden="true"></i> Mulai diskusi
                </a>
            </div>

            <nav class="cq-filter-tabs" aria-label="Topik diskusi">
                <a href="{{ route('forum') }}" @class(['is-active' => $topic === null]) @if ($topic === null) aria-current="true" @endif>Semua</a>
                @foreach ($topics as $key => $name)
                    <a href="{{ route('forum', ['topik' => $key]) }}" @class(['is-active' => $topic === $key]) @if ($topic === $key) aria-current="true" @endif>{{ $name }}</a>
                @endforeach
            </nav>

            @if ($discussions->isEmpty())
                <div class="cq-message">
                    <span class="cq-icon-tile mx-auto" aria-hidden="true"><i class="pixelart-icons-font-message"></i></span>
                    <h2>Belum ada diskusi{{ $topic ? ' tentang '.$topics[$topic] : '' }}</h2>
                    <p>Ada materi atau soal yang membingungkan? Jadilah yang pertama bertanya.</p>
                </div>
            @else
                <ol class="cq-discussion-list">
                    @foreach ($discussions as $discussion)
                        <li class="cq-discussion-row">
                            <div class="cq-discussion-row-head">
                                <span class="cq-chip cq-topic cq-lang-{{ $discussion->topic }}">{{ $topics[$discussion->topic] }}</span>
                                <span class="cq-reply-count">
                                    <i class="pixelart-icons-font-message" aria-hidden="true"></i>
                                    {{ $discussion->replies_count > 0 ? $discussion->replies_count.' balasan' : 'Belum dibalas' }}
                                </span>
                            </div>
                            <h2><a href="{{ route('forum.show', $discussion) }}" class="stretched-link">{{ $discussion->title }}</a></h2>
                            @include('partials.post-meta', ['author' => $discussion->user, 'time' => $discussion->created_at, 'mine' => $discussion->isAuthoredBy($user)])
                        </li>
                    @endforeach
                </ol>

                @if ($discussions->hasPages())
                    <nav class="cq-pagination" aria-label="Halaman diskusi">
                        @unless ($discussions->onFirstPage())
                            <a href="{{ $discussions->previousPageUrl() }}" class="btn btn-ghost btn-sm" rel="prev">
                                <i class="pixelart-icons-font-arrow-left" aria-hidden="true"></i> Lebih baru
                            </a>
                        @endunless
                        <span>Halaman {{ $discussions->currentPage() }}</span>
                        @if ($discussions->hasMorePages())
                            <a href="{{ $discussions->nextPageUrl() }}" class="btn btn-ghost btn-sm" rel="next">
                                Lebih lama <i class="pixelart-icons-font-arrow-right" aria-hidden="true"></i>
                            </a>
                        @endif
                    </nav>
                @endif
            @endif
        </div>
    </section>
@endsection
