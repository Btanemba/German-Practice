@include('layouts.nav', ['publicHeader' => true, 'gamePage' => true])
@include('components.public-header')

<div class="super_container game-page">
    <main class="container game-shell">
        <section class="game-results">
            <header class="game-results-header">
                <p class="game-eyebrow">Round complete</p>
                <h1>{{ $accuracy }}% accuracy</h1>
            </header>

            <div class="result-stats">
                <div><span>Correct</span><strong>{{ $session->correct_answers }}</strong></div>
                <div><span>Incorrect</span><strong>{{ $session->wrong_answers }}</strong></div>
                <div><span>XP earned</span><strong>{{ $session->xp_earned }}</strong></div>
                <div><span>Best streak</span><strong>{{ $session->best_streak }}</strong></div>
            </div>

            @if($mistakes->isNotEmpty())
                <section class="mistake-list">
                    <h2>Words to review</h2>
                    @foreach($mistakes as $answer)
                        <article>
                            <div><b>{{ $answer->word->article }} {{ $answer->word->word }}</b><span>{{ $answer->word->translation }}</span></div>
                            @if($answer->word->example_sentence)<p>{{ $answer->word->example_sentence }}</p>@endif
                        </article>
                    @endforeach
                </section>
            @endif

            <div class="result-actions">
                <a class="game-primary-button" href="{{ route('games.articles') }}">Play Again</a>
                @if($mistakes->isNotEmpty())
                    <form method="POST" action="{{ route('games.articles.revision', $session) }}">
                        @csrf
                        <button class="game-secondary-button" type="submit">Review Mistakes</button>
                    </form>
                @endif
                <a class="game-text-button" href="{{ route('games.index') }}">Back to Games</a>
            </div>
        </section>
    </main>
    @include('layouts.footer')
</div>
