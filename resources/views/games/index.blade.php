@include('layouts.nav', ['publicHeader' => true, 'gamePage' => true])
@include('components.public-header')

<div class="super_container game-page">
    <main class="container game-shell">
        <header class="game-page-heading">
            <p class="game-eyebrow">Sprachraum games</p>
            <h1>Learn German by playing</h1>
            <p>Short, focused challenges build vocabulary and confidence.</p>
        </header>

        <section class="game-grid" aria-label="Available games">
            <article class="game-card">
                <div class="game-card-icon" aria-hidden="true">der<br><b>die</b><br>das</div>
                <div class="game-card-content">
                    <div class="game-card-meta"><span>A1-C2</span><span>Vocabulary</span></div>
                    <h2>Der, Die, Das</h2>
                    <p>Choose the correct article and learn each noun in context.</p>
                    <div class="game-card-stats">
                        <div><span>Personal best</span><strong>{{ $bestScore ?? 0 }} XP</strong></div>
                        <div><span>Questions</span><strong>10, 20 or 30</strong></div>
                    </div>
                    <a class="game-primary-button" href="{{ route('games.articles') }}">Play Article Challenge</a>
                </div>
            </article>

            <aside class="game-progress-card">
                <h2>Your progress</h2>
                <dl>
                    <div><dt>Personal best</dt><dd>{{ $bestScore ?? 0 }} points</dd></div>
                    <div><dt>Next goal</dt><dd>{{ max(100 - ($bestScore ?? 0), 0) }} points</dd></div>
                </dl>
                <a href="{{ route('games.articles.history') }}">View game history</a>
                <a href="{{ route('games.articles.leaderboard') }}">Open leaderboard</a>
            </aside>
        </section>
    </main>
    @include('layouts.footer')
</div>
