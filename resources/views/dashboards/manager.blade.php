@extends('layouts.app')

@section('content')
<div class="container">
    <h2>Manager Finance Dashboard</h2>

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
                <form method="GET" action="{{ route('manager.dashboard') }}">
                    <td></td>
                    <td>
                        <input type="text" name="description" class="form-control" value="{{ request('description') }}">
                    </td>
                    <td>
                        <input type="text" name="name_of_work" class="form-control" value="{{ request('name_of_work') }}">
                    </td>
                    <td>
                        <input type="date" name="date" class="form-control" value="{{ request('date') }}">
                    </td>
                    <td>
                        <select name="manager_finance_status" class="form-control">
                            <option value="">All</option>
                            <option value="Pending" {{ request('manager_finance_status') == 'Pending' ? 'selected' : '' }}>Pending</option>
                            <option value="Approved" {{ request('manager_finance_status') == 'Approved' ? 'selected' : '' }}>Approved</option>
                            <option value="Rejected" {{ request('manager_finance_status') == 'Rejected' ? 'selected' : '' }}>Rejected</option>
                        </select>
                    </td>
                    <td>
                        <button class="btn btn-sm btn-primary" type="submit">Filter</button>
                    </td>
                </form>
            </tr>
        </thead>

        <tbody>
            @forelse($documents as $index => $doc)
                <tr>
                    <td>{{ $index + 1 }}</td>
                    <td>{{ $doc->description }}</td>
                    <td>{{ $doc->name_of_work }}</td>
                    <td>{{ $doc->date }}</td>
                    <td>{{ $doc->manager_finance_status ?? 'Pending' }}</td>
                    <td>
                        <a href="{{ route('purchase-processing.show', $doc->id) }}" class="btn btn-primary btn-sm">View</a>

                        <form action="{{ route('manager.finance.approve', $doc->id) }}" method="POST" style="display:inline-block;">
                            @csrf
                            <button class="btn btn-success btn-sm">Approve</button>
                        </form>

                        <form action="{{ route('manager.finance.reject', $doc->id) }}" method="POST" style="display:inline-block;">
                            @csrf
                            <button class="btn btn-danger btn-sm">Reject</button>
                        </form>
                    </td>
                </tr>
            @empty
                <tr><td colspan="6">No documents found.</td></tr>
            @endforelse
        </tbody>
    </table>
    <div class="d-flex justify-content-center mt-3">
    {{ $documents->withQueryString()->links() }}
</div>

</div>
@endsection

