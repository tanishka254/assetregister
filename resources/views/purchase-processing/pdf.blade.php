<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Purchase Processing Document</title>
    <style>
        body { font-family: sans-serif; font-size: 12px; margin: 20px; }
        h4, h5 { text-align: center; margin: 5px 0; }
        table { width: 100%; border-collapse: collapse; margin-top: 10px; }
        th, td { border: 1px solid #000; padding: 5px; text-align: left; }
        .text-center { text-align: center; }
        .text-end { text-align: right; }
        .fw-bold { font-weight: bold; }
        .section { margin-top: 20px; }
    </style>
</head>
<body>

<h4>Action for Social Advancement (ASA) Bhopal</h4>
<h5>Purchase Processing Document</h5>

<p><strong>Description:</strong> {{ $purchase->description }}</p>
<p><strong>Name of Work:</strong> {{ $purchase->name_of_work }}</p>
<p><strong>Date:</strong> {{ \Carbon\Carbon::parse($purchase->date)->format('d-m-Y') }}</p>

<!-- Vendors -->
<div class="section">
    <h5>Vendors</h5>
    <table>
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
</div>

<!-- Items -->
<div class="section">
    <h5>Items</h5>
    <table>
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
                    <td class="fw-bold">{{ $total }}</td>
                @endforeach
            </tr>
        </tbody>
        <tfoot>
            <tr>
                <td colspan="4" class="text-end fw-bold">Payment Terms</td>
                @foreach($purchase->vendors as $vendor)
                    <td colspan="2">{{ $vendor->payment_terms ?? '-' }}</td>
                @endforeach
            </tr>
            <tr>
                <td colspan="4" class="text-end fw-bold">Status</td>
                @foreach($purchase->vendors as $vendor)
                    <td colspan="2">{{ $vendor->status ?? '-' }}</td>
                @endforeach
            </tr>
        </tfoot>
    </table>
</div>

<!-- Comment -->
@if($purchase->comment)
    <div class="section">
        <p><strong>Comment:</strong> {{ $purchase->comment }}</p>
    </div>
@endif

<!-- Approval Section -->
<div class="section">
    <h5>Approval Section</h5>
    <table>
        <thead>
            <tr>
                <th>PD HR</th>
                <th>Manager Finance</th>
                <th>COO</th>
            </tr>
        </thead>
        <tbody>
            <tr>
                <td>{{ $purchase->approval_pd_hr ?? 'Pending' }}</td>
                <td>{{ $purchase->approval_finance ?? 'Pending' }}</td>
                <td>{{ $purchase->approval_coo ?? 'Pending' }}</td>
            </tr>
        </tbody>
    </table>
</div>

</body>
</html>
