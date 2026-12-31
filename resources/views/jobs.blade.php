@include('layouts.nav', ['jobsPage' => true, 'publicHeader' => true])
@include('components.public-header')

<div class="super_container">
    <main class="jobs-page">
        <div class="jobs-inner">
            <div class="jobs-intro">
                <span class="jobs-eyebrow">{{ __('messages.jobs_eyebrow') }}</span>
                <h1>{{ __('messages.jobs_heading') }}</h1>
                <p>{{ __('messages.jobs_intro') }}</p>
            </div>
            <section class="jobs-listings" aria-labelledby="jobs-listings-heading">
                <h2 id="jobs-listings-heading">{{ __('messages.jobs_listings_heading') }}</h2>
                <div class="jobs-list">
                @forelse($jobListings as $job)
                    @php($jobErrors = $errors->getBag('job_'.$job->id))
                    <article id="job-{{ $job->id }}" class="job-card">
                        @if(session('application_success_job') == $job->id && session('application_success'))
                            <p class="job-form-success" role="status">{{ session('application_success') }}</p>
                        @endif
                        @if(session('application_success_job') == $job->id && session('application_notification_failed'))
                            <p class="job-form-errors" role="alert">{{ session('application_notification_failed') }}</p>
                        @endif
                        <details class="job-application" @if($jobErrors->any()) open @endif>
                            <summary class="job-summary">
                                <div class="job-summary-content">
                                    <div class="job-card-heading">
                                        <span class="jobs-empty-icon" aria-hidden="true"><i class="fa fa-briefcase"></i></span>
                                        <div class="job-card-title">
                                            <h3>{{ $job->title }}</h3>
                                            <div class="job-card-meta">
                                                @if($job->location)<span>{{ $job->location }}</span>@endif
                                                @if($job->employment_type)<span>{{ $job->employment_type }}</span>@endif
                                                @if($job->salary)<span>{{ __('messages.jobs_salary') }}: @if($job->salary_currency){{ $job->salary_currency }} @endif{{ $job->salary }}</span>@endif
                                                @if($job->application_deadline)<span>{{ __('messages.jobs_deadline') }}: <time datetime="{{ $job->application_deadline }}">{{ \Carbon\Carbon::parse($job->application_deadline)->locale(app()->getLocale())->isoFormat('D MMMM YYYY') }}</time></span>@endif
                                            </div>
                                        </div>
                                    </div>
                                    <span class="job-summary-description">{{ \Illuminate\Support\Str::limit(preg_replace('/\s+/u', ' ', trim($job->description)), 220) }}</span>
                                </div>
                                <span class="job-summary-action"><span class="job-action-open">{{ __('messages.jobs_view_apply') }}</span><span class="job-action-close">{{ __('messages.jobs_hide_details') }}</span> <span aria-hidden="true">&rarr;</span></span>
                            </summary>
                            <div class="job-details">
                                <p class="job-description">{{ $job->description }}</p>
                                @if($job->requirements)
                                    <p class="job-description"><strong>{{ __('messages.jobs_requirements') }}:</strong><br>{{ $job->requirements }}</p>
                                @endif
                            </div>
                            <form method="POST" action="{{ route('jobs.apply', $job) }}" enctype="multipart/form-data">
                                @csrf
                                @if($jobErrors->any())
                                    <div class="job-form-errors" role="alert">
                                        <strong>{{ __('messages.jobs_form_errors') }}</strong>
                                        <ul>
                                            @foreach($jobErrors->all() as $error)
                                                <li>{{ $error }}</li>
                                            @endforeach
                                        </ul>
                                    </div>
                                @endif
                                <div class="job-form-row">
                                    <label for="job-first-name-{{ $job->id }}">{{ __('messages.first_name') }}
                                        <input id="job-first-name-{{ $job->id }}" name="first_name" type="text" autocomplete="given-name" maxlength="100" value="{{ $jobErrors->any() ? old('first_name') : '' }}" required>
                                    </label>
                                    <label for="job-last-name-{{ $job->id }}">{{ __('messages.last_name') }}
                                        <input id="job-last-name-{{ $job->id }}" name="last_name" type="text" autocomplete="family-name" maxlength="100" value="{{ $jobErrors->any() ? old('last_name') : '' }}" required>
                                    </label>
                                </div>
                                <label for="job-email-{{ $job->id }}">{{ __('messages.email_address') }}
                                    <input id="job-email-{{ $job->id }}" name="email" type="email" autocomplete="email" maxlength="255" value="{{ $jobErrors->any() ? old('email') : '' }}" required>
                                </label>
                                <label for="job-message-{{ $job->id }}">{{ __('messages.jobs_applicant_message') }}
                                    <textarea id="job-message-{{ $job->id }}" name="message" rows="5" maxlength="5000" required>{{ $jobErrors->any() ? old('message') : '' }}</textarea>
                                </label>
                                <label for="job-cv-{{ $job->id }}">{{ __('messages.jobs_applicant_cv') }}
                                    <input id="job-cv-{{ $job->id }}" name="cv" type="file" accept=".pdf,.doc,.docx" aria-describedby="job-cv-hint-{{ $job->id }}" required>
                                    <span id="job-cv-hint-{{ $job->id }}" class="job-form-hint">{{ __('messages.jobs_cv_hint') }}</span>
                                </label>
                                <button type="submit">{{ __('messages.jobs_submit_application') }}</button>
                            </form>
                        </details>
                    </article>
                @empty
                <div class="jobs-empty">
                    <span class="jobs-empty-icon" aria-hidden="true"><i class="fa fa-briefcase"></i></span>
                    <h3>{{ __('messages.jobs_empty_title') }}</h3>
                    <p>{{ __('messages.jobs_empty_description') }}</p>
                    <a href="{{ route('team') }}">{{ __('messages.jobs_meet_team') }} <span aria-hidden="true">&rarr;</span></a>
                </div>
                @endforelse
                </div>
            </section>
        </div>
    </main>
    @include('layouts.footer')
</div>
