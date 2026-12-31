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

        <div class="application-grid">
            <section class="application-card">
                <h2><i class="la la-comment-alt" aria-hidden="true"></i> Message from the applicant</h2>
                <div class="application-message">{{ $entry->message }}</div>
            </section>

            <aside class="application-side">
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
