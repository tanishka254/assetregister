@extends('layouts.app')

@section('content')
<div class="container">
    <h4 class="text-center mb-4">COO Dashboard</h4>

    <div class="row justify-content-center">
        <div class="col-md-4">
            <div class="card shadow-sm text-center">
                <div class="card-body">
                    <canvas id="pendingChart" height="100"></canvas>
                    <h5 class="mt-3">Pending</h5>
                    <p>{{ $pendingCount }}</p>
                    <a href="{{ route('coo.documents', ['status' => 'Pending']) }}" class="btn btn-outline-warning btn-sm">View</a>
                </div>
            </div>
        </div>

        <div class="col-md-4">
            <div class="card shadow-sm text-center">
                <div class="card-body">
                    <canvas id="approvedChart" height="100"></canvas>
                    <h5 class="mt-3">Approved</h5>
                    <p>{{ $approvedCount }}</p>
                    <a href="{{ route('coo.documents', ['status' => 'Approved']) }}" class="btn btn-outline-success btn-sm">View</a>
                </div>
            </div>
        </div>

        <div class="col-md-4">
            <div class="card shadow-sm text-center">
                <div class="card-body">
                    <canvas id="rejectedChart" height="50"></canvas>
                    <h5 class="mt-3">Rejected</h5>
                    <p>{{ $rejectedCount }}</p>
                    <a href="{{ route('coo.documents', ['status' => 'Rejected']) }}" class="btn btn-outline-danger btn-sm">View</a>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

@section('scripts')
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
    const total = {{ $pendingCount + $approvedCount + $rejectedCount }};

    new Chart(document.getElementById('pendingChart'), {
        type: 'doughnut',
        data: {
            labels: ['Pending', 'Others'],
            datasets: [{
                data: [{{ $pendingCount }}, total - {{ $pendingCount }}],
                backgroundColor: ['#ffc107', '#e9ecef']
            }]
        },
        options: {
            cutout: '70%',
            plugins: { legend: { display: false } }
        }
    });

    new Chart(document.getElementById('approvedChart'), {
        type: 'doughnut',
        data: {
            labels: ['Approved', 'Others'],
            datasets: [{
                data: [{{ $approvedCount }}, total - {{ $approvedCount }}],
                backgroundColor: ['#28a745', '#e9ecef']
            }]
        },
        options: {
            cutout: '50%',
            plugins: { legend: { display: false } }
        }
    });

    new Chart(document.getElementById('rejectedChart'), {
        type: 'doughnut',
        data: {
            labels: ['Rejected', 'Others'],
            datasets: [{
                data: [{{ $rejectedCount }}, total - {{ $rejectedCount }}],
                backgroundColor: ['#dc3545', '#e9ecef']
            }]
        },
        options: {
            cutout: '70%',
            plugins: { legend: { display: false } }
        }
    });
</script>
@endsection
