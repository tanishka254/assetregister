<!-- filepath: resources/views/fixed_asset_register/edit.blade.php -->
@extends('layouts.app')

@section('content')
<div class="container mt-4">
    <h3>Edit Fixed Asset Register</h3>
    <form action="{{ route('fixed_asset_register.update', $asset->id) }}" method="POST">
        @csrf
        @method('PUT')

        <div class="mb-3">
            <label for="s_no">S. No.</label>
            <input type="number" name="s_no" id="s_no" class="form-control" value="{{ old('s_no', $asset->s_no) }}">
        </div>

        <div class="mb-3">
            <label for="opening_qty">Opening Qty</label>
            <input type="number" name="opening_qty" id="opening_qty" class="form-control" value="{{ old('opening_qty', $asset->opening_qty) }}">
        </div>

        <div class="mb-3">
            <label for="opening_amount">Opening Amount</label>
            <input type="number" step="0.01" name="opening_amount" id="opening_amount" class="form-control" value="{{ old('opening_amount', $asset->opening_amount) }}">
        </div>

        <div class="mb-3">
            <label for="vendor_id">Vendor</label>
            <select name="vendor_id" id="vendor_id" class="form-control">
                @foreach($vendors as $vendor)
                    <option value="{{ $vendor->id }}" {{ $asset->vendor_id == $vendor->id ? 'selected' : '' }}>
                        {{ $vendor->vendor_firm_name }}
                    </option>
                @endforeach
            </select>
        </div>

        <div class="mb-3">
            <label for="project_id">Project</label>
            <select name="project_id" id="project_id" class="form-control">
                @foreach($projects as $project)
                    <option value="{{ $project->id }}" {{ $asset->project_id == $project->id ? 'selected' : '' }}>
                        {{ $project->name ?? $project->item_name ?? 'Project' }}
                    </option>
                @endforeach
            </select>
        </div>

        <div class="mb-3">
            <label for="asset_code">Asset Code</label>
            <input type="text" name="asset_code" id="asset_code" class="form-control" value="{{ old('asset_code', $asset->asset_code) }}">
        </div>

        <div class="mb-3">
            <label for="invoice_no">Invoice No.</label>
            <input type="text" name="invoice_no" id="invoice_no" class="form-control" value="{{ old('invoice_no', $asset->invoice_no) }}">
        </div>

        <div class="mb-3">
            <label for="location">Location</label>
            <select name="location" id="location" class="form-control">
                @foreach($locations as $location)
                    <option value="{{ $location }}" {{ $asset->location == $location ? 'selected' : '' }}>
                        {{ $location }}
                    </option>
                @endforeach
            </select>
        </div>

        <!-- Add other fields as needed, following the same pattern -->

        <button type="submit" class="btn btn-primary">Update</button>
    </form>
</div>
@endsection