@extends('layouts.app')

@section('content')
<div class="container mt-4">
     <a href="{{ route('fixed_asset_register.download') }}" class="btn btn-success mb-3">Download Excel</a>
<a href="{{ route('fixed-asset-register.import') }}" class="btn btn-primary">Import Excel</a>

    <h3 class="mb-4">Fixed Asset Register List</h3>
    
   


    @if(session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif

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
                <th>Closing Amt</th>
                <th>Actions</th>
            </tr>
        </thead>
        
        <tbody>
            @foreach($assets as $asset)
            <tr>
                <td>{{ $asset->s_no }}</td>
                <td>{{ $asset->opening_qty }}</td>
                <td>{{ $asset->opening_amount }}</td>
                <td>{{ $asset->vendor->vendor_firm_name ?? 'N/A' }}</td>
                <td>{{ $asset->assetCode->project_id ?? 'N/A' }}</td>

                <td>{{ $asset->asset_code }}</td>
                <td>{{ $asset->invoice_no }}</td>
                <td>{{ $asset->location }}</td>
                <td>{{ $asset->purchase_qty }}</td>
                <td>{{ $asset->purchase_amount }}</td>
                <td>{{ $asset->sale_qty }}</td>
                <td>{{ $asset->sale_amount }}</td>
                <td>{{ $asset->depreciation }}</td>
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
            @endforeach
        </tbody>
    </table>
    <div class="d-flex justify-content-center mt-3">
    {{ $assets->withQueryString()->links() }}
</div>

</div>
@endsection
