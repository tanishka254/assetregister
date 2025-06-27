@extends('layouts.app')

@section('content')
<div class="container">
    <h2>Fixed Asset Register</h2>

    @if(session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif

    <form action="{{ route('fixed_asset_register.store') }}" method="POST">
        @csrf

        <div class="mb-3">
            <label for="s_no">S. No.</label>
            <input type="number" name="s_no" id="s_no" class="form-control" required>
        </div>

        <h4>Opening</h4>
        <div class="row">
            <div class="col">
                <label for="opening_qty">Qty</label>
                <input type="number" name="opening_qty" id="opening_qty" class="form-control" required>
            </div>
            <div class="col">
                <label for="opening_amount">Amount</label>
                <input type="number" step="0.01" name="opening_amount" id="opening_amount" class="form-control" required>
            </div>
        </div>

        <div class="mb-3">
            <label for="vendor_id">Vendor Name</label>
            <select name="vendor_id" id="vendor_id" class="form-control" required>
                <option value="">Select Vendor</option>
                @foreach($vendors as $vendor)
                    <option value="{{ $vendor->id }}">{{ $vendor->vendor_firm_name }}</option>
                @endforeach
            </select>
        </div>

        <div class="mb-3">
            <label for="project_id">Project</label>
            <select name="project_id" id="project_id" class="form-control" required>
                <option value="">Select Project</option>
                @foreach($projects as $project)
                    <option value="{{ $project->id }}">{{ $project->project_id}}</option>
                @endforeach
            </select>
        </div>

        <div class="mb-3">
            <label for="asset_code">Asset Code</label>
            <input type="text" name="asset_code" id="asset_code" class="form-control" required>
        </div>

        <div class="mb-3">
            <label for="invoice_no">Invoice No.</label>
            <input type="text" name="invoice_no" id="invoice_no" class="form-control" required>
        </div>

        <div class="mb-3">
            <label for="location">Location</label>
            <select name="location" id="location" class="form-control select2" required>
                <option value="">Select Location</option>
                @foreach($locations as $location)
                    <option value="{{ $location }}">{{ $location }}</option>
                @endforeach
            </select>
        </div>

        <h4>Purchase</h4>
        <div class="row">
            <div class="col">
                <label for="purchase_qty">Qty</label>
                <input type="number" name="purchase_qty" id="purchase_qty" class="form-control">
            </div>
            <div class="col">
                <label for="purchase_amount">Amount</label>
                <input type="number" step="0.01" name="purchase_amount" id="purchase_amount" class="form-control">
            </div>
        </div>

        <h4>Sale</h4>
        <div class="row">
            <div class="col">
                <label for="sale_qty">Qty</label>
                <input type="number" name="sale_qty" id="sale_qty" class="form-control">
            </div>
            <div class="col">
                <label for="sale_amount">Amount</label>
                <input type="number" step="0.01" name="sale_amount" id="sale_amount" class="form-control">
            </div>
        </div>

        <div class="mb-3">
            <label for="depreciation">Depreciation</label>
            <input type="number" step="0.01" name="depreciation" id="depreciation" class="form-control">
        </div>

        <h4>Closing</h4>
        <div class="row">
            <div class="col">
                <label for="closing_qty">Qty</label>
                <input type="number" name="closing_qty" id="closing_qty" class="form-control">
            </div>
            <div class="col">
                <label for="closing_amount">Amount</label>
                <input type="number" step="0.01" name="closing_amount" id="closing_amount" class="form-control">
            </div>
        </div>

        <button type="submit" class="btn btn-primary mt-3">Save Asset</button>
    </form>
</div>
<link href="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css" rel="stylesheet" />
<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script>
<script>
    $(document).ready(function() {
        $('#location').select2({
            tags: true,        // Allow custom entry
            placeholder: "Select or enter value",
            allowClear: true   // Optional: add a clear (×) button
        });
    });
</script>

@endsection
