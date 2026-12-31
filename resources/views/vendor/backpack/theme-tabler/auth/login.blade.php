@extends(backpack_view('layouts.auth'))

@push('after_styles')
    <link rel="stylesheet" href="{{ asset('styles/admin-login.css') }}">
@endpush

@section('content')
    <main class="admin-login">
        <div class="admin-login-shell">
            <section class="admin-login-welcome" aria-labelledby="admin-welcome-title">
                <a class="admin-login-brand" href="{{ url('/') }}" aria-label="Sprachraum - {{ __('messages.home') }}">
                    <span class="admin-login-brand-mark">S</span>
                    <span>sprach<span>raum</span></span>
                </a>
                <div class="admin-login-welcome-copy">
                    <span class="admin-login-eyebrow">{{ __('messages.admin_login_eyebrow') }}</span>
                    <h1 id="admin-welcome-title">{{ __('messages.admin_login_welcome') }}</h1>
                    <p>{{ __('messages.admin_login_welcome_description') }}</p>
                </div>
                <span class="admin-login-tagline">{{ __('messages.brand_tagline') }}</span>
            </section>

            <section class="admin-login-panel" aria-labelledby="admin-login-title">
                <div class="admin-login-form-wrap">
                    <span class="admin-login-panel-icon" aria-hidden="true">
                        <svg viewBox="0 0 24 24" fill="none">
                            <rect x="4" y="10" width="16" height="11" rx="3"></rect>
                            <path d="M8 10V7a4 4 0 0 1 8 0v3M12 14.5v2"></path>
                        </svg>
                    </span>
                    <h2 id="admin-login-title">{{ __('messages.admin_login_heading') }}</h2>
                    <p class="admin-login-description">{{ __('messages.admin_login_description') }}</p>

                    <form method="POST" action="{{ route('backpack.auth.login') }}" novalidate>
                        @csrf
                        <div class="admin-login-field">
                            <label for="{{ $username }}">{{ trans('backpack::base.'.strtolower(config('backpack.base.authentication_column_name'))) }}</label>
                            <input autofocus type="{{ $username === backpack_email_column() ? 'email' : 'text' }}"
                                name="{{ $username }}" id="{{ $username }}" value="{{ old($username) }}"
                                autocomplete="username" @if($errors->has($username)) aria-invalid="true" aria-describedby="admin-login-username-error" @endif>
                            @if($errors->has($username))
                                <span class="admin-login-error" id="admin-login-username-error" role="alert">{{ $errors->first($username) }}</span>
                            @endif
                        </div>

                        <div class="admin-login-field">
                            <label for="password">{{ trans('backpack::base.password') }}</label>
                            <div class="admin-login-password">
                                <input type="password" name="password" id="password" autocomplete="current-password"
                                    @if($errors->has('password')) aria-invalid="true" aria-describedby="admin-login-password-error" @endif>
                                @if(backpack_theme_config('options.showPasswordVisibilityToggler'))
                                    <button type="button" class="admin-login-password-toggle" aria-controls="password" aria-pressed="false"
                                        data-show-label="{{ trans('backpack.theme-tabler::theme-tabler.password-show') }}"
                                        data-hide-label="{{ trans('backpack.theme-tabler::theme-tabler.password-hide') }}">{{ trans('backpack.theme-tabler::theme-tabler.password-show') }}</button>
                                @endif
                            </div>
                            @if($errors->has('password'))
                                <span class="admin-login-error" id="admin-login-password-error" role="alert">{{ $errors->first('password') }}</span>
                            @endif
                        </div>

                        <div class="admin-login-options">
                            <label class="admin-login-remember">
                                <input name="remember" type="checkbox" @checked(old('remember'))>
                                <span>{{ trans('backpack::base.remember_me') }}</span>
                            </label>
                            @if(backpack_users_have_email() && backpack_email_column() == 'email' && config('backpack.base.setup_password_recovery_routes', true))
                                <a href="{{ route('backpack.auth.password.reset') }}">{{ trans('backpack::base.forgot_your_password') }}</a>
                            @endif
                        </div>

                        <button class="admin-login-submit" type="submit">
                            {{ trans('backpack::base.login') }} <span aria-hidden="true">&rarr;</span>
                        </button>
                    </form>

                    @if(config('backpack.base.registration_open'))
                        <p class="admin-login-register"><a href="{{ route('backpack.auth.register') }}">{{ trans('backpack::base.register') }}</a></p>
                    @endif

                    <a class="admin-login-back" href="{{ url('/') }}"><span aria-hidden="true">&larr;</span> {{ __('messages.admin_login_back') }}</a>
                </div>
            </section>
        </div>
    </main>
@endsection

@if(backpack_theme_config('options.showPasswordVisibilityToggler'))
    @push('after_scripts')
        <script>
            const passwordToggle = document.querySelector('.admin-login-password-toggle');
            passwordToggle.addEventListener('click', function () {
                const password = document.getElementById('password');
                const visible = password.type === 'password';
                password.type = visible ? 'text' : 'password';
                this.setAttribute('aria-pressed', String(visible));
                this.textContent = visible ? this.dataset.hideLabel : this.dataset.showLabel;
            });
        </script>
    @endpush
@endif
