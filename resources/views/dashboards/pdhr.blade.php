@extends('layouts.app')

@section('content')
<div class="container">
    <h2 class="mb-4">PD HR Dashboard</h2>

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
@endsection
