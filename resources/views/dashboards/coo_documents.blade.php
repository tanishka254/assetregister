@extends('layouts.app')

@section('content')
<div class="container">
    <h4 class="text-center mb-3">Purchase Processing Documents</h4>

    <table class="table table-bordered">
        <thead>
            <tr>
                <th>S.No</th>
                <th>Description</th>
                <th>Name of Work</th>
                <th>Date</th>
                <th>Status</th>
                <th>Actions</th>
            </tr>
            <tr>
                <form method="GET" action="{{ route('coo.documents') }}">
                    <td></td>
                    <td><input type="text" name="description" value="{{ request('description') }}" class="form-control" /></td>
                    <td><input type="text" name="name_of_work" value="{{ request('name_of_work') }}" class="form-control" /></td>
                    <td><input type="date" name="date" value="{{ request('date') }}" class="form-control" /></td>
                    <td>
                        <select name="coo_status" class="form-control">
                            <option value="">All</option>
                            <option value="Approved" {{ request('coo_status') == 'Approved' ? 'selected' : '' }}>Approved</option>
                            <option value="Rejected" {{ request('coo_status') == 'Rejected' ? 'selected' : '' }}>Rejected</option>
                            <option value="Pending" {{ request('coo_status') == 'Pending' ? 'selected' : '' }}>Pending</option>
                        </select>
                    </td>
                    <td>
                        <button type="submit" class="btn btn-sm btn-primary">Search</button>
                        <a href="{{ route('coo.documents') }}" class="btn btn-sm btn-secondary">Reset</a>
                    </td>
                </form>
            </tr>
        </thead>
        <tbody>
            @foreach($documents as $index => $doc)
                <tr>
                    <td>{{ $index + 1 }}</td>
                    <td>{{ $doc->description }}</td>
                    <td>{{ $doc->name_of_work }}</td>
                    <td>{{ \Carbon\Carbon::parse($doc->date)->format('d-m-Y') }}</td>
                    <td>{{ $doc->coo_status ?? 'Pending' }}</td>
                    <td>
                        <a href="{{ route('purchase-processing.show', $doc->id) }}" class="btn btn-primary btn-sm">View</a>

                        @if(auth()->user()->role === 'COO')
                            <form action="{{ route('coo.approve', $doc->id) }}" method="POST" class="d-inline">
                                @csrf
                                <button type="submit" class="btn btn-success btn-sm">Approve</button>
                            </form>
                            <form action="{{ route('coo.reject', $doc->id) }}" method="POST" class="d-inline">
                                @csrf
                                <button type="submit" class="btn btn-danger btn-sm">Reject</button>
                            </form>
                        @endif
                    </td>
                </tr>
            @endforeach
        </tbody>
    </table>

    <div class="d-flex justify-content-center mt-3">
        {{ $documents->withQueryString()->links() }}
    </div>
</div>
@endsection
