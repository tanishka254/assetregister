@extends('layouts.app')

@section('content')
<div class="container">
    <h2 class="mb-4">PD HR Dashboard</h2>

    <div class="row mb-4">
        <!-- Purchase Order Cards -->
        @php
            $poLabels = ['Pending', 'Approved', 'Rejected'];
            $poColors = ['warning', 'success', 'danger'];
            $poData = [$poCounts['pending'], $poCounts['approved'], $poCounts['rejected']];
        @endphp

        @foreach($poLabels as $index => $label)
        <div class="col-md-4 mb-3">
            <div class="card text-white bg-{{ $poColors[$index] }} shadow h-100">
                <div class="card-body d-flex flex-column justify-content-between">
                    <div>
                        <h5 class="card-title">{{ $label }} Purchase Orders</h5>
                        <p class="card-text display-6">{{ $poData[$index] }}</p>
                    </div>
                    <a href="{{ route('pdhr.purchase_orders', ['status' => strtolower($label)]) }}" class="btn btn-light btn-sm mt-3">View</a>
                    <canvas id="poChart{{ $index }}" class="mt-3" height="100"></canvas>
                </div>
            </div>
        </div>
        @endforeach
    </div>

    <div class="row mb-4">
        <!-- Purchase Processing Document Cards -->
        @php
            $ppdLabels = ['Pending', 'Approved', 'Rejected'];
            $ppdColors = ['warning', 'success', 'danger'];
            $ppdData = [$ppdCounts['pending'], $ppdCounts['approved'], $ppdCounts['rejected']];
        @endphp

        @foreach($ppdLabels as $index => $label)
        <div class="col-md-4 mb-3">
            <div class="card text-white bg-{{ $ppdColors[$index] }} shadow h-100">
                <div class="card-body d-flex flex-column justify-content-between">
                    <div>
                        <h5 class="card-title">{{ $label }} PPD</h5>
                        <p class="card-text display-6">{{ $ppdData[$index] }}</p>
                    </div>
                    <a href="{{ route('pdhr.purchase_processing', ['status' => strtolower($label)]) }}" class="btn btn-light btn-sm mt-3">View</a>
                    <canvas id="ppdChart{{ $index }}" class="mt-3" height="100"></canvas>
                </div>
            </div>
        </div>
        @endforeach
    </div>
</div>
@endsection

@section('scripts')
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
    // Colors
    const colors = ['#ffc107', '#28a745', '#dc3545'];

    // Purchase Order Charts
    @foreach($poLabels as $index => $label)
    new Chart(document.getElementById('poChart{{ $index }}'), {
        type: 'doughnut',
        data: {
            labels: ['Pending', 'Approved', 'Rejected'],
            datasets: [{
                label: 'POs',
                data: [{{ $poCounts['pending'] }}, {{ $poCounts['approved'] }}, {{ $poCounts['rejected'] }}],
                backgroundColor: colors
            }]
        },
        options: {
            plugins: {
                legend: { display: false }
            },
            cutout: '70%'
        }
    });
    @endforeach

    // Purchase Processing Document Charts
    @foreach($ppdLabels as $index => $label)
    new Chart(document.getElementById('ppdChart{{ $index }}'), {
        type: 'doughnut',
        data: {
            labels: ['Pending', 'Approved', 'Rejected'],
            datasets: [{
                label: 'PPDs',
                data: [{{ $ppdCounts['pending'] }}, {{ $ppdCounts['approved'] }}, {{ $ppdCounts['rejected'] }}],
                backgroundColor: colors
            }]
        },
        options: {
            plugins: {
                legend: { display: false }
            },
            cutout: '70%'
        }
    });
    @endforeach
</script>
@endsection
