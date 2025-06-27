@extends('layouts.app')

@section('content')
<div class="container">
    <h2>Saved Purchase Processing Documents</h2>

    @if(session('success'))
      <div class="alert alert-success">{{ session('success') }}</div>
    @endif

    <table class="table table-bordered">
        <thead>
            <tr>
                <th>ID</th>
                <th>Description</th>
                <th>Name of Work</th>
                <th>Date</th>
                <th>PD HR Status</th>
                <th>Manager Finance Status</th> 
                <th>COO Status</th>
                <th>View</th>
                <th>Actions</th>
            </tr>

            <tr>
            <form method="GET" action="{{ route('purchase-processing.index') }}">
                <td></td>
                <td><input type="text" name="description" value="{{ request('description') }}" class="form-control"></td>
                <td><input type="text" name="name_of_work" value="{{ request('name_of_work') }}" class="form-control"></td>
                <td><input type="date" name="date" value="{{ request('date') }}" class="form-control"></td>
                <td>
                    <select name="pd_hr_status" class="form-control">
                        <option value="">All</option>
                        <option value="Approved" {{ request('pd_hr_status') == 'Approved' ? 'selected' : '' }}>Approved</option>
                        <option value="Pending" {{ request('pd_hr_status') == 'Pending' ? 'selected' : '' }}>Pending</option>
                        <option value="Rejected" {{ request('pd_hr_status') == 'Rejected' ? 'selected' : '' }}>Rejected</option>
                    </select>
                </td>
                <td>
                    <select name="manager_finance_status" class="form-control">
                        <option value="">All</option>
                        <option value="Approved" {{ request('manager_finance_status') == 'Approved' ? 'selected' : '' }}>Approved</option>
                        <option value="Pending" {{ request('manager_finance_status') == 'Pending' ? 'selected' : '' }}>Pending</option>
                        <option value="Rejected" {{ request('manager_finance_status') == 'Rejected' ? 'selected' : '' }}>Rejected</option>
                    </select>
                </td>
                <td>
                    <select name="coo_status" class="form-control">
                        <option value="">All</option>
                        <option value="Approved" {{ request('coo_status') == 'Approved' ? 'selected' : '' }}>Approved</option>
                        <option value="Pending" {{ request('coo_status') == 'Pending' ? 'selected' : '' }}>Pending</option>
                        <option value="Rejected" {{ request('coo_status') == 'Rejected' ? 'selected' : '' }}>Rejected</option>
                    </select>
                </td>
                <td>
                    <button type="submit" class="btn btn-sm btn-primary">Search</button>
                </td>
                <td>
                    <a href="{{ route('purchase-processing.index') }}" class="btn btn-sm btn-secondary">Reset</a>
                </td>
            </form>
        </tr>

            
        </thead>
        <tbody>
            @foreach($documents as $doc)
            <tr>
                <td>{{ $doc->id }}</td>
                <td>{{ $doc->description }}</td>
                <td>{{ $doc->name_of_work }}</td>
                <td>{{ $doc->date }}</td>
                <td>{{ $doc->pd_hr_status }}</td>
                <td>{{ $doc->manager_finance_status }}</td>
                <td>{{ $doc->coo_status }}</td>
                <td><a href="{{ route('purchase-processing.show', $doc->id) }}" class="btn btn-primary btn-sm">View</a></td>
                <td>
             <a href="{{ route('purchase-processing.edit', $doc->id) }}" class="btn btn-primary btn-sm">Edit</a>
            <form action="{{ route('purchase-processing.destroy', $doc->id) }}" method="POST" style="display:inline-block;" onsubmit="return confirm('Are you sure?');">
                @csrf
                @method('DELETE')
                <button class="btn btn-danger btn-sm">Delete</button>
            </form>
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
