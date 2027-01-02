@include('layouts.nav', ['publicHeader' => true, 'gamePage' => true])
@include('components.public-header')

<div class="super_container game-page">
    <main class="container game-shell">
        <a class="game-back-link" href="{{ route('games.articles') }}">&larr; Change round</a>
        <section class="game-setup">
            <header>
                <p class="game-eyebrow">Article Challenge</p>
                <h1>Before you start</h1>
            </header>

            @if($errors->any())
                <div class="game-alert" role="alert">
                    @foreach($errors->all() as $error)<p>{{ $error }}</p>@endforeach
                </div>
            @endif

            <form method="POST" action="{{ route('games.articles.start') }}">
                @csrf
                @foreach(['level', 'article_category_id', 'total_questions'] as $field)
                    <input type="hidden" name="{{ $field }}" value="{{ request($field) }}">
                @endforeach

                <label class="game-field">
                    <span>First name</span>
                    <input type="text" name="first_name" value="{{ request('first_name') }}" autocomplete="given-name" maxlength="100" required>
                </label>
                <label class="game-field">
                    <span>Last name</span>
                    <input type="text" name="last_name" value="{{ request('last_name') }}" autocomplete="family-name" maxlength="100" required>
                </label>
                <label class="game-field">
                    <span>Email</span>
                    <input type="email" name="email" value="{{ request('email') }}" autocomplete="email" maxlength="255" required>
                </label>

                <p>We save these with your game results so we know who is playing. We won't add you to our newsletter. See our <a href="{{ route('privacy') }}" target="_blank" rel="noopener">Privacy Policy</a>.</p>

                <button class="game-primary-button" type="submit">Start playing</button>
            </form>
        </section>
    </main>
    @include('layouts.footer')
</div>
