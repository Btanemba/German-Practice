@include('layouts.nav', ['publicHeader' => true, 'gamePage' => true])
@include('components.public-header')

@php
    $answeredCount = $session->answers()->whereNotNull('answered_at')->count();
    $progress = $session->total_questions ? round(($answeredCount / $session->total_questions) * 100) : 0;
@endphp

<div class="super_container game-page">
    <main class="container game-shell game-question-shell">
        <section class="game-question-card">
            <header class="game-question-header">
                <div>
                    <p class="game-eyebrow">{{ $session->level }} · {{ $session->category?->name ?? 'All categories' }}</p>
                    <h1>Der, Die, Das</h1>
                </div>
                <div class="game-score"><span>Score</span><strong id="gameScore">{{ $session->score }}</strong></div>
            </header>

            <div class="game-progress-meta">
                <span>Question {{ $answeredCount + 1 }} of {{ $session->total_questions }}</span>
                <span id="gameStreak">Streak: 0</span>
            </div>
            <div class="game-progress-track" role="progressbar" aria-valuemin="0" aria-valuemax="100" aria-valuenow="{{ $progress }}">
                <div id="gameProgress" style="width: {{ $progress }}%"></div>
            </div>

            <div class="game-word">
                <span>Which article belongs here?</span>
                <h2>{{ $answer->word->word }}</h2>
                <p>{{ $answer->word->translation }}</p>
            </div>

            <div class="article-options" aria-label="Choose German article">
                @foreach(['der','die','das'] as $article)
                    <button type="button" class="article-button article-{{ $article }}" data-article="{{ $article }}">
                        <span>{{ ucfirst($article) }}</span>
                    </button>
                @endforeach
            </div>

            <div id="answerFeedback" class="game-feedback" hidden></div>
            <a id="nextQuestion" class="game-primary-button" href="{{ route('games.articles.question', $session) }}" hidden>Next Question</a>
        </section>
    </main>
    @include('layouts.footer')
</div>

<script>
(() => {
    const buttons = Array.from(document.querySelectorAll('.article-button'));
    const feedback = document.getElementById('answerFeedback');
    const nextButton = document.getElementById('nextQuestion');
    let submitted = false;

    buttons.forEach(button => button.addEventListener('click', async () => {
        if (submitted) return;
        submitted = true;
        buttons.forEach(item => item.disabled = true);

        try {
            const response = await fetch(@json(route('games.articles.answer', $session)), {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'Accept': 'application/json',
                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]')?.content
                },
                body: JSON.stringify({article: button.dataset.article})
            });

            const data = await response.json();
            if (!response.ok) throw new Error(data.message || 'Unable to submit answer.');

            buttons.forEach(item => {
                if (item.dataset.article === data.correct_article) item.classList.add('is-correct');
                if (item.dataset.article === data.selected_article && !data.correct) item.classList.add('is-wrong');
            });

            document.getElementById('gameScore').textContent = data.score;
            document.getElementById('gameStreak').textContent = 'Streak: ' + data.streak;
            const progress = Math.round(({{ $answeredCount + 1 }} / {{ $session->total_questions }}) * 100);
            document.getElementById('gameProgress').style.width = progress + '%';

            feedback.hidden = false;
            feedback.className = 'game-feedback ' + (data.correct ? 'is-success' : 'is-error');
            feedback.innerHTML = '<strong>' + (data.correct ? 'Correct!' : 'Not quite') + '</strong>'
                + '<p><b>' + data.correct_article + ' {{ $answer->word->word }}</b>'
                + (data.example_sentence ? '<br>' + data.example_sentence : '')
                + (data.explanation ? '<br><span>' + data.explanation + '</span>' : '')
                + '</p>';

            nextButton.textContent = data.completed ? 'View Results' : 'Next Question';
            nextButton.href = data.next_url;
            nextButton.hidden = false;
        } catch (error) {
            feedback.hidden = false;
            feedback.className = 'game-feedback is-error';
            feedback.textContent = error.message;
            submitted = false;
            buttons.forEach(item => item.disabled = false);
        }
    }));
})();
</script>
