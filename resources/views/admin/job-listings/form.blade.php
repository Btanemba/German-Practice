@extends($crud->getCurrentOperation() === 'create' ? 'crud::create' : 'crud::edit')

@push('after_styles')
    <link rel="stylesheet" href="{{ asset('styles/admin-crud-header.css') }}">
    <link rel="stylesheet" href="{{ asset('styles/admin-job-listings.css') }}">
@endpush

@section('header')
    <section class="admin-crud-page-header container-fluid d-print-none" bp-section="page-header">
        <div class="admin-crud-page-title">
            <span class="admin-crud-page-icon" aria-hidden="true"><i class="la la-briefcase"></i></span>
            <div>
                <h1>{{ $crud->getCurrentOperation() === 'create' ? 'Add job listing' : 'Edit job listing' }}</h1>
                <p>Share the details candidates need to apply.</p>
            </div>
        </div>
        @if($crud->hasAccess('list'))
            <a class="job-listings-back-link" href="{{ url($crud->route) }}">Back to job listings</a>
        @endif
    </section>
@endsection
