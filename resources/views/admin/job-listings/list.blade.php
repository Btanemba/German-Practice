@extends('crud::list')

@push('crud_list_styles')
    <link rel="stylesheet" href="{{ asset('styles/admin-crud-list.css') }}">
    <link rel="stylesheet" href="{{ asset('styles/admin-crud-header.css') }}">
    <link rel="stylesheet" href="{{ asset('styles/admin-job-listings.css') }}">
@endpush

@section('header')
    <section class="admin-crud-page-header container-fluid d-print-none" bp-section="page-header">
        <div class="admin-crud-page-title">
            <span class="admin-crud-page-icon" aria-hidden="true"><i class="la la-briefcase"></i></span>
            <div>
                <h1>Job listings</h1>
                <p>Manage the opportunities shown on your Jobs page.</p>
            </div>
        </div>
        <div id="datatable_info_stack" class="admin-crud-page-count" bp-section="page-subheading"></div>
    </section>
@endsection
