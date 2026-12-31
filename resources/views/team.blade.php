@include('layouts.nav', ['teamPage' => true, 'publicHeader' => true])
@include('components.public-header')

<div class="super_container">
    <main>
        <section class="team-people" aria-labelledby="team-heading">
            <div class="team-inner">
                <div class="team-intro">
                    <span class="team-eyebrow">{{ __('messages.team_eyebrow') }}</span>
                    <h1 id="team-heading">{{ __('messages.team_heading') }}</h1>
                    <p>{{ __('messages.team_intro') }}</p>
                </div>

                <div class="team-grid">
                    <article class="team-profile">
                        <div class="team-profile-image team-profile-image-tamara">
                            <img src="{{ asset('images/wifey.jpg') }}" alt="Tamara Terbul">
                        </div>
                        <div class="team-profile-content">
                            <span class="team-profile-role">{{ __('messages.team_tamara_role') }}</span>
                            <h2>Tamara Terbul</h2>
                            <p>{{ __('messages.team_tamara_bio') }}</p>
                        </div>
                    </article>

                    <article class="team-profile">
                        <div class="team-profile-image team-profile-image-benedict">
                            <img src="{{ asset('images/Ben.jpg') }}" alt="Benedict Anemba" loading="lazy">
                        </div>
                        <div class="team-profile-content">
                            <span class="team-profile-role">{{ __('messages.team_benedict_role') }}</span>
                            <h2>Benedict Anemba</h2>
                            <p>{{ __('messages.team_benedict_bio') }}</p>
                        </div>
                    </article>
                </div>
            </div>
        </section>

        <section class="team-about" aria-labelledby="team-about-heading">
            <div class="team-inner team-about-grid">
                <div class="team-about-copy">
                    <span class="team-eyebrow">{{ __('messages.team_about_eyebrow') }}</span>
                    <h2 id="team-about-heading">{{ __('messages.team_about_heading') }}</h2>
                    <p>{{ __('messages.team_about_first') }}</p>
                    <p>{{ __('messages.team_about_second') }}</p>
                </div>
                <div class="team-mission">
                    <span class="team-mission-icon" aria-hidden="true"><i class="fa fa-heart"></i></span>
                    <h2>{{ __('messages.team_mission_heading') }}</h2>
                    <p>{{ __('messages.team_mission_text') }}</p>
                </div>
            </div>
        </section>
    </main>
    @include('layouts.footer')
</div>
