@extends('layouts.app')

@section('content')
<div class="container">
    <h2 class="mb-4">PD HR Dashboard</h2>
    <div class="container">
    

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
                   <a href="{{ route('pdhr.ppd_documents') }}" class="btn btn-success">View PPD Documents</a>

                </div>
            </div>
        </div>
    </div>
</div>
    {{-- Flash Messages --}}
    @if(session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif
    @if(session('error'))
        <div class="alert alert-danger">{{ session('error') }}</div>
    @endif
    <h4 class="mb-4"> Purchase Processing Documents</h4>

    {{-- Search Form --}}
    <form method="GET" action="{{ route('pdhr.dashboard') }}">
        <table class="table table-bordered">
            <thead>
                <tr>
                    <th>S.No</th>
                    <th><input type="text" name="description" class="form-control" placeholder="Description" value="{{ request('description') }}"></th>
                    <th><input type="text" name="name_of_work" class="form-control" placeholder="Name of Work" value="{{ request('name_of_work') }}"></th>
                    <th><input type="date" name="date" class="form-control" value="{{ request('date') }}"></th>
                    <th>
                        <select name="pd_hr_status" class="form-control">
                            <option value="">All</option>
                            <option value="Pending" {{ request('pd_hr_status') == 'Pending' ? 'selected' : '' }}>Pending</option>
                            <option value="Approved" {{ request('pd_hr_status') == 'Approved' ? 'selected' : '' }}>Approved</option>
                            <option value="Rejected" {{ request('pd_hr_status') == 'Rejected' ? 'selected' : '' }}>Rejected</option>
                        </select>
                    </th>
                    <th><button type="submit" class="btn btn-primary btn-sm">Filter</button></th>
                </tr>
                <tr>
                    <th>S.No</th>
                    <th>Description</th>
                    <th>Name of Work</th>
                    <th>Date</th>
                    <th>Status</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                @forelse($documents as $index => $doc)
                    <tr>
                        <td>{{ $index + 1 }}</td>
                        <td>{{ $doc->description }}</td>
                        <td>{{ $doc->name_of_work }}</td>
                        <td>{{ $doc->date }}</td>
                        <td>{{ $doc->pd_hr_status ?? 'Pending' }}</td>
                        <td>
                            <a href="{{ route('purchase-processing.show', $doc->id) }}" class="btn btn-info btn-sm">View</a>

                            <form action="{{ route('documents.approve', $doc->id) }}" method="POST" style="display:inline-block;">
                                @csrf
                                <button class="btn btn-success btn-sm">Approve</button>
                            </form>

                            <form action="{{ route('documents.reject', $doc->id) }}" method="POST" style="display:inline-block;">
                                @csrf
                                <button class="btn btn-danger btn-sm">Reject</button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="6" class="text-center">No documents found</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </form>
</div>
@endsection 
