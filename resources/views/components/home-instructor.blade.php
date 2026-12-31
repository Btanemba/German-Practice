<section class="tutor-section" aria-labelledby="tutor-heading">
    <div class="tutor-inner">
        <div class="tutor-portrait">
            <div class="tutor-portrait-frame">
                <img src="{{ asset('images/wifey.jpg') }}" alt="Tamara Terbul" loading="lazy">
            </div>
            <div class="tutor-experience">
                <span class="tutor-experience-icon"><i class="fa fa-star" aria-hidden="true"></i></span>
                <span>{{ __('messages.years_experience') }}</span>
            </div>
        </div>

        <div class="tutor-content">
            <span class="tutor-eyebrow">{{ __('messages.instructor_eyebrow') }}</span>
            <h2 id="tutor-heading">{{ __('messages.instructor_heading') }}</h2>
            <div class="tutor-identity">
                <h3>Tamara Terbul</h3>
                <span>{{ __('messages.german_expert') }}</span>
            </div>
            <p class="tutor-description">{{ __('messages.instructor_description') }}</p>
            <div class="tutor-links">
                <a class="tutor-primary-link" href="#register">{{ __('messages.start_learning') }} <span aria-hidden="true">&rarr;</span></a>
                <a class="tutor-social-link" href="https://www.linkedin.com/in/tamara-terbul-411b5493/" target="_blank" rel="noopener noreferrer">
                    <span class="tutor-linkedin-icon" aria-hidden="true">in</span>
                    <span>{{ __('messages.instructor_linkedin') }}</span>
                    <span aria-hidden="true">&nearr;</span>
                </a>
            </div>
            <div class="tutor-stats">
                <div><strong>50+</strong><span>{{ __('messages.students') }}</span></div>
                <div><strong>500+</strong><span>{{ __('messages.classes') }}</span></div>
                <div><strong>95%</strong><span>{{ __('messages.success_rate') }}</span></div>
                <div><strong>A1-C2</strong><span>{{ __('messages.all_levels') }}</span></div>
            </div>
        </div>
    </div>
</section>
