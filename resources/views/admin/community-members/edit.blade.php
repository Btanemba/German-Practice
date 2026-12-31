@extends('crud::edit')

@push('crud_fields_styles')
    <link rel="stylesheet" href="{{ asset('styles/admin-community-members.css') }}">
@endpush

@section('content')
    <div class="community-member-notice" role="note">
        <i class="la la-info-circle" aria-hidden="true"></i>
        <span>Member details are read-only. You can update the subscription dates below.</span>
    </div>
    @parent
@endsection
