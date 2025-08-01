@extends('layouts.app')

@section('content')
<div class="container">
    <h4 class="mb-4">Pending Purchase Processing Documents</h4>

    <table class="table table-bordered">
        <thead class="bg-secondary text-white">
            <tr>
                <th>ID</th>
                <th>Description</th>
                <th>Name of Work</th>
                <th>Date</th>
                <th>Status</th>
                <th>View</th>
                <th>Action</th>
            </tr>
        </thead>
        <tbody>
            @forelse($documents as $document)
                <tr>
                    <td>{{ $document->id }}</td>
                    <td>{{ $document->description }}</td>
                    <td>{{ $document->name_of_work }}</td>
                    <td>{{ $document->date }}</td>
                    <td>{{ $document->pd_hr_status ?? 'Pending' }}</td>
                    <td>
                        <a href="{{ route('documents.show', $document->id) }}" class="btn btn-info btn-sm">View</a>
                    </td>
                    <td>
                        <form method="POST" action="{{ route('pdhr.ppd.approve', $document->id) }}" class="d-inline">
                            @csrf
                            <button class="btn btn-success btn-sm">Approve</button>
                        </form>
                        <form method="POST" action="{{ route('pdhr.ppd.reject', $document->id) }}" class="d-inline">
                            @csrf
                            <button class="btn btn-danger btn-sm">Reject</button>
                        </form>
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="7" class="text-center">No pending documents</td>
                </tr>
            @endforelse
        </tbody>
    </table>
    <div class="d-flex justify-content-center mt-3">
    {{ $documents->withQueryString()->links() }}
</div>
</div>
@endsection
