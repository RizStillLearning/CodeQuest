{{-- @include('partials.leaderboard-row', ['row' => $row]) — one entry of User::leaderboard() plus 'me' (whether it's the signed-in learner). --}}
<li @class(['cq-rank-row', 'is-top' => $row['rank'] <= 3, 'is-me' => $row['me']])>
    <span class="cq-rank-number">
        @if ($row['rank'] <= 3)
            <i class="pixelart-icons-font-trophy" aria-hidden="true"></i>
        @endif
        <span class="visually-hidden">Peringkat</span> #{{ $row['rank'] }}
    </span>
    <span class="cq-avatar" aria-hidden="true">{{ $row['user']->initial() }}</span>
    <span class="cq-rank-name">
        <span>{{ $row['user']->shortName() }}</span>
        @if ($row['me'])
            <span class="cq-chip cq-chip-xp">Kamu</span>
        @endif
    </span>
    <span class="cq-rank-xp">{{ number_format($row['xp'], 0, ',', '.') }} XP</span>
</li>
