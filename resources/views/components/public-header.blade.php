<header class="public-header">
    <div class="public-header-inner">
        <a class="public-brand" href="/" aria-label="Sprachraum - {{ __('messages.home') }}">
            <img src="{{ asset('images/logo2.jpg') }}" alt="">
            <span>sprach<span>raum</span></span>
        </a>
        <div class="public-header-actions">
            <nav class="public-navigation" aria-label="{{ __('messages.team_navigation') }}">
                <a href="/">{{ __('messages.home') }}</a>
                <a href="{{ route('team') }}" @if(request()->routeIs('team')) aria-current="page" @endif>Team</a>
                <a href="{{ route('jobs') }}" @if(request()->routeIs('jobs')) aria-current="page" @endif>{{ __('messages.jobs') }}</a>
                <a href="{{ route('community-guidelines') }}" @if(request()->routeIs('community-guidelines')) aria-current="page" @endif>{{ __('messages.footer_community_guidelines') }}</a>
                @include('components.german-level-menu')
            </nav>
            <nav class="public-languages" aria-label="{{ __('messages.site_language') }}">
                <a href="{{ route('language.switch', 'en') }}" lang="en" aria-label="English" @if(App::getLocale() === 'en') aria-current="true" @endif>EN</a>
                <a href="{{ route('language.switch', 'de') }}" lang="de" aria-label="Deutsch" @if(App::getLocale() === 'de') aria-current="true" @endif>DE</a>
            </nav>
        </div>
    </div>
</header>
