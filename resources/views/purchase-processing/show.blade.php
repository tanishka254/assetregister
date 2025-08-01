@extends('layouts.app')

@section('content')
<div class="container">
    <h4 class="text-center mb-3">Action for Social Advancement (ASA) Bhopal</h4>
    <h5 class="text-center mb-4">Purchase Processing Document</h5>

    <p><strong>Description:</strong> {{ $purchase->description }}</p>
    <p><strong>Name of Work:</strong> {{ $purchase->name_of_work }}</p>
    <p><strong>Date:</strong> {{ \Carbon\Carbon::parse($purchase->date)->format('d-m-Y') }}</p>

    <h5 class="mt-4">Vendors</h5>
    <table class="table table-bordered">
        <thead>
            <tr>
                <th>Vendor Name</th>
                <th>Contact Number</th>
                <th>Full Address</th>
            </tr>
        </thead>
        <tbody>
            @foreach($purchase->vendors as $vendor)
                <tr>
                    <td>{{ $vendor->vendor->vendor_firm_name ?? 'N/A' }}</td>
                    <td>{{ $vendor->number ?? '-' }}</td>
                    <td>{{ $vendor->address ?? '-' }}</td>
                    
                </tr>
            @endforeach
        </tbody>
    </table>

    <h5 class="mt-4">Items</h5>
    <table class="table table-bordered">
        <thead>
            <tr>
                <th>Item</th>
                <th>Specification</th>
                <th>Quantity</th>
                <th>Unit</th>
                @foreach($purchase->vendors as $vendor)
                    <th colspan="2">{{ $vendor->vendor->vendor_firm_name ?? 'Vendor' }}</th>
                @endforeach
            </tr>
            <tr>
                <th colspan="4"></th>
                @foreach($purchase->vendors as $vendor)
                    <th>Unit Rate</th>
                    <th>Value</th>
                @endforeach
            </tr>
        </thead>
        <tbody>
            @php $vendorTotals = array_fill(0, count($purchase->vendors), 0); @endphp
            @foreach($purchase->items as $item)
                @php $vendorData = json_decode($item->vendor_data, true); @endphp
                <tr>
                    <td>{{ $item->item }}</td>
                    <td>{{ $item->specification }}</td>
                    <td>{{ $item->quantity }}</td>
                    <td>{{ $item->unit }}</td>
                    @foreach($purchase->vendors as $index => $vendor)
                        @php
                            $data = $vendorData[$index] ?? ['unit_rate' => '-', 'value' => '-'];
                            $unitRate = $data['unit_rate'] ?? '-';
                            $value = $data['value'] ?? '-';
                            $numericValue = is_numeric($value) ? $value : 0;
                            $vendorTotals[$index] += $numericValue;
                        @endphp
                        <td>{{ $unitRate }}</td>
                        <td>{{ $value }}</td>
                    @endforeach
                </tr>
            @endforeach

            <!-- Total Row -->
            <tr>
                <td colspan="4" class="text-end fw-bold">Total</td>
                @foreach($vendorTotals as $total)
                    <td></td>
                    <td><strong>{{ $total }}</strong></td>
                @endforeach
            </tr>
        </tbody>
        <tfoot>
    <tr>
        <td colspan="4" class="text-end pe-3">Payment Terms</td>
        @foreach($purchase->vendors as $vendor)
            <td colspan="2">{{ $vendor->payment_terms ?? '-' }}</td>
        @endforeach
    </tr>
    <tr>
        <td colspan="4" class="text-end pe-3">Status</td>
        @foreach($purchase->vendors as $vendor)
            <td colspan="2">{{ $vendor->status ?? '-' }}</td>
        @endforeach
    </tr>
    
</tfoot>

        

    </table>
    <div class="alert alert-info mt-3">
            <strong>Comment:</strong> {{ $purchase->comment }}
    </div>
    
    
    

    

   
    <a href="{{ route('purchase-processing.downloadPDF', $purchase->id) }}" class="btn btn-primary mb-3">
    Download PDF
</a>
<a href="{{ route('purchase-processing.create') }}" class="btn btn-success">
    New Purchase Processing Document
</a>


</div>
@endsection
