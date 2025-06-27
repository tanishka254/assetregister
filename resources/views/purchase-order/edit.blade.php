@extends('layouts.app')

@section('content')
<div class="container mt-4">
    <div class="card shadow">
        <div class="card-header bg-primary text-white">
            <h4>Edit Purchase Order</h4>
        </div>
        <div class="card-body">
            <form action="{{ route('purchase-order.update', $order->id) }}" method="POST">
                @csrf
                @method('PUT')

                <!-- Vendor Selection -->
                <div class="row mb-3">
                    <div class="col-md-4">
                        <label for="vendor_id" class="form-label">Vendor Name</label>
                        <select name="vendor_id" id="vendor_id" class="form-control" required onchange="updateVendorDetails()">
                            <option value="">-- Select Vendor --</option>
                            @foreach($vendors as $vendor)
                                <option value="{{ $vendor->id }}" data-address="{{ $vendor->full_address }}" data-phone="{{ $vendor->contact_no_1 }}" {{ $order->vendor_id == $vendor->id ? 'selected' : '' }}>
                                    {{ $vendor->vendor_firm_name }}
                                </option>
                            @endforeach
                        </select>
                    </div>
                    <div class="col-md-4">
                        <label class="form-label">Address</label>
                        <input type="text" id="vendor_address" class="form-control" value="{{ $order->vendor->full_address ?? '' }}" readonly>
                    </div>
                    <div class="col-md-4">
                        <label class="form-label">Phone</label>
                        <input type="text" id="vendor_phone" class="form-control" value="{{ $order->vendor->contact_no_1 ?? '' }}" readonly>
                    </div>
                </div>

                <!-- Date, Reference, Description, Terms -->
                <div class="row mb-3">
                    <div class="col">
                        <label class="form-label">Date</label>
                        <input type="date" name="date" class="form-control" value="{{ $order->date }}">
                    </div>
                    <div class="col">
                        <label class="form-label">Reference</label>
                        <input type="text" name="reference" class="form-control" value="{{ $order->reference }}">
                    </div>
                </div>

                <div class="mb-3">
                    <label class="form-label">Description</label>
                    <textarea name="description" class="form-control">{{ $order->description }}</textarea>
                </div>

                <div class="mb-3">
                    <label class="form-label">Terms and Conditions</label>
                    <textarea name="terms" class="form-control">{{ $order->terms }}</textarea>
                </div>

                <!-- Items Table -->
                <h5 class="mt-4">Items</h5>
                <table class="table table-bordered" id="itemsTable">
                    <thead>
                        <tr>
                            <th>Qty</th>
                            <th>Item</th>
                            <th>Description</th>
                            <th>Unit Price (₹)</th>
                            <th>GST (%)</th>
                            <th>Line Total (₹)</th>
                            <th>Action</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($order->items as $index => $item)
                        <tr>
                            <td><input type="number" name="items[{{ $index }}][qty]" value="{{ $item->qty }}" class="form-control"></td>
                            <td><input type="text" name="items[{{ $index }}][item]" value="{{ $item->item }}" class="form-control"></td>
                            <td><input type="text" name="items[{{ $index }}][description]" value="{{ $item->description }}" class="form-control"></td>
                            <td><input type="number" step="0.01" name="items[{{ $index }}][price]" value="{{ $item->price }}" class="form-control"></td>
                            <td><input type="number" step="0.01" name="items[{{ $index }}][gst]" value="{{ $item->gst }}" class="form-control"></td>
                            <!-- <td><input type="number" step="0.01" name="items[{{ $index }}][line_total]" value="{{ $item->line_total }}" class="form-control"></td> -->
                             <td><input type="number" name="items[0][line_total]" class="form-control lineTotal" oninput="updateGrandTotal()"></td>
                            <td><button type="button" class="btn btn-danger" onclick="removeRow(this)">Remove</button></td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
                <button type="button" class="btn btn-info mb-3" onclick="addItemRow()">Add Item</button>

                <!-- Authorized By & Submit -->
                <div class="mb-3">
                    <label class="form-label">Authorized By</label>
                    <input type="text" name="authorized_by" class="form-control" value="{{ $order->authorized_by }}">
                </div>

                <div class="mb-3">
                    <label class="form-label">Note</label>
                    <p class="text-muted">1. Please send two copies of your proforma invoice.</p>
                </div>

                <button type="submit" class="btn btn-success">Update Purchase Order</button>
                <a href="{{ route('purchase-order.index') }}" class="btn btn-secondary">Back to List</a>
            </form>
        </div>
    </div>
</div>

<script>
function updateVendorDetails() {
    let selectedOption = document.getElementById('vendor_id').selectedOptions[0];
    document.getElementById('vendor_address').value = selectedOption.dataset.address;
    document.getElementById('vendor_phone').value = selectedOption.dataset.phone;
}

function addItemRow() {
    let table = document.getElementById('itemsTable').getElementsByTagName('tbody')[0];
    let rowCount = table.rows.length;
    let row = table.insertRow();

    row.innerHTML = `
        <tr>
            <td><input type="number" name="items[${rowCount}][qty]" class="form-control"></td>
            <td><input type="text" name="items[${rowCount}][item]" class="form-control"></td>
            <td><input type="text" name="items[${rowCount}][description]" class="form-control"></td>
            <td><input type="number" step="0.01" name="items[${rowCount}][price]" class="form-control"></td>
            <td><input type="number" step="0.01" name="items[${rowCount}][gst]" class="form-control"></td>
            <td><input type="number" step="0.01" name="items[${rowCount}][line_total]" class="form-control"></td>
            <td><button type="button" class="btn btn-danger" onclick="removeRow(this)">Remove</button></td>
        </tr>
    `;
}

function removeRow(button) {
    let row = button.closest('tr');
    row.remove();
}

function updateLineTotal(input) {
    let row = input.closest('tr');
    let qty = parseFloat(row.querySelector('.qty')?.value || 0);
    let price = parseFloat(row.querySelector('.price')?.value || 0);
    let gst = parseFloat(row.querySelector('.gst')?.value || 0);

    let total = qty * price;
    let gstAmount = total * (gst / 100);
    let lineTotal = total + gstAmount;

    row.querySelector('.lineTotal').value = lineTotal.toFixed(2);
    updateGrandTotal();
}

function updateGrandTotal() {
    let total = 0;
    document.querySelectorAll('.lineTotal').forEach(input => {
        total += parseFloat(input.value || 0);
    });
    document.getElementById('grandTotal').value = total.toFixed(2);
}

document.addEventListener('DOMContentLoaded', updateGrandTotal);
</script>
@endsection

