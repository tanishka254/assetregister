@extends('layouts.app')

@section('content')
<div class="container">
    <h2 class="mb-4">PDHR Dashboard</h2>

    <div class="row">
        <!-- Purchase Order Approval -->
        <div class="col-md-6">
            <div class="card shadow">
                <div class="card-header bg-primary text-white">
                    <h5>Purchase Orders</h5>
                </div>
                <div class="card-body">
                    <p>Review and approve Purchase Orders.</p>
                    <a href="{{ route('pdhr.purchase_orders') }}" class="btn btn-primary">View Purchase Orders</a>
                </div>
            </div>
        </div>

        <!-- Purchase Processing Document Approval -->
        <div class="col-md-6">
            <div class="card shadow">
                <div class="card-header bg-success text-white">
                    <h5>Purchase Processing Documents</h5>
                </div>
                <div class="card-body">
                    <p>Review and approve Purchase Processing Documents.</p>
                    <a href="{{ route('pdhr.dashboard') }}" class="btn btn-success">View PPD Documents</a>
                </div>
            </div>
        </div>
    </div>
</div>

<div class="container mt-4">
    <div class="card shadow">
        <div class="card-header bg-primary text-white">
            <h5 class="mb-0">Purchase Order List</h5>
        </div>

        <div class="card-body">
            {{-- Search Form --}}
            <form method="GET" action="{{ route('pdhr.purchase_orders') }}" class="mb-3">
                <div class="row">
                    <div class="col">
                        <input type="text" name="vendor_name" class="form-control" placeholder="Vendor Name" value="{{ request('vendor_name') }}">
                    </div>
                    <div class="col">
                        <input type="text" name="reference" class="form-control" placeholder="Reference" value="{{ request('reference') }}">
                    </div>
                    <div class="col">
                        <input type="date" name="date" class="form-control" value="{{ request('date') }}">
                    </div>
                    <div class="col">
                        <input type="text" name="terms" class="form-control" placeholder="Terms" value="{{ request('terms') }}">
                    </div>
                    <div class="col">
    <select name="pdhr_status" class="form-control">
        <option value="">All Statuses</option>
        <option value="Pending" {{ request('pdhr_status') == 'Pending' ? 'selected' : '' }}>Pending</option>
        <option value="Approved" {{ request('pdhr_status') == 'Approved' ? 'selected' : '' }}>Approved</option>
        <option value="Rejected" {{ request('pdhr_status') == 'Rejected' ? 'selected' : '' }}>Rejected</option>
    </select>
</div>

                    <div class="col">
                        <button type="submit" class="btn btn-sm btn-primary">Search</button>
                        <a href="{{ route('pdhr.purchase_orders') }}" class="btn btn-sm btn-secondary">Reset</a>
                    </div>
                </div>
            </form>

            {{-- Data Table --}}
            <table class="table table-bordered table-striped">
                <thead class="bg-dark text-white">
                    <tr>
                        <th>#</th>
                        <th>Vendor Name</th>
                        <th>Reference</th>
                        <th>Date</th>
                        <th>Terms</th>
                        <th>PDHR Status</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($purchaseOrders as $index => $order)
                        <tr>
                            <td>{{ $index + 1 }}</td>
                            <td>{{ $order->vendor->vendor_firm_name ?? 'N/A' }}</td>
                            <td>{{ $order->reference }}</td>
                            <td>{{ $order->date }}</td>
                            <td>{{ $order->terms }}</td>
                            <td>
                                @if($order->pdhr_status)
                                    <span class="badge bg-{{ $order->pdhr_status == 'Approved' ? 'success' : 'danger' }}">
                                        {{ $order->pdhr_status }}
                                    </span>
                                @else
                                    <span class="badge bg-warning text-dark">Pending</span>
                                @endif
                            </td>
                            <td>
                                <a href="{{ route('purchase-orders.show', $order->id) }}" class="btn btn-info btn-sm">View</a>

                                @if(!$order->pdhr_status)
                                    <form method="POST" action="{{ route('pdhr.purchase.approve', $order->id) }}" class="d-inline">
                                        @csrf
                                        <button type="submit" class="btn btn-success btn-sm">Approve</button>
                                    </form>
                                    <form method="POST" action="{{ route('pdhr.purchase.reject', $order->id) }}" class="d-inline">
                                        @csrf
                                        <button type="submit" class="btn btn-danger btn-sm">Reject</button>
                                    </form>
                                @endif
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="text-center">No Purchase Orders Found</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
            <div class="d-flex justify-content-center mt-3">
    {{ $purchaseOrders->withQueryString()->links() }}
</div>

        </div>
    </div>
</div>
@endsection

