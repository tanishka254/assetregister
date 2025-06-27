@extends('layouts.app')

@section('content')
<div class="container mt-4">
    <h3 class="mb-4">Fixed Asset Register List</h3>
     <a href="{{ route('fixed_asset_register.download') }}" class="btn btn-success mb-3">Download Excel</a>
     <form action="{{ route('fixed_asset_register.import') }}" method="POST" enctype="multipart/form-data" class="mb-4">
    @csrf
    <div class="d-flex">
        <input type="file" name="excel_file" class="form-control me-2" required>
        <button type="submit" class="btn btn-primary">Import Excel</button>
    </div>
</form>

    @if(session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif

    <form method="GET" action="{{ route('fixed_asset_register.index') }}">
        <table class="table table-bordered table-striped">
            <thead class="table-dark">
                <tr>
                    <th>S. No.</th>
                    <th>Opening Qty</th>
                    <th>Opening Amt</th>
                    <th>Vendor</th>
                    <th>Project</th>
                    <th>Asset Code</th>
                    <th>Invoice No.</th>
                    <th>Location</th>
                    <th>Purchase Qty</th>
                    <th>Purchase Amt</th>
                    <th>Sale Qty</th>
                    <th>Sale Amt</th>
                    <th>Depreciation</th>
                    <th>Closing Qty</th>
                    <th>Closing Amt</th>
                    <th>Actions</th>
                </tr>
                <tr>

                    <th><input type="text" name="s_no" class="form-control" value="{{ request('s_no') }}"></th>
                    <th><input type="text" name="opening_qty" class="form-control" value="{{ request('opening_qty') }}"></th>
                    <th><input type="text" name="opening_amount" class="form-control" value="{{ request('opening_amount') }}"></th>
                    <th><input type="text" name="vendor_name" class="form-control" value="{{ request('vendor_name') }}"></th>
                    <th><input type="text" name="project" class="form-control" value="{{ request('project') }}"></th>
                    <th><input type="text" name="asset_code" class="form-control" value="{{ request('asset_code') }}"></th>
                    <th><input type="text" name="invoice_no" class="form-control" value="{{ request('invoice_no') }}"></th>
                    <th><input type="text" name="location" class="form-control" value="{{ request('location') }}"></th>
                    <th><input type="text" name="purchase_qty" class="form-control" value="{{ request('purchase_qty') }}"></th>
                    <th><input type="text" name="purchase_amount" class="form-control" value="{{ request('purchase_amount') }}"></th>
                    <th><input type="text" name="sale_qty" class="form-control" value="{{ request('sale_qty') }}"></th>
                    <th><input type="text" name="sale_amount" class="form-control" value="{{ request('sale_amount') }}"></th>
                    <th><input type="text" name="depreciation" class="form-control" value="{{ request('depreciation') }}"></th>
                    <th><input type="text" name="closing_qty" class="form-control" value="{{ request('closing_qty') }}"></th>
                    <th><input type="text" name="closing_amount" class="form-control" value="{{ request('closing_amount') }}"></th>
                    <th>
                        <button class="btn btn-sm btn-primary mb-1">Search</button>
                        <a href="{{ route('fixed_asset_register.index') }}" class="btn btn-sm btn-secondary">Reset</a>
                    </th>
                </tr>
            </thead>
            <tbody>
                @forelse($assets as $asset)
                <tr>
                    <td>{{ $asset->s_no }}</td>
                    <td>{{ $asset->opening_qty }}</td>
                    <td>{{ $asset->opening_amount }}</td>
                    <td>{{ $asset->vendor->vendor_firm_name ?? 'N/A' }}</td>
                    <td>{{ $asset->project_id }}</td>
                    <td>{{ $asset->asset_code }}</td>
                    <td>{{ $asset->invoice_no }}</td>
                    <td>{{ $asset->location }}</td>
                    <td>{{ $asset->purchase_qty }}</td>
                    <td>{{ $asset->purchase_amount }}</td>
                    <td>{{ $asset->sale_qty }}</td>
                    <td>{{ $asset->sale_amount }}</td>
                    <td>{{ $asset->depreciation }}</td>
                    <td>{{ $asset->closing_qty }}</td>
                    <td>{{ $asset->closing_amount }}</td>
                    <td>
                        <a href="{{ route('fixed_asset_register.edit', $asset->id) }}" class="btn btn-sm btn-primary">Edit</a>
                        <form action="{{ route('fixed_asset_register.destroy', $asset->id) }}" method="POST" style="display:inline;">
                            @csrf
                            @method('DELETE')
                            <button type="submit" onclick="return confirm('Are you sure?')" class="btn btn-sm btn-danger">Delete</button>
                        </form>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="15" class="text-center">No records found.</td>
                </tr>
                @endforelse
            </tbody>
        </table>
        <div class="d-flex justify-content-center mt-3">
    {{ $assets->withQueryString()->links() }}
</div>

    </form>
</div>
@endsection
