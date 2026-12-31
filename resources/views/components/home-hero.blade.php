<section class="hero-section" aria-labelledby="hero-heading">
    <div class="hero-inner">
        <div class="hero-copy">
            <div class="hero-eyebrow"><span aria-hidden="true"></span>{{ __('messages.hero_eyebrow') }}</div>
            <h1 id="hero-heading">{{ __('messages.hero_title') }} <span>{{ __('messages.hero_title_accent') }}</span></h1>
            <p class="hero-description">{{ __('messages.hero_subtitle') }}</p>
            <div class="hero-actions">
                <a href="#register" class="hero-action hero-action-primary">
                    {{ __('messages.start_learning') }} <span aria-hidden="true">&rarr;</span>
                </a>
                <a href="#events" class="hero-action hero-action-secondary">
                    {{ __('messages.view_events') }} <span aria-hidden="true">&nearr;</span>
                </a>
            </div>
            <div class="hero-highlights" aria-label="{{ __('messages.hero_highlights_label') }}">
                <span><i class="fa fa-check" aria-hidden="true"></i>{{ __('messages.hero_highlight_classes') }}</span>
                <span><i class="fa fa-check" aria-hidden="true"></i>{{ __('messages.hero_highlight_conversation') }}</span>
                <span><i class="fa fa-check" aria-hidden="true"></i>{{ __('messages.hero_highlight_community') }}</span>
            </div>
        </div>

        <div class="hero-art" aria-hidden="true">
            <div class="hero-art-orbit hero-art-orbit-one"></div>
            <div class="hero-art-orbit hero-art-orbit-two"></div>
            <div class="hero-art-card">
                <div class="hero-art-card-top">
                    <span class="hero-art-mark"><i class="fa fa-comment-o"></i></span>
                    <span class="hero-art-label">SPRACHRAUM</span>
                    <span class="hero-art-dots"><b></b><b></b><b></b></span>
                </div>
                <div class="hero-art-greeting">Hallo<span>!</span></div>
                <div class="hero-art-caption">{{ __('messages.hero_art_caption') }}</div>
                <div class="hero-art-divider"></div>
                <div class="hero-art-footer">
                    <span class="hero-art-avatars"><b>A</b><b>B</b><b>C</b></span>
                    <span>{{ __('messages.hero_art_footer') }}</span>
                    <i class="fa fa-arrow-right"></i>
                </div>
            </div>
            <div class="hero-art-note hero-art-note-top"><i class="fa fa-commenting-o"></i><span>{{ __('messages.hero_highlight_conversation') }}</span></div>
            <div class="hero-art-note hero-art-note-bottom"><i class="fa fa-heart-o"></i><span>{{ __('messages.hero_highlight_community') }}</span></div>
            <div class="hero-art-spark hero-art-spark-one">✳</div>
            <div class="hero-art-spark hero-art-spark-two">✦</div>
        </div>
    </div>
</section>
