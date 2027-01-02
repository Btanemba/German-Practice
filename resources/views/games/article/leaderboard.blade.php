@include('layouts.nav', ['publicHeader' => true, 'gamePage' => true])
@include('components.public-header')

<div class="super_container game-page">
    <main class="container game-shell">
        <a class="game-back-link" href="{{ route('games.index') }}">&larr; Back to games</a>
        <header class="game-page-heading"><p class="game-eyebrow">Article Challenge</p><h1>Leaderboard</h1></header>

        @foreach(['Weekly' => $weekly, 'Monthly' => $monthly, 'Overall' => $overall] as $title => $entries)
            <section class="leaderboard-section">
                <h2>{{ $title }}</h2>
                @if($entries->isEmpty())
                    <p class="game-empty-copy">No completed games yet.</p>
                @else
                    <ol>
                        @foreach($entries as $index => $entry)
                            <li><span class="leaderboard-rank">{{ $index + 1 }}</span><span class="leaderboard-name">{{ $entry->user?->name ?? 'Sprachraum learner' }}</span><strong>{{ $entry->total_xp }} XP</strong><small>{{ $entry->games }} games · best {{ $entry->best_score }}</small></li>
                        @endforeach
                    </ol>
                @endif
            </section>
        @endforeach
    </main>
    @include('layouts.footer')
</div>
