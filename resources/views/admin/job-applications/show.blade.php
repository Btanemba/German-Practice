@extends(backpack_view('blank'))

@php
    $breadcrumbs = [
        trans('backpack::crud.admin') => url(config('backpack.base.route_prefix'), 'dashboard'),
        $crud->entity_name_plural => url($crud->route),
        trans('backpack::crud.preview') => false,
    ];
    $initials = mb_strtoupper(mb_substr($entry->first_name, 0, 1).mb_substr($entry->last_name, 0, 1));
@endphp

@section('after_styles')
    <link rel="stylesheet" href="{{ asset('styles/admin-job-application-show.css') }}">
    <link rel="stylesheet" href="{{ asset('styles/admin-job-application-status.css') }}">
@endsection

@section('header')
    <div class="container-fluid d-flex justify-content-between align-items-center my-3 d-print-none">
        <a href="{{ url($crud->route) }}" class="application-back">
            <i class="la la-arrow-left" aria-hidden="true"></i> Back to all applications
        </a>
        <button type="button" class="application-print" onclick="window.print()">
            <i class="la la-print" aria-hidden="true"></i> Print
        </button>
    </div>
@endsection

@section('content')
    <div class="container-fluid application-view" bp-section="crud-operation-show">
        <header class="application-hero">
            <span class="application-avatar" aria-hidden="true">{{ $initials }}</span>
            <div class="application-identity">
                <h1>{{ $entry->first_name }} {{ $entry->last_name }}</h1>
                <p>Applied for <strong>{{ $entry->job_title }}</strong></p>
            </div>
            @if ($entry->created_at)
                <span class="application-date">
                    <i class="la la-clock" aria-hidden="true"></i> {{ $entry->created_at->format('d M Y, H:i') }}
                </span>
            @endif
        </header>

        @if(session('application_status_message'))
            <div class="application-notice" role="status">{{ session('application_status_message') }}</div>
        @endif
        @if(session('application_status_error'))
            <div class="application-notice application-notice--error" role="alert">{{ session('application_status_error') }}</div>
        @endif

        <div class="application-grid">
            <section class="application-card">
                <h2><i class="la la-comment-alt" aria-hidden="true"></i> Message from the applicant</h2>
                <div class="application-message">{{ $entry->message }}</div>
            </section>

            <aside class="application-side">
                <section class="application-card">
                    <h2><i class="la la-tasks" aria-hidden="true"></i> Application status</h2>
                    <p class="application-current-status">Current status: @include('admin.job-applications.status')</p>
                    @if($crud->hasAccess('manageStatus', $entry))
                        <form class="application-workflow-form" method="POST" action="{{ route('admin.job-application.status', $entry->id) }}">
                            @csrf
                            @method('PATCH')
                            <label for="application-status">Change status</label>
                            <select id="application-status" name="status" required>
                                @if($entry->status === 'interview')
                                    <option value="" selected disabled>Interview</option>
                                @endif
                                @foreach(\App\Models\JobApplication::STATUSES as $value => $label)
                                    @if($value !== 'interview')
                                        <option value="{{ $value }}" @selected(old('status', $entry->status) === $value)>{{ $label }}</option>
                                    @endif
                                @endforeach
                            </select>
                            @if($errors->applicationStatus->has('status'))
                                <span class="application-workflow-error" role="alert">{{ $errors->applicationStatus->first('status') }}</span>
                            @endif
                            <button type="submit">Update status</button>
                        </form>
                    @endif
                </section>

                <section class="application-card">
                    <h2><i class="la la-calendar" aria-hidden="true"></i> Interview</h2>
                    @if($entry->interview_at)
                        <div class="application-interview-saved">
                            <strong>Last scheduled interview</strong>
                            <p>{{ $entry->interview_at->setTimezone($entry->interview_timezone)->format('d M Y, H:i T') }} ({{ $entry->interview_timezone }})</p>
                            <p class="application-interview-details">{{ $entry->interview_details }}</p>
                        </div>
                    @endif
                    @if($crud->hasAccess('manageStatus', $entry))
                        <p class="application-workflow-hint">Save without emailing, or save and email these details to {{ $entry->email }}.</p>
                        <form class="application-workflow-form" method="POST" action="{{ route('admin.job-application.interview', $entry->id) }}">
                            @csrf
                            <label for="interview-time">Date and time</label>
                            <input id="interview-time" type="datetime-local" name="interview_time" required
                                value="{{ old('interview_time', $entry->interview_at?->setTimezone($entry->interview_timezone)->format('Y-m-d\TH:i')) }}"
                                @if($errors->interview->has('interview_time')) aria-invalid="true" aria-describedby="interview-time-error" @endif>
                            @if($errors->interview->has('interview_time'))
                                <span id="interview-time-error" class="application-workflow-error" role="alert">{{ $errors->interview->first('interview_time') }}</span>
                            @endif
                            <label for="interview-timezone">Timezone</label>
                            <select id="interview-timezone" name="interview_timezone" required
                                @if($errors->interview->has('interview_timezone')) aria-invalid="true" aria-describedby="interview-timezone-error" @endif>
                                @foreach(timezone_identifiers_list() as $timezone)
                                    <option value="{{ $timezone }}" @selected(old('interview_timezone', $entry->interview_timezone ?? 'Europe/Vienna') === $timezone)>{{ $timezone }}</option>
                                @endforeach
                            </select>
                            @if($errors->interview->has('interview_timezone'))
                                <span id="interview-timezone-error" class="application-workflow-error" role="alert">{{ $errors->interview->first('interview_timezone') }}</span>
                            @endif
                            <label for="interview-details">Meeting details</label>
                            <textarea id="interview-details" name="interview_details" rows="3" maxlength="2000" required
                                placeholder="Meeting link, location, or other details" @if($errors->interview->has('interview_details')) aria-invalid="true" aria-describedby="interview-details-error" @endif>{{ old('interview_details', $entry->interview_details) }}</textarea>
                            @if($errors->interview->has('interview_details'))
                                <span id="interview-details-error" class="application-workflow-error" role="alert">{{ $errors->interview->first('interview_details') }}</span>
                            @endif
                            <div class="application-interview-actions">
                                <button type="submit" name="interview_action" value="save">{{ $entry->interview_at ? 'Update interview' : 'Book interview' }}</button>
                                <button type="submit" name="interview_action" value="email">Save &amp; email applicant</button>
                            </div>
                        </form>
                    @endif
                </section>

                <section class="application-card">
                    <h2><i class="la la-user" aria-hidden="true"></i> Contact</h2>
                    <span class="application-label">Email</span>
                    <a class="application-email" href="mailto:{{ $entry->email }}">{{ $entry->email }}</a>
                </section>

                <section class="application-card">
                    <h2><i class="la la-file-alt" aria-hidden="true"></i> Curriculum vitae</h2>
                    <a class="application-download" href="{{ route('admin.job-application.cv', $entry->id) }}">
                        <i class="la la-download" aria-hidden="true"></i> Download CV
                    </a>
                </section>

                <div class="application-actions d-print-none">
                    @include('crud::inc.button_stack', ['stack' => 'line'])
                </div>
            </aside>
        </div>
    </div>
@endsection
