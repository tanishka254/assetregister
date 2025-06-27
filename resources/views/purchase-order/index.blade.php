@extends('layouts.app')

@section('content')
<div class="container mt-5">
    <div class="card shadow">
        <div class="card-header bg-primary text-white">
            <h4 class="mb-0">Purchase Order List</h4>
        </div>
        <div class="card-body">
            @if (session('success'))
                <div class="alert alert-success">{{ session('success') }}</div>
            @endif

            <table class="table table-bordered table-hover table-striped align-middle">
                <thead class="table-dark">
                    <tr>
                        <th>#</th>
                        <th>Vendor Name</th>
                        <th>Reference</th>
                        <th>Date</th>
                        <th>Terms</th>
                        <th>PDHR status</th>
                        <th>Actions</th>
                    </tr>
                     <tr>
            <form method="GET" action="{{ route('purchase-order.index') }}">
                <td></td>
                <td>
                    <input type="text" name="vendor_name" value="{{ request('vendor_name') }}" class="form-control">
                </td>
                <td>
                    <input type="text" name="reference" value="{{ request('reference') }}" class="form-control">
                </td>
                <td>
                    <input type="date" name="date" value="{{ request('date') }}" class="form-control">
                </td>
                <td>
                    <input type="text" name="terms" value="{{ request('terms') }}" class="form-control">
                </td>
                <td>
                    <input type="text" name="authorized_by" value="{{ request('authorized_by') }}" class="form-control">
                </td>
                <td>
                    <button type="submit" class="btn btn-sm btn-primary">Search</button>
                    <a href="{{ route('purchase-order.index') }}" class="btn btn-sm btn-secondary">Reset</a>
                </td>
            </form>
        </tr>
                </thead>
                <tbody>
                    @forelse($orders as $order)
                        <tr>
                            <td>{{ $loop->iteration }}</td>
                            <td>{{ $order->vendor->vendor_firm_name ?? 'N/A' }}</td>
                            <td>{{ $order->reference }}</td>
                            <td>{{ $order->date }}</td>
                            <td>{{ $order->terms }}</td>
                            <td>{{ $order->pdhr_status }}</td>
                            <td>
                                <a href="{{ route('purchase-order.show', $order->id) }}" class="btn btn-sm btn-info">View</a>
                                <a href="{{ route('purchase-order.edit', $order->id) }}" class="btn btn-sm btn-warning">Edit</a>
                                <form action="{{ route('purchase-order.destroy', $order->id) }}" method="POST" style="display:inline-block;" onsubmit="return confirm('Are you sure to delete?');">
                                    @csrf
                                    @method('DELETE')
                                    <button class="btn btn-sm btn-danger" type="submit">Delete</button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr><td colspan="7" class="text-center">No Purchase Orders found.</td></tr>
                    @endforelse
                </tbody>
            </table>
            <div class="d-flex justify-content-center mt-3">
    {{ $orders->withQueryString()->links() }}
</div>

        </div>
    </div>
</div>

@endsection
