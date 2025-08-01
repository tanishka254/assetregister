@extends('layouts.app')

@section('content')
<div class="container">
    <h2 class="text-center">Purchase Order Document</h2>

    <div class="mb-4">
        <strong>Vendor:</strong> {{ $order->vendor->vendor_firm_name }} <br>
        <strong>Address:</strong> {{ $order->vendor->full_address }} <br>
        <strong>Phone:</strong> {{ $order->vendor->contact_no_1 }} <br>
        <strong>Date:</strong> {{ $order->date }}
    </div>

    <div class="mb-4">
        <strong>Reference:</strong> {{ $order->reference }} <br>
        <strong>Description:</strong> {{ $order->description }} <br>
        <strong>Terms & Conditions:</strong> {{ $order->terms }} <br>
        <strong>Authorized By:</strong> {{ $order->authorized_by }}
    </div>

    <table class="table table-bordered">
        <thead>
            <tr>
                <th>Qty</th>
                <th>Item</th>
                <th>Description</th>
                <th>Unit Price</th>
                <th>GST (18%)</th>
                <th>Line Total</th>
            </tr>
        </thead>
        <tbody>
            @foreach($order->items as $item)
            <tr>
                <td>{{ $item->qty }}</td>
                <td>{{ $item->item }}</td>
                <td>{{ $item->description }}</td>
                <td>₹{{ $item->price }}</td>
                <td>₹{{ $item->gst }}</td>
                <td>₹{{ $item->line_total }}</td>
            </tr>
            @endforeach
        </tbody>
    </table>

    <div class="text-end mt-3">
        <strong>Total: ₹{{ $order->items->sum('line_total') }}</strong>
    </div>

    <p class="mt-4"><strong>Note:</strong> 1. Please send two copies of your proforma invoice.<br>
 2.Execute this order in accordance with the price , terms and conditions , and specifactions listed above.<br>
            3. Please notify us immediately if you are unable tp provide as specified.<br>
            4.With the acceptance of this purchase order , the supplier agreed to abide by the anti-bribery policy of ASA and further undertakes that it will promptly report any violation or potential violation of the same by any person to goodgovernance@asabhopal.org<br>
            5.Any dispute or cause of action which arises in connection with the purchase order shall be subject to the jurisdiction of the courts at Bhopal, Madhya Pradesh.</p>
            <a href="{{ route('purchase-order.download', $order->id) }}" class="btn btn-primary ms-2">Download PDF</a>
            <a href="{{ route('purchase-orders.create') }}" class="btn btn-primary">
    New Purchase Order
</a>

</div>
@endsection
