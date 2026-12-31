@extends('crud::list')

@push('crud_list_styles')
    <link rel="stylesheet" href="{{ asset('styles/admin-crud-list.css') }}">
    <link rel="stylesheet" href="{{ asset('styles/admin-community-members.css') }}">
@endpush

@section('content')
    <form class="community-filters" method="GET" action="{{ url($crud->route) }}">
        <div class="community-filters-header">
            <div>
                <h2>Filter members</h2>
                <p>Find members by plan or status.</p>
            </div>
            <a href="{{ url($crud->route) }}">Clear filters</a>
        </div>
        <div class="community-filters-grid">
            <label>Subscription plan
                <select class="form-select" name="plan">
                    <option value="">All plans</option>
                    @foreach(['1_month' => 'Monthly', '3_month' => 'Quarterly', '6_month' => 'Semi-annually', '1_year' => 'Annually'] as $value => $label)
                        <option value="{{ $value }}" @selected(request('plan') === $value)>{{ $label }}</option>
                    @endforeach
                </select>
            </label>
            <label>Status
                <select class="form-select" name="status">
                    <option value="">All statuses</option>
                    @foreach(['active' => 'Active', 'upcoming' => 'Upcoming', 'expired' => 'Expired', 'incomplete' => 'Incomplete'] as $value => $label)
                        <option value="{{ $value }}" @selected(request('status') === $value)>{{ $label }}</option>
                    @endforeach
                </select>
            </label>
        </div>
        <button class="btn btn-primary community-filter-submit" type="submit">Apply filters</button>
    </form>
    @parent
@endsection
