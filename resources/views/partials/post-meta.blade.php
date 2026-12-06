{{-- @include('partials.post-meta', ['author' => $discussion->user, 'time' => $discussion->created_at, 'mine' => true]) — who wrote a discussion or reply, and when. --}}
<p class="cq-post-meta">
    <span class="cq-avatar" aria-hidden="true">{{ $author->initial() }}</span>
    <span class="cq-post-author">{{ $author->shortName() }}</span>
    @if ($mine)
        <span class="cq-chip cq-chip-xp">Kamu</span>
    @endif
    <span aria-hidden="true">·</span>
    <time datetime="{{ $time->toIso8601String() }}">{{ $time->diffForHumans(['options' => Carbon\CarbonInterface::JUST_NOW]) }}</time>
</p>
