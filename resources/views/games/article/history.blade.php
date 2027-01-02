@include('layouts.nav', ['publicHeader' => true, 'gamePage' => true])
@include('components.public-header')

<div class="super_container game-page">
    <main class="container game-shell">
        <a class="game-back-link" href="{{ route('games.index') }}">&larr; Back to games</a>
        <header class="game-page-heading"><p class="game-eyebrow">Your activity</p><h1>Game history</h1></header>

        @if($sessions->isEmpty())
            <section class="game-empty"><h2>No completed games yet</h2><p>Finish an Article Challenge to see it here.</p><a class="game-primary-button" href="{{ route('games.articles') }}">Start playing</a></section>
        @else
            <div class="history-list">
                @foreach($sessions as $session)
                    @php $accuracy = $session->total_questions ? round(($session->correct_answers / $session->total_questions) * 100) : 0; @endphp
                    <article>
                        <div><span>{{ $session->completed_at?->format('d M Y') }}</span><h2>Article Challenge · {{ $session->level }}</h2><p>{{ $session->category?->name ?? 'All categories' }}</p></div>
                        <div class="history-stat"><span>Accuracy</span><strong>{{ $accuracy }}%</strong></div>
                        <div class="history-stat"><span>XP</span><strong>{{ $session->xp_earned }}</strong></div>
                        <a href="{{ route('games.articles.results', $session) }}">View results</a>
                    </article>
                @endforeach
            </div>
            {{ $sessions->links() }}
        @endif
    </main>
    @include('layouts.footer')
</div>
