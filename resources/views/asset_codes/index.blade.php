@extends('layouts.admin')

@section('content')
<h2 class="mb-4">Asset Code List</h2>
<a href="{{ route('asset_codes.download') }}" class="btn btn-success mb-3">Download Asset Code List (Excel)</a>
@if(session('success'))
    <div class="alert alert-success">{{ session('success') }}</div>
@endif

<form action="{{ route('asset_codes.import') }}" method="POST" enctype="multipart/form-data" class="mb-4">
    @csrf
    <div class="d-flex">
        <input type="file" name="excel_file" class="form-control me-2" required>
        <button type="submit" class="btn btn-primary">Import Excel</button>
    </div>
</form>


<form method="GET" action="{{ route('asset_codes.index') }}">
<table class="table table-bordered table-striped">
    <thead>
        <tr>
            <th>S.No</th>
            <th>State</th>
            <th>Office Type</th>
            <th>Name</th>
            <th>Item Type</th>
            <th>Item Name</th>
            <th>Item Code</th>
            <th>Project</th>
            <th>Qty</th>
            <th>Grand Total</th>
            <th>Vendor</th>
            <th>Bill No</th>
            <th>Date</th>
            <th>Remark</th>
            <th>Action</th>
        </tr>

        <tr>
            <td></td> <!-- S.No -->
            <td>
                <select name="state" class="form-control">
                    <option value="">All</option>
                    <option value="MP" {{ request('state') == 'MP' ? 'selected' : '' }}>Madhya Pradesh</option>
                    <option value="MH" {{ request('state') == 'MH' ? 'selected' : '' }}>Maharashtra</option>
                    <option value="OD" {{ request('state') == 'OD' ? 'selected' : '' }}>Odisha</option>
                    <option value="UP" {{ request('state') == 'UP' ? 'selected' : '' }}>Uttar Pradesh</option>
                    <option value="CG" {{ request('state') == 'CG' ? 'selected' : '' }}>Chhattisgarh</option>
                    <option value="JH" {{ request('state') == 'JH' ? 'selected' : '' }}>Jharkhand</option>
                    <option value="BR" {{ request('state') == 'BR' ? 'selected' : '' }}>Bihar</option>
                </select>
            <td>
                <select name="office_type" class="form-control">
                    <option value="">All</option>
                    <option value="fco" {{ request('office_type') == 'fco' ? 'selected' : '' }}>FCO</option>
                    <option value="to" {{ request('office_type') == 'to' ? 'selected' : '' }}>TO</option>
                    <option value="fpo" {{ request('office_type') == 'fpo' ? 'selected' : '' }}>FPO</option>
                    <option value="pmu" {{ request('office_type') == 'pmu' ? 'selected' : '' }}>PMU</option>
                    <option value="ho" {{ request('office_type') == 'ho' ? 'selected' : '' }}>HO</option>
                </select>
            </td>
            <td><input type="text" name="office_name" class="form-control" value="{{ request('office_name') }}"></td>
            <td><input type="text" name="item_type" class="form-control" value="{{ request('item_type') }}"></td>
            <td><input type="text" name="item_name" class="form-control" value="{{ request('item_name') }}"></td>
            <td><input type="text" name="item_code" class="form-control" value="{{ request('item_code') }}"></td>
            <td><input type="text" name="project_id" class="form-control" value="{{ request('project_id') }}"></td>
            <td><input type="text" name="qty" class="form-control" value="{{ request('qty') }}"></td>
            <td><input type="text" name="g_total" class="form-control" value="{{ request('g_total') }}"></td>
            <td><input type="text" name="vendor_name" class="form-control" value="{{ request('vendor_name') }}"></td>
            <td><input type="text" name="bill_no" class="form-control" value="{{ request('bill_no') }}"></td>
            <td><input type="date" name="date" class="form-control" value="{{ request('date') }}"></td>
            <td><input type="text" name="remark" class="form-control" value="{{ request('remark') }}"></td>
            <td>
                <button class="btn btn-sm btn-primary">Search</button>
                <a href="{{ route('asset_codes.index') }}" class="btn btn-sm btn-secondary">Reset</a>
            </td>
        </tr>
    </thead>

    <tbody>
        @foreach ($assets as $index => $asset)
        <tr>
            <td>{{ $loop->iteration }}</td>
            <td>{{ $asset->state }}</td>
            <td>{{ strtoupper($asset->office_type) }}</td>
            <td>{{ $asset->office_name }}</td>
            <td>{{ $asset->item_type }}</td>
            <td>{{ $asset->item_name }}</td>
            <td>{{ $asset->item_code }}</td>
            <td>{{ $asset->project_id }}</td>
            <td>{{ $asset->qty }}</td>
            <td>{{ $asset->g_total }}</td>
            <td>{{ $asset->vendor->vendor_firm_name ?? 'N/A' }}</td>
            <td>{{ $asset->bill_no }}</td>
            <td>{{ \Carbon\Carbon::parse($asset->date)->format('d-m-Y') }}</td>
            <td>{{ $asset->remark }}</td>
            <td>
                <a href="{{ route('asset_codes.edit', $asset->id) }}" class="btn btn-sm btn-primary">Edit</a>
                <form action="{{ route('asset_codes.destroy', $asset->id) }}" method="POST" style="display:inline-block;">
                    @csrf
                    @method('DELETE')
                    <button class="btn btn-sm btn-danger" onclick="return confirm('Are you sure?')">Delete</button>
                </form>
            </td>
        </tr>
        @endforeach
    </tbody>
</table>

<div class="d-flex justify-content-center mt-3">
    {{ $assets->withQueryString()->links() }}
</div>
</form>
@endsection
