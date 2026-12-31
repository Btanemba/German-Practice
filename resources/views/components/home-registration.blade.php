<section id="register" class="session-registration" aria-labelledby="session-registration-heading">
    <div class="session-registration-inner">
        <div class="session-registration-heading">
            <span class="session-registration-eyebrow">{{ __('messages.session_registration_eyebrow') }}</span>
            <h2 id="session-registration-heading">{{ __('messages.join_community') }}</h2>
            <p>{{ __('messages.registration_subtitle') }}</p>
        </div>
        <div class="session-registration-grid">
            <article class="session-card session-card-event" id="eventsFormWrapper">
                <button id="eventsToggleBtn" class="session-card-toggle" type="button" aria-expanded="false" aria-controls="eventsFormContainer">
                    <span class="session-card-heading">
                        <span class="session-card-kicker">{{ __('messages.session_event_kicker') }}</span>
                        <span class="session-card-title">{{ __('messages.session_event_title') }}</span>
                        <span class="session-card-description">{{ __('messages.events_description') }}</span>
                        <span class="session-card-action" aria-hidden="true">
                            <span class="session-action-closed">{{ __('messages.session_view_details') }}</span>
                            <span class="session-action-open">{{ __('messages.session_close_form') }}</span>
                            <span class="session-card-chevron">&darr;</span>
                        </span>
                    </span>
                    <span class="session-card-icon session-card-icon-event" aria-hidden="true">
                        <svg viewBox="0 0 48 48" fill="none" xmlns="http://www.w3.org/2000/svg">
                            <rect x="7" y="11" width="34" height="30" rx="6" stroke="currentColor" stroke-width="2.5"/>
                            <path d="M7 20h34M16 7v8M32 7v8" stroke="currentColor" stroke-width="2.5" stroke-linecap="round"/>
                            <circle cx="18" cy="29" r="2" fill="currentColor"/>
                            <circle cx="25" cy="29" r="2" fill="currentColor"/>
                            <circle cx="32" cy="29" r="2" fill="currentColor"/>
                        </svg>
                    </span>
                </button>
                <div id="eventsFormContainer" class="session-form-panel" hidden>
                    <form id="event_register_form" method="POST" action="/register-user">
                        @csrf
                        <input type="hidden" name="type" value="Hangout">
                        <div class="session-field session-selection">
                            <label for="eventHangoutSelect">{{ __('messages.select_event') }} <span aria-hidden="true">*</span></label>
                            <select name="hangout_id" id="eventHangoutSelect" required>
                                <option value="">{{ __('messages.loading_events') }}</option>
                            </select>
                        </div>
                        <p class="session-form-title">{{ __('messages.community_register_personal') }}</p>
                        @include('components.registration-details', ['prefix' => 'event'])
                        <button type="submit" class="btn-submit session-submit">{{ __('messages.register_for_event') }} <span aria-hidden="true">&rarr;</span></button>
                        <p class="session-required">{{ __('messages.community_register_required') }}</p>
                    </form>
                </div>
            </article>

            <article class="session-card session-card-class" id="classesFormWrapper">
                <button id="classesToggleBtn" class="session-card-toggle" type="button" aria-expanded="false" aria-controls="classesFormContainer">
                    <span class="session-card-heading">
                        <span class="session-card-kicker">{{ __('messages.session_class_kicker') }}</span>
                        <span class="session-card-title">{{ __('messages.session_class_title') }}</span>
                        <span class="session-card-description">{{ __('messages.classes_description') }}</span>
                        <span class="session-card-action" aria-hidden="true">
                            <span class="session-action-closed">{{ __('messages.session_view_details') }}</span>
                            <span class="session-action-open">{{ __('messages.session_close_form') }}</span>
                            <span class="session-card-chevron">&darr;</span>
                        </span>
                    </span>
                    <span class="session-card-icon session-card-icon-class" aria-hidden="true">
                        <svg viewBox="0 0 48 48" fill="none" xmlns="http://www.w3.org/2000/svg">
                            <path d="M24 13c-5-4-10-4-17-2v25c7-2 12-2 17 2m0-25c5-4 10-4 17-2v25c-7-2-12-2-17 2m0-25v25" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"/>
                            <path d="M12 17c3-.5 5-.3 7 .5m10 0c2-.8 4-1 7-.5M12 23c3-.5 5-.3 7 .5m10 0c2-.8 4-1 7-.5" stroke="currentColor" stroke-width="2" stroke-linecap="round"/>
                        </svg>
                    </span>
                </button>
                <div id="classesFormContainer" class="session-form-panel" hidden>
                    <form id="class_register_form" method="POST" action="/register-user">
                        @csrf
                        <input type="hidden" name="type" value="Classes">
                        <div class="session-field session-selection">
                            <label for="classLevelSelect">{{ __('messages.choose_level') }} <span aria-hidden="true">*</span></label>
                            <select id="classLevelSelect" required>
                                <option value="">{{ __('messages.select_level') }}</option>
                            </select>
                            <p id="classScheduleFeedback" class="session-feedback" role="status" hidden></p>
                            <input type="hidden" name="class_schedule_id" id="selectedClassSchedule">
                        </div>
                        <p class="session-form-title">{{ __('messages.community_register_personal') }}</p>
                        @include('components.registration-details', ['prefix' => 'class'])
                        <button type="submit" class="btn-submit session-submit">{{ __('messages.register_for_class') }} <span aria-hidden="true">&rarr;</span></button>
                        <p class="session-required">{{ __('messages.community_register_required') }}</p>
                    </form>
                </div>
            </article>
        </div>
    </div>
</section>
