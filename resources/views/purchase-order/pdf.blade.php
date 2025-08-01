<!DOCTYPE html>
<html>
<head>
    <div style="width: 100%; position: relative; margin-bottom: 30px;">
    <img src="{{ public_path('images/logo-left.jpeg') }}" style="position: absolute; left: 0; top: 0; height: 60px;">
    <img src="{{ public_path('images/logo-right.jpeg') }}" style="position: absolute; right: 0; top: 0; height: 60px;">
</div>
    <title>Purchase Order</title>
    <style>
        body { font-family: DejaVu Sans; font-size: 12px; }
        h2 { text-align: center; }
        table { width: 100%; border-collapse: collapse; margin-top: 20px; }
        th, td { border: 1px solid #000; padding: 5px; }
    </style>
</head>
<!-- filepath: resources/views/purchase-order/pdf.blade.php -->
<!-- filepath: resources/views/purchase-order/pdf.blade.php -->

<!-- ...existing PDF content... -->
<!-- ...existing PDF content... -->
<body>
    <h2>Purchase Order #{{ $order->id }}</h2>
    <p><strong>Vendor:</strong> {{ $order->vendor->name }}<br>
       <strong>Address:</strong> {{ $order->vendor->full_address }}<br>
       <strong>Phone:</strong> {{ $order->vendor->contact_no_1 }}</p>
    <p><strong>Date:</strong> {{ $order->date }}<br>
       <strong>Reference:</strong> {{ $order->reference }}</p>
    <p><strong>Description:</strong> {{ $order->description }}</p>

    <table>
        <thead>
            <tr>
                <th>Qty</th>
                <th>Item</th>
                <th>Description</th>
                <th>Price</th>
                <th>GST (%)</th>
                <th>Total</th>
            </tr>
        </thead>
        <tbody>
            @foreach ($order->items as $item)
            <tr>
                <td>{{ $item->qty }}</td>
                <td>{{ $item->item }}</td>
                <td>{{ $item->description }}</td>
                <td>{{ $item->price }}</td>
                <td>{{ $item->gst }}</td>
                <td>{{ $item->line_total }}</td>
            </tr>
            @endforeach
        </tbody>
    </table>

    <h4>Total: ₹ {{ $order->items->sum('line_total') }}</h4>
    <p class="mt-4"><strong>Note:</strong> 1. Please send two copies of your proforma invoice.<br>
 2.Execute this order in accordance with the price , terms and conditions , and specifactions listed above.<br>
            3. Please notify us immediately if you are unable tp provide as specified.<br>
            4.With the acceptance of this purchase order , the supplier agreed to abide by the anti-bribery policy of ASA and further undertakes that it will promptly report any violation or potential violation of the same by any person to goodgovernance@asabhopal.org<br>
            5.Any dispute or cause of action which arises in connection with the purchase order shall be subject to the jurisdiction of the courts at Bhopal, Madhya Pradesh.</p>
    <p><strong>Authorized By:</strong> {{ $order->authorized_by }}</p>
</body>
</html>
