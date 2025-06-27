@extends('layouts.admin')

@section('content')
<h2>Import Asset Codes from Excel</h2>

@if(session('success'))
    <div class="alert alert-success">{{ session('success') }}</div>
@endif

<form action="{{ route('asset_codes.import') }}" method="POST" enctype="multipart/form-data">
    @csrf
    <div class="mb-3">
        <label for="file" class="form-label">Choose Excel File (.xlsx)</label>
        <input type="file" name="file" class="form-control" required>
    </div>
    <button type="submit" class="btn btn-success">Import</button>
    <a href="{{ route('asset_codes.index') }}" class="btn btn-secondary">Back</a>
</form>
@endsection
