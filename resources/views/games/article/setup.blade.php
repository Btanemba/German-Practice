@include('layouts.nav', ['publicHeader' => true, 'gamePage' => true])
@include('components.public-header')

<div class="super_container game-page">
    <main class="container game-shell">
        <a class="game-back-link" href="{{ route('games.index') }}">&larr; Back to games</a>
        <section class="game-setup">
            <header>
                <p class="game-eyebrow">Article Challenge</p>
                <h1>Choose your round</h1>
            </header>

            @if($errors->any())
                <div class="game-alert" role="alert">
                    @foreach($errors->all() as $error)<p>{{ $error }}</p>@endforeach
                </div>
            @endif

            <form method="POST" action="{{ route('games.articles.start') }}">
                @csrf
                <fieldset>
                    <legend>Proficiency level</legend>
                    <div class="level-options">
                        @foreach(['A1','A2','B1','B2','C1','C2'] as $level)
                            <label>
                                <input type="radio" name="level" value="{{ $level }}" {{ old('level') === $level ? 'checked' : '' }}>
                                <span>{{ $level }}</span>
                            </label>
                        @endforeach
                    </div>
                    @if(empty(array_filter($available)))
                        <p class="game-empty-copy">Vocabulary must be added by an administrator before play begins.</p>
                    @endif
                </fieldset>

                <label class="game-field">
                    <span>Vocabulary category</span>
                    <select name="article_category_id">
                        <option value="">All categories</option>
                        @foreach($categories as $category)
                            <option value="{{ $category->id }}" {{ (string) old('article_category_id') === (string) $category->id ? 'selected' : '' }}>
                                {{ $category->name }} ({{ $category->words_count }})
                            </option>
                        @endforeach
                    </select>
                </label>

                <fieldset>
                    <legend>Number of questions</legend>
                    <div class="question-count-options">
                        @foreach([10,20,30] as $count)
                            <label><input type="radio" name="total_questions" value="{{ $count }}" {{ (string) old('total_questions', 10) === (string) $count ? 'checked' : '' }}><span>{{ $count }}</span></label>
                        @endforeach
                    </div>
                </fieldset>

                <button class="game-primary-button" type="submit">Start challenge</button>
            </form>

        </section>
    </main>
    @include('layouts.footer')
</div>
