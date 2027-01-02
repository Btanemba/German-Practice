@include('layouts.nav', ['publicHeader' => true])
@include('components.public-header')

<div class="super_container">
    <main class="container py-5" style="min-height: 60vh;">
        <h1>{{ __('messages.game_quest') }}</h1>
        <p>{{ __('messages.game_quest_coming_soon') }}</p>
    </main>
    @include('layouts.footer')
</div>
