@extends('crud::edit')

@push('after_styles')
    <link rel="stylesheet" href="{{ asset('styles/admin-crud-header.css') }}">
    <link rel="stylesheet" href="{{ asset('styles/admin-reviews.css') }}">
@endpush

@section('header')
    <section class="admin-crud-page-header container-fluid d-print-none" bp-section="page-header">
        <div class="admin-crud-page-title">
            <span class="admin-crud-page-icon" aria-hidden="true"><i class="la la-star"></i></span>
            <div>
                <h1>Edit review</h1>
                <p>Review the feedback and update its approval status.</p>
            </div>
        </div>
        @if($crud->hasAccess('list'))
            <a class="review-back-link" href="{{ url($crud->route) }}">Back to reviews</a>
        @endif
    </section>
@endsection
