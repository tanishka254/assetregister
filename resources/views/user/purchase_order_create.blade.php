@extends('layouts.app')

@section('content')
<div class="container">
    <h2 class="text-center">Purchase Order</h2>

    <form action="{{ route('purchase-order.store') }}" method="POST">
        @csrf

        <!-- Vendor Selection -->
        <div class="row mb-3">
            <div class="col-md-4">
                <label for="vendor_id">Vendor Name</label>
                <select name="vendor_id" id="vendor_id" class="form-control" onchange="fillVendorDetails()">
                    <option value="">Select Vendor</option>
                    @foreach($vendors as $vendor)
                        <option value="{{ $vendor->id }}" 
                                data-address="{{ $vendor->full_address }}"
                                data-phone="{{ $vendor->contact_no_1}}">{{ $vendor->vendor_firm_name }}</option>
                    @endforeach
                </select>
            </div>
            <div class="col-md-4">
                <label>Address</label>
                <input type="text" id="vendor_address" class="form-control" readonly>
            </div>
            <div class="col-md-4">
                <label>Phone Number</label>
                <input type="text" id="vendor_phone" class="form-control" readonly>
            </div>
        </div>

        <!-- Date -->
        <div class="row mb-3">
            <div class="col-md-4">
                <label for="date">Date</label>
                <input type="date" name="date" class="form-control">
            </div>
        </div>

        <!-- Reference and Terms -->
        <div class="row mb-3">
            <div class="col-md-6">
                <label for="reference">Reference & Description</label>
                <textarea name="reference" class="form-control"></textarea>
            </div>
            <div class="col-md-6">
                <label for="terms">Terms & Conditions</label>
                <textarea name="terms" class="form-control"></textarea>
            </div>
        </div>

        <!-- Items Table -->
        <h5>Items</h5>
        <table class="table table-bordered" id="itemsTable">
            <thead>
                <tr>
                    <th>Qty</th>
                    <th>Item</th>
                    <th>Product Description</th>
                    <th>Unit Price (Rs)</th>
                    <th>GST </th>
                    <th>Line Total</th>
                    <th>Action</th>
                </tr>
            </thead>
            <tbody id="itemsBody">
                <tr>
                    <td><input type="number" name="items[0][qty]" class="form-control qty" onchange="calculateTotal(this)"></td>
                    <td><input type="text" name="items[0][item]" class="form-control"></td>
                    <td><input type="text" name="items[0][description]" class="form-control"></td>
                    <td><input type="number" name="items[0][price]" class="form-control price" onchange="calculateTotal(this)"></td>
                    <td><input type="number" name="items[0][gst]" class="form-control"></td>
                    
                    <td><input type="number" name="items[0][line_total]" class="form-control lineTotal" oninput="updateGrandTotal()"></td>
                    <td><button type="button" class="btn btn-danger" onclick="removeRow(this)">Remove</button></td>
                </tr>
            </tbody>
        </table>
        <button type="button" class="btn btn-success mb-3" onclick="addRow()">Add Item</button>

        <!-- Total -->
        <div class="row mb-3">
            <div class="col-md-6 offset-md-6">
                <label>Total Amount (Rs)</label>
                <input type="text" id="totalAmount" class="form-control" readonly>
            </div>
        </div>
        <div class="mb-3">
            <label>User</label>
            <input type="text" class="form-control" value="{{ Auth::user()->name }}" readonly>
        </div>

        <!-- Approval -->
        <div class="mb-3">
            <label>Authorized by:</label>
            <input type="text" name="authorized_by" class="form-control" placeholder="PD HR">
        </div>

        <!-- Footer Note -->
        <div class="alert alert-info">
            <strong>Note:</strong> 1. Please send two copies of your proforma invoice.<br>
            2.Execute this order in accordance with the price , terms and conditions , and specifactions listed above.<br>
            3. Please notify us immediately if you are unable tp provide as specified.<br>
            4.With the acceptance of this purchase order , the supplier agreed to abide by the anti-bribery policy of ASA and further undertakes that it will promptly report any violation or potential violation of the same by any person to goodgovernance@asabhopal.org<br>
            5.Any dispute or cause of action which arises in connection with the purchase order shall be subject to the jurisdiction of the courts at Bhopal, Madhya Pradesh.
        </div>

        <!-- Submit -->
        <button type="submit" class="btn btn-primary">Submit</button>
    </form>
</div>

<script>


    function updateGrandTotal() {
        let total = 0;
        document.querySelectorAll(".lineTotal").forEach(input => {
            total += parseFloat(input.value) || 0;
        });
        document.getElementById("totalAmount").value = total.toFixed(2);
    }
    function fillVendorDetails() {
        const selected = document.getElementById("vendor_id").selectedOptions[0];
        document.getElementById("vendor_address").value = selected.getAttribute("data-address");
        document.getElementById("vendor_phone").value = selected.getAttribute("data-phone");
    }

    let rowIndex = 1;

    function addRow() {
        const row = `
        <tr>
            <td><input type="number" name="items[${rowIndex}][qty]" class="form-control qty" onchange="calculateTotal(this)"></td>
            <td><input type="text" name="items[${rowIndex}][item]" class="form-control"></td>
            <td><input type="text" name="items[${rowIndex}][description]" class="form-control"></td>
            <td><input type="number" name="items[${rowIndex}][price]" class="form-control price" onchange="calculateTotal(this)"></td>
            <td><input type="text" class="form-control gst" readonly></td>
            <td><input type="text" class="form-control lineTotal" readonly></td>
            <td><button type="button" class="btn btn-danger" onclick="removeRow(this)">Remove</button></td>
        </tr>`;
        document.getElementById("itemsBody").insertAdjacentHTML("beforeend", row);
        rowIndex++;
    }

    function removeRow(button) {
        button.closest("tr").remove();
        updateGrandTotal();
    }

    function calculateTotal(input) {
        const row = input.closest("tr");
        const qty = parseFloat(row.querySelector(".qty").value) || 0;
        const price = parseFloat(row.querySelector(".price").value) || 0;
        const gstAmount = (qty * price * 0.18).toFixed(2);
        const lineTotal = (qty * price + parseFloat(gstAmount)).toFixed(2);
        row.querySelector(".gst").value = gstAmount;
        row.querySelector(".lineTotal").value = lineTotal;
        updateGrandTotal();
    }

    function updateGrandTotal() {
        let total = 0;
        document.querySelectorAll(".lineTotal").forEach(input => {
            total += parseFloat(input.value) || 0;
        });
        document.getElementById("totalAmount").value = total.toFixed(2);
    }
</script>
@endsection
