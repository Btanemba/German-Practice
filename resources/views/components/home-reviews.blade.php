<section id="reviews" class="reviews-section">
    <div class="reviews-inner">
        <div class="reviews-heading">
            <div>
                <span class="reviews-eyebrow">{{ __('messages.reviews_eyebrow') }}</span>
                <h2>{{ __('messages.user_reviews') }}</h2>
                <p>{{ __('messages.reviews_subtitle') }}</p>
            </div>
            <details class="reviews-compose" id="review_compose">
                <summary>{{ __('messages.write_review') }} <span aria-hidden="true">+</span></summary>
                <div class="reviews-form-panel">
                    <h3>{{ __('messages.write_review') }}</h3>
                    <form id="review_form" method="POST" action="{{ route('review.store') }}"
                        data-sending="{{ __('messages.review_sending') }}"
                        data-error="{{ __('messages.review_submit_error') }}">
                        @csrf
                        <div class="reviews-form-names">
                            <label>{{ __('messages.first_name') }}
                                <input type="text" name="first_name" autocomplete="given-name" maxlength="50" required>
                            </label>
                            <label>{{ __('messages.last_name') }}
                                <input type="text" name="last_name" autocomplete="family-name" maxlength="50" required>
                            </label>
                        </div>
                        <label>{{ __('messages.email_address') }}
                            <input type="email" name="email" autocomplete="email" maxlength="100" required>
                        </label>
                        <label>{{ __('messages.review_text') }}
                            <textarea name="review_text" rows="5" minlength="10" maxlength="1000" required></textarea>
                        </label>
                        <button type="submit">{{ __('messages.submit_review') }}</button>
                    </form>
                </div>
            </details>
        </div>
        <p id="review_status" class="reviews-status" role="status" aria-live="polite"></p>
        <div id="reviews_container" class="reviews-grid" aria-live="polite"
            data-url="{{ route('review.approved') }}"
            data-empty="{{ __('messages.no_reviews') }}"
            data-error="{{ __('messages.reviews_load_error') }}">
            <p class="reviews-message">{{ __('messages.reviews_loading') }}</p>
        </div>
        <div class="reviews-more-wrap">
            <button type="button" id="reviews_more" class="reviews-more" aria-controls="reviews_container"
                aria-expanded="false" data-more="{{ __('messages.more_reviews') }}"
                data-less="{{ __('messages.fewer_reviews') }}" hidden>{{ __('messages.more_reviews') }}</button>
        </div>
    </div>
</section>
<script src="{{ asset('js/home-reviews.js') }}" defer></script>
