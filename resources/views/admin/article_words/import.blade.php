@extends(backpack_view('blank'))

@section('content')
<div class="container-fluid">
    <h1>Import article vocabulary</h1>

    @if(session('import_summary'))
        <div class="alert alert-info">
            <strong>Import summary</strong>
            <div>Total rows: {{ session('import_summary.total') }}</div>
            <div>Successfully imported: {{ session('import_summary.imported') }}</div>
            <div>Duplicates skipped: {{ session('import_summary.duplicates') }}</div>
            <div>Invalid rows: {{ session('import_summary.invalid') }}</div>
        </div>
    @endif

    @if(session('import_errors'))
        <div class="alert alert-warning">
            @foreach(session('import_errors') as $error)<div>{{ $error }}</div>@endforeach
        </div>
    @endif

    <form method="POST" action="{{ url(config('backpack.base.route_prefix') . '/article-word/import') }}" enctype="multipart/form-data">
        @csrf
        <div class="mb-3">
            <label class="form-label" for="csv_file">CSV file</label>
            <input class="form-control" id="csv_file" name="csv_file" type="file" accept=".csv,.txt" required>
        </div>
        <button class="btn btn-primary" type="submit">Import vocabulary</button>
        <a class="btn btn-secondary" href="{{ url(config('backpack.base.route_prefix') . '/article-word/template') }}">Download CSV template</a>
        <a class="btn btn-outline-secondary" href="{{ url(config('backpack.base.route_prefix') . '/article-word') }}">Back to vocabulary</a>
    </form>
</div>
@endsection
