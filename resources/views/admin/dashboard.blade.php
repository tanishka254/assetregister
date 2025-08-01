@extends('layouts.admin')

@section('content')
<div class="container mt-4">
    <h1 class="mb-4 text-center">Admin Dashboard</h1>

    <div class="row g-4">

        <!-- Vendor Registration Card -->
        <div class="col-md-6">
            <div class="card shadow-sm border-0 dashboard-card">
                <div class="card-body d-flex align-items-center">
                    <i class="bi bi-person-lines-fill display-4 me-3 text-primary animated-icon"></i>
                    <div>
                        <h5 class="card-title fw-bold">Vendor Registration</h5>
                        <p class="card-text mb-1">Total Vendors: <strong class="count" data-count="{{ $vendorCount }}">0</strong></p>
                        <canvas id="vendorChart" height="60"></canvas>
                        <a href="{{ route('vendor.create') }}" class="btn btn-primary btn-sm me-2 mt-2">Add</a>
                        <a href="{{ route('vendors.index') }}" class="btn btn-outline-primary btn-sm mt-2">View</a>
                    </div>
                </div>
            </div>
        </div>

        <!-- Purchase Order Card -->
        <div class="col-md-6">
            <div class="card shadow-sm border-0 dashboard-card">
                <div class="card-body d-flex align-items-center">
                    <i class="bi bi-cart-check display-4 me-3 text-success animated-icon"></i>
                    <div>
                        <h5 class="card-title fw-bold">Purchase Orders</h5>
                        <p class="card-text mb-1">Total Orders: <strong class="count" data-count="{{ $purchaseOrderCount }}">0</strong></p>
                        <canvas id="orderChart" height="60"></canvas>
                        <a href="{{ route('purchase-order.create') }}" class="btn btn-success btn-sm me-2 mt-2">Add</a>
                        <a href="{{ route('purchase-order.index') }}" class="btn btn-outline-success btn-sm mt-2">View</a>
                    </div>
                </div>
            </div>
        </div>

        <!-- Purchase Processing Card -->
        <div class="col-md-6">
            <div class="card shadow-sm border-0 dashboard-card">
                <div class="card-body d-flex align-items-center">
                    <i class="bi bi-file-earmark-text display-4 me-3 text-warning animated-icon"></i>
                    <div>
                        <h5 class="card-title fw-bold">Purchase Processing</h5>
                        <p class="card-text mb-1">Total Documents: <strong class="count" data-count="{{ $purchaseProcessingCount }}">0</strong></p>
                        <canvas id="processingChart" height="60"></canvas>
                        <a href="{{ route('purchase-processing.create') }}" class="btn btn-warning btn-sm text-white me-2 mt-2">Add</a>
                        <a href="{{ route('purchase-processing.index') }}" class="btn btn-outline-warning btn-sm mt-2">View</a>
                    </div>
                </div>
            </div>
        </div>

        <!-- Fixed Asset Register Card -->
        <div class="col-md-6">
            <div class="card shadow-sm border-0 dashboard-card">
                <div class="card-body d-flex align-items-center">
                    <i class="bi bi-archive display-4 me-3 text-danger animated-icon"></i>
                    <div>
                        <h5 class="card-title fw-bold">Fixed Asset Register</h5>
                        <p class="card-text mb-1">Total Assets: <strong class="count" data-count="{{ $fixedAssetCount }}">0</strong></p>
                        <canvas id="assetChart" height="60"></canvas>
                        <a href="{{ route('fixed_asset_register.create') }}" class="btn btn-danger btn-sm me-2 mt-2">Add</a>
                        <a href="{{ route('fixed_asset_register.index') }}" class="btn btn-outline-danger btn-sm mt-2">View</a>
                    </div>
                </div>
            </div>
        </div>

        <div class="row g-4 mt-4">

    <!-- PD HR Card -->
    <div class="row g-4 mt-4">
     <h1 class="mb-4 text-center">Purchase Processing Document</h1>
    <!-- PD HR Card -->
    <div class="col-md-4">
        <div class="card shadow-sm border-0 approval-card">
            <div class="card-body text-center">
                <i class="bi bi-person-check display-4 text-info animated-icon"></i>
                <h5 class="card-title fw-bold mt-2">PD HR</h5>
                <p>Approved: <strong class="count" data-count="{{ $pdhrApproved }}">0</strong></p>
                <p>Pending: <strong class="count" data-count="{{ $pdhrPending }}">0</strong></p>
                <p>Rejected: <strong class="count" data-count="{{ $pdhrRejected }}">0</strong></p>
                <canvas id="pdhrChart" height="60"></canvas>
                <a href="{{ route('purchase-processing.index', ['pd_hr_status' => 'approved']) }}" class="btn btn-success btn-sm m-1 mt-2">View Approved</a>
                <a href="{{ route('purchase-processing.index', ['pd_hr_status' => 'Pending']) }}" class="btn btn-warning btn-sm m-1 mt-2">View Pending</a>
                <a href="{{ route('purchase-processing.index', ['pd_hr_status' => 'rejected']) }}" class="btn btn-danger btn-sm m-1 mt-2">View Rejected</a>
            </div>
        </div>
    </div>

    <!-- Manager Finance Card -->
    <div class="col-md-4">
        <div class="card shadow-sm border-0 approval-card">
            <div class="card-body text-center">
                <i class="bi bi-cash-stack display-4 text-success animated-icon"></i>
                <h5 class="card-title fw-bold mt-2">Manager Finance</h5>
                <p>Approved: <strong class="count" data-count="{{ $managerApproved }}">0</strong></p>
                <p>Pending: <strong class="count" data-count="{{ $managerPending }}">0</strong></p>
                <p>Rejected: <strong class="count" data-count="{{ $managerRejected }}">0</strong></p>
                <canvas id="managerChart" height="60"></canvas>
                <a href="{{ route('purchase-processing.index', ['manager_finance_status' => 'Approved']) }}" class="btn btn-success btn-sm m-1 mt-2">View Approved</a>
                <a href="{{ route('purchase-processing.index', ['manager_finance_status' => 'Pending']) }}" class="btn btn-warning btn-sm m-1 mt-2">View Pending</a>
                <a href="{{ route('purchase-processing.index', ['manager_finance_status' => 'Rejected']) }}" class="btn btn-danger btn-sm m-1 mt-2">View Rejected</a>
            </div>
        </div>
    </div>

    <!-- COO Card -->
    <div class="col-md-4">
        <div class="card shadow-sm border-0 approval-card">
            <div class="card-body text-center">
                <i class="bi bi-person-badge display-4 text-warning animated-icon"></i>
                <h5 class="card-title fw-bold mt-2">COO</h5>
                <p>Approved: <strong class="count" data-count="{{ $cooApproved }}">0</strong></p>
                <p>Pending: <strong class="count" data-count="{{ $cooPending }}">0</strong></p>
                <p>Rejected: <strong class="count" data-count="{{ $cooRejected }}">0</strong></p>
                <canvas id="cooChart" height="60"></canvas>
                <a href="{{ route('purchase-processing.index', ['coo_status' => 'Approved']) }}" class="btn btn-success btn-sm m-1 mt-2">View Approved</a>
                <a href="{{ route('purchase-processing.index', ['coo_status' => 'Pending']) }}" class="btn btn-warning btn-sm m-1 mt-2">View Pending</a>
                <a href="{{ route('purchase-processing.index', ['coo_status' => 'Rejected']) }}" class="btn btn-danger btn-sm m-1 mt-2">View Rejected</a>
            </div>
        </div>
    </div>

    <!-- Purchase Order PD HR Card -->
<div class="col-md-4">
     <h1 class="mb-4 text-center">Purchase Order</h1>
    <div class="card shadow-sm border-0 approval-card bg-light">
        <div class="card-body text-center">
            <h5 class="card-title fw-bold">PO - PD HR</h5>
            <p>Approved: <strong>{{ $pdhrApprovedPO }}</strong></p>
            <p>Pending: <strong>{{ $pdhrPendingPO }}</strong></p>
            <p>Rejected: <strong>{{ $pdhrRejectedPO }}</strong></p>
            <a href="{{ route('purchase-order.index', ['pdhr_status' => 'approved']) }}" class="btn btn-success btn-sm m-1">Approved</a>
            <a href="{{ route('purchase-order.index', ['pdhr_status' => 'Pending']) }}" class="btn btn-warning btn-sm m-1">Pending</a>
            <a href="{{ route('purchase-order.index', ['pdhr_status' => 'rejected']) }}" class="btn btn-danger btn-sm m-1">Rejected</a>
        </div>
    </div>
</div>

</div>

</div>


    </div>
</div>

<style>
    .dashboard-card {
        background: linear-gradient(135deg, #e0f0ff, #f9faff);
        transition: transform 0.3s, box-shadow 0.3s;
        border-radius: 1rem;
    }

    .dashboard-card:hover {
        transform: translateY(-5px);
        box-shadow: 0 12px 25px rgba(0, 0, 0, 0.15);
    }

    .animated-icon {
        transition: transform 0.3s;
    }

    .dashboard-card:hover .animated-icon {
        animation: bounce 1s infinite;
    }

    @keyframes bounce {
        0%, 20%, 50%, 80%, 100% { transform: translateY(0); }
        40% { transform: translateY(-10px); }
        60% { transform: translateY(-5px); }
    }

    .approval-card {
        background: linear-gradient(135deg, #e0f7ff, #f9faff);
        transition: transform 0.3s, box-shadow 0.3s;
        border-radius: 1rem;
    }

    .approval-card:hover {
        transform: translateY(-5px);
        box-shadow: 0 12px 25px rgba(0, 0, 0, 0.15);
    }

    .animated-icon {
        transition: transform 0.3s;
    }

    .approval-card:hover .animated-icon {
        animation: bounce 1s infinite;
    }

    @keyframes bounce {
        0%, 20%, 50%, 80%, 100% { transform: translateY(0); }
        40% { transform: translateY(-10px); }
        60% { transform: translateY(-5px); }
    }
</style>

<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
    // Animate counters
    document.querySelectorAll('.count').forEach(function(counter) {
        let updateCount = () => {
            let target = +counter.getAttribute('data-count');
            let count = +counter.innerText;

            let increment = target / 60;

            if(count < target) {
                counter.innerText = Math.ceil(count + increment);
                setTimeout(updateCount, 20);
            } else {
                counter.innerText = target;
            }
        };
        updateCount();
    });

    // Example data for charts
    const dummyData = [10, 20, 15, 30, 25];

    new Chart(document.getElementById('vendorChart'), {
        type: 'bar',
        data: { labels: ['Jan', 'Feb', 'Mar', 'Apr', 'May'], datasets: [{ data: dummyData, backgroundColor: '#0d6efd' }] },
        options: { plugins: { legend: { display: false } }, scales: { y: { display: false }, x: { display: false } } }
    });

    new Chart(document.getElementById('orderChart'), {
        type: 'line',
        data: { labels: ['Jan', 'Feb', 'Mar', 'Apr', 'May'], datasets: [{ data: dummyData, borderColor: '#198754', tension: 0.4, fill: false }] },
        options: { plugins: { legend: { display: false } }, scales: { y: { display: false }, x: { display: false } } }
    });

    new Chart(document.getElementById('processingChart'), {
        type: 'bar',
        data: { labels: ['Jan', 'Feb', 'Mar', 'Apr', 'May'], datasets: [{ data: dummyData, backgroundColor: '#ffc107' }] },
        options: { plugins: { legend: { display: false } }, scales: { y: { display: false }, x: { display: false } } }
    });

    new Chart(document.getElementById('assetChart'), {
        type: 'line',
        data: { labels: ['Jan', 'Feb', 'Mar', 'Apr', 'May'], datasets: [{ data: dummyData, borderColor: '#dc3545', tension: 0.4, fill: false }] },
        options: { plugins: { legend: { display: false } }, scales: { y: { display: false }, x: { display: false } } }
    });


    const dummyApprovalData = [5, 15, 10, 20, 12];

    new Chart(document.getElementById('pdhrChart'), {
        type: 'bar',
        data: {
            labels: ['Jan', 'Feb', 'Mar', 'Apr', 'May'],
            datasets: [{ data: dummyApprovalData, backgroundColor: '#0dcaf0' }]
        },
        options: {
            plugins: { legend: { display: false } },
            scales: { y: { display: false }, x: { display: false } }
        }
    });

    new Chart(document.getElementById('managerChart'), {
        type: 'line',
        data: {
            labels: ['Jan', 'Feb', 'Mar', 'Apr', 'May'],
            datasets: [{ data: dummyApprovalData, borderColor: '#198754', tension: 0.4, fill: false }]
        },
        options: {
            plugins: { legend: { display: false } },
            scales: { y: { display: false }, x: { display: false } }
        }
    });

    new Chart(document.getElementById('cooChart'), {
        type: 'bar',
        data: {
            labels: ['Jan', 'Feb', 'Mar', 'Apr', 'May'],
            datasets: [{ data: dummyApprovalData, backgroundColor: '#ffc107' }]
        },
        options: {
            plugins: { legend: { display: false } },
            scales: { y: { display: false }, x: { display: false } }
        }
    });
</script>
@endsection
