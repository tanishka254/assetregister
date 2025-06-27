@extends('layouts.app')

@section('content')
<div class="container">
    <h2>Edit Fixed Asset</h2>

    @if(session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif

    <form action="{{ route('fixed_asset_register.update', $asset->id) }}" method="POST">
        @csrf
        @method('PUT')

        <div class="mb-3">
            <label for="s_no">S. No.</label>
            <input type="number" name="s_no" id="s_no" class="form-control" value="{{ old('s_no', $asset->s_no) }}" required>
        </div>

        <h4>Opening</h4>
        <div class="row">
            <div class="col">
                <label for="opening_qty">Qty</label>
                <input type="number" name="opening_qty" id="opening_qty" class="form-control" value="{{ old('opening_qty', $asset->opening_qty) }}" required>
            </div>
            <div class="col">
                <label for="opening_amount">Amount</label>
                <input type="number" step="0.01" name="opening_amount" id="opening_amount" class="form-control" value="{{ old('opening_amount', $asset->opening_amount) }}" required>
            </div>
        </div>

        <div class="mb-3">
            <label for="vendor_id">Vendor Name</label>
            <select name="vendor_id" id="vendor_id" class="form-control" required>
                @foreach($vendors as $vendor)
                    <option value="{{ $vendor->id }}" {{ $vendor->id == $asset->vendor_id ? 'selected' : '' }}>
                        {{ $vendor->vendor_firm_name }}
                    </option>
                @endforeach
            </select>
        </div>

        <div class="mb-3">
            <label for="project_id">Project</label>
            <select name="project_id" id="project_id" class="form-control" required>
                @foreach($projects as $project)
                    <option value="{{ $project->id }}" {{ $project->id == $asset->project_id ? 'selected' : '' }}>
                        {{ $project->project_id }}
                    </option>
                @endforeach
            </select>
        </div>

        <div class="mb-3">
            <label for="asset_code">Asset Code</label>
            <input type="text" name="asset_code" id="asset_code" class="form-control" value="{{ old('asset_code', $asset->asset_code) }}" required>
        </div>

        <div class="mb-3">
            <label for="invoice_no">Invoice No.</label>
            <input type="text" name="invoice_no" id="invoice_no" class="form-control" value="{{ old('invoice_no', $asset->invoice_no) }}" required>
        </div>

        <div class="mb-3">
            <label for="location">Location</label>
            <select name="location" id="location" class="form-control select2" required>
                <option value="{{ $asset->location }}" selected>{{ $asset->location }}</option>
                @foreach($locations as $location)
                    @if($location !== $asset->location)
                        <option value="{{ $location }}">{{ $location }}</option>
                    @endif
                @endforeach
            </select>
        </div>

        <h4>Purchase</h4>
        <div class="row">
            <div class="col">
                <label for="purchase_qty">Qty</label>
                <input type="number" name="purchase_qty" id="purchase_qty" class="form-control" value="{{ old('purchase_qty', $asset->purchase_qty) }}">
            </div>
            <div class="col">
                <label for="purchase_amount">Amount</label>
                <input type="number" step="0.01" name="purchase_amount" id="purchase_amount" class="form-control" value="{{ old('purchase_amount', $asset->purchase_amount) }}">
            </div>
        </div>

        <h4>Sale</h4>
        <div class="row">
            <div class="col">
                <label for="sale_qty">Qty</label>
                <input type="number" name="sale_qty" id="sale_qty" class="form-control" value="{{ old('sale_qty', $asset->sale_qty) }}">
            </div>
            <div class="col">
                <label for="sale_amount">Amount</label>
                <input type="number" step="0.01" name="sale_amount" id="sale_amount" class="form-control" value="{{ old('sale_amount', $asset->sale_amount) }}">
            </div>
        </div>

        <div class="mb-3">
            <label for="depreciation">Depreciation</label>
            <input type="number" step="0.01" name="depreciation" id="depreciation" class="form-control" value="{{ old('depreciation', $asset->depreciation) }}">
        </div>

        <h4>Closing</h4>
        <div class="row">
            <div class="col">
                <label for="closing_qty">Qty</label>
                <input type="number" name="closing_qty" id="closing_qty" class="form-control" value="{{ old('closing_qty', $asset->closing_qty) }}">
            </div>
            <div class="col">
                <label for="closing_amount">Amount</label>
                <input type="number" step="0.01" name="closing_amount" id="closing_amount" class="form-control" value="{{ old('closing_amount', $asset->closing_amount) }}">
            </div>
        </div>

        <button type="submit" class="btn btn-primary mt-3">Update Asset</button>
    </form>
</div>

<link href="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css" rel="stylesheet" />
<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script>
<script>
    $(document).ready(function() {
        $('#location').select2({
            tags: true,
            placeholder: "Select or enter value",
            allowClear: true
        });
    });
</script>
@endsection
