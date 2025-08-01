@extends('layouts.app') {{-- or 'layouts.admin' or your main layout --}}

@section('content')
<div class="container mt-4">
    <h1 class="mb-4 text-center">User Dashboard</h1>

    <div class="row g-4">
        <!-- Purchase Order Card -->
        <div class="col-md-6">
            <div class="card shadow-sm border-0 dashboard-card">
                <div class="card-body d-flex align-items-center">
                    <i class="bi bi-cart-check display-4 me-3 text-success animated-icon"></i>
                    <div>
                        <h5 class="card-title fw-bold">Purchase Orders</h5>
                        <p class="card-text mb-1">Total Orders: <strong class="count" data-count="{{ $purchaseOrderCount }}">0</strong></p>
                        <canvas id="orderChart" height="60"></canvas>
                        <a href="{{ route('purchase-order.create') }}" class="btn btn-success btn-sm me-2 mt-2">Add Order</a>
                        <a href="{{ route('purchase-order.my') }}" class="btn btn-outline-success btn-sm mt-2">View Orders</a>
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
                        <h5 class="card-title fw-bold">Purchase Processing Document</h5>
                        <p class="card-text mb-1">Total Documents: <strong class="count" data-count="{{ $purchaseProcessingCount }}">0</strong></p>
                        <canvas id="processingChart" height="60"></canvas>
                        <a href="{{ route('purchase-processing.create') }}" class="btn btn-warning btn-sm text-white me-2 mt-2">Add Document</a>
                        <a href="{{ route('purchase-processing.my') }}" class="btn btn-outline-warning btn-sm mt-2">View Documents</a>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="row g-4 mt-4">
        <!-- PD HR Card -->
        <div class="col-md-4">
            <div class="card shadow-sm border-0 approval-card bg-light">
                <div class="card-body text-center">
                    <i class="bi bi-person-check display-4 text-info animated-icon"></i>
                    <h5 class="card-title fw-bold mt-2">PD HR</h5>
                    <p>Approved: <strong class="count" data-count="{{ $pdhrApproved }}">0</strong></p>
                    <p>Pending: <strong class="count" data-count="{{ $pdhrPending }}">0</strong></p>
                    <p>Rejected: <strong class="count" data-count="{{ $pdhrRejected }}">0</strong></p>
                    <canvas id="pdhrChart" height="60"></canvas>
                    <a href="{{ route('purchase-processing.my', ['pd_hr_status' => 'approved']) }}" class="btn btn-success btn-sm m-1 mt-2">Approved</a>
                    <a href="{{ route('purchase-processing.my', ['pd_hr_status' => 'Pending']) }}" class="btn btn-warning btn-sm m-1 mt-2">Pending</a>
                    <a href="{{ route('purchase-processing.my', ['pd_hr_status' => 'rejected']) }}" class="btn btn-danger btn-sm m-1 mt-2">Rejected</a>
                </div>
            </div>
        </div>

        <!-- Manager Finance Card -->
        <div class="col-md-4">
            <div class="card shadow-sm border-0 approval-card bg-light">
                <div class="card-body text-center">
                    <i class="bi bi-cash-stack display-4 text-success animated-icon"></i>
                    <h5 class="card-title fw-bold mt-2">Manager Finance</h5>
                    <p>Approved: <strong class="count" data-count="{{ $managerApproved }}">0</strong></p>
                    <p>Pending: <strong class="count" data-count="{{ $managerPending }}">0</strong></p>
                    <p>Rejected: <strong class="count" data-count="{{ $managerRejected }}">0</strong></p>
                    <canvas id="managerChart" height="60"></canvas>
                    <a href="{{ route('purchase-processing.my', ['manager_finance_status' => 'Approved']) }}" class="btn btn-success btn-sm m-1 mt-2">Approved</a>
                    <a href="{{ route('purchase-processing.my', ['manager_finance_status' => 'Pending']) }}" class="btn btn-warning btn-sm m-1 mt-2">Pending</a>
                    <a href="{{ route('purchase-processing.my', ['manager_finance_status' => 'Rejected']) }}" class="btn btn-danger btn-sm m-1 mt-2">Rejected</a>
                </div>
            </div>
        </div>

        <!-- COO Card -->
        <div class="col-md-4">
            <div class="card shadow-sm border-0 approval-card bg-light">
                <div class="card-body text-center">
                    <i class="bi bi-person-badge display-4 text-warning animated-icon"></i>
                    <h5 class="card-title fw-bold mt-2">COO</h5>
                    <p>Approved: <strong class="count" data-count="{{ $cooApproved }}">0</strong></p>
                    <p>Pending: <strong class="count" data-count="{{ $cooPending }}">0</strong></p>
                    <p>Rejected: <strong class="count" data-count="{{ $cooRejected }}">0</strong></p>
                    <canvas id="cooChart" height="60"></canvas>
                    <a href="{{ route('purchase-processing.my', ['coo_status' => 'Approved']) }}" class="btn btn-success btn-sm m-1 mt-2">Approved</a>
                    <a href="{{ route('purchase-processing.my', ['coo_status' => 'Pending']) }}" class="btn btn-warning btn-sm m-1 mt-2">Pending</a>
                    <a href="{{ route('purchase-processing.my', ['coo_status' => 'Rejected']) }}" class="btn btn-danger btn-sm m-1 mt-2">Rejected</a>
                </div>
            </div>
        </div>

        <div class="card text-center shadow-sm">
    <div class="card-body">
        <h5 class="card-title">PD HR (Purchase Orders)</h5>
        <p>Approved: {{ $poPDHRApprovedCount }}</p>
        <p>Pending: {{ $poPDHRPendingCount }}</p>
        <p>Rejected: {{ $poPDHRRejectedCount }}</p>
        <a href="{{ route('purchase-orders.index', ['pdhr_status' => 'approved']) }}" class="btn btn-success m-1">Approved</a>
        <a href="{{ route('purchase-orders.index', ['pdhr_status' => 'pending']) }}" class="btn btn-warning m-1">Pending</a>
        <a href="{{ route('purchase-orders.index', ['pdhr_status' => 'rejected']) }}" class="btn btn-danger m-1">Rejected</a>
    </div>
</div>


    </div>
</div>



@endsection
