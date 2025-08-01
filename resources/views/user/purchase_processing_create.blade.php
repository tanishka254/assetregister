@extends('layouts.app')

@section('content')
<div class="container">
    <h2 class="text-center">Action for Social Advancement (ASA) Bhopal</h2>
    <h4 class="text-center mb-4">Purchase Processing Document</h4>

    <form action="{{ route('purchase-processing.store') }}" method="POST" id="purchaseForm">
        @csrf

        <!-- Description -->
        <div class="mb-3">
            <label for="description">Description</label>
            <textarea name="description" class="form-control" required></textarea>
        </div>

        <!-- Name of Work and Date -->
        <div class="row mb-3">
            <div class="col-md-6">
                <label for="name_of_work">Name of Work</label>
                <input type="text" name="name_of_work" class="form-control" required>
            </div>
            <div class="col-md-6">
                <label for="date">Date</label>
                <input type="date" name="date" class="form-control" required>
            </div>
        </div>

        <!-- Vendor Section -->
        <h5>Vendors</h5>
        <table class="table table-bordered" id="vendorTable">
            <thead>
                <tr>
                    <th>Vendor Name</th>
                    <th>Number</th>
                    <th>Address</th>
                    <th>Action</th>
                </tr>
            </thead>
            <tbody id="vendorTableBody">
                <!-- Vendor rows will be added here -->
            </tbody>
        </table>
        <button type="button" class="btn btn-primary mb-4" id="addVendorBtn">Add Vendor</button>

        <hr>

        <!-- Items Table -->
        <h5 class="mt-4">Items</h5>
        <table class="table table-bordered" id="itemTable">
            <thead>
                <tr id="itemHeaderMain">
                    <th rowspan="2">Item</th>
                    <th rowspan="2">Specification</th>
                    <th rowspan="2">Quantity</th>
                    <th rowspan="2">Unit</th>
                    <!-- Vendor name columns will be inserted here with colspan="2" -->
                    <th rowspan="2"></th>
                </tr>
                <tr id="itemHeaderSub">
                    <!-- Vendor subcolumns (Unit Rate, Value) will be inserted here -->
                </tr>
            </thead>
            <tbody id="itemBody">
                <tr>
                    <td><input type="text" name="items[0][item]" class="form-control" required></td>
                    <td><input type="text" name="items[0][specification]" class="form-control"></td>
                    <td><input type="number" name="items[0][quantity]" class="form-control"></td>
                    <td><input type="text" name="items[0][unit]" class="form-control"></td>
                    <td><input type="text" name="items[0][comment]" class="form-control" placeholder="Comment"></td><!-- Vendor-specific input fields will go here -->
                    <td>
                        <button type="button" class="btn btn-danger btn-sm remove-item">&times;</button>
                    </td>
                </tr>
            </tbody>
            <tfoot id="itemFooter">
                <tr id="totalRow">
                    <td colspan="4" class="text-end pe-3">Total</td>
                    <!-- Total value columns for vendors will be inserted here -->
                </tr>
                <tr id="paymentTermsRow">
                    <td colspan="4" class="text-end pe-3">Payment Terms</td>
                    <!-- Payment terms columns for vendors will be inserted here -->
                </tr>
                <tr id="statusRow">
                    <td colspan="4" class="text-end pe-3">Status</td>
                    <!-- Status columns for vendors will be inserted here -->
                </tr>
            </tfoot>
        </table>
         <button type="button" class="btn btn-primary" id="addItemButton">Add Item</button>

        <!-- Comment Field -->
        <div class="mb-3 mt-4">
            <label for="comment" class="form-label"><strong>Comment</strong></label>
            <textarea name="comment" id="comment" class="form-control" rows="3">{{ old('comment', $document->comment ?? '') }}</textarea>
        </div>

<!-- Approval Section -->
<div class="mb-3">
    <label class="form-label fw-bold">Approval From:</label>
    <div class="row">
        <div class="col-md-4 mb-2">
            <input type="text" name="approval_pd_hr" class="form-control" placeholder="PD/HR Name">
        </div>
        <div class="col-md-4 mb-2">
            <input type="text" name="approval_manager_finance" class="form-control" placeholder="Manager Finance Name">
        </div>
        <div class="col-md-4 mb-2">
            <input type="text" name="approval_coo" class="form-control" placeholder="COO Name">
        </div>
    </div>
</div>
       

        <button type="submit" class="btn btn-success">Save Document</button>
    </form>
</div>
@endsection

@push('scripts')
<script>
const vendorList = @json($vendors);
let vendorIndex = 0;

function addItemRow() {
    let tbody = document.getElementById('itemBody');
    let tr = document.createElement('tr');

    let html = `
        <td><input type="text" name="items[${itemIndex}][item]" class="form-control" required></td>
        <td><input type="text" name="items[${itemIndex}][specification]" class="form-control" required></td>
        <td><input type="number" name="items[${itemIndex}][quantity]" class="form-control" required></td>
        <td><input type="text" name="items[${itemIndex}][unit]" class="form-control" required></td>
    `;

    @foreach ($vendors as $vIndex => $vendor)
        html += `
            <td><input type="number" name="items[${itemIndex}][vendor_{{ $loop->index }}_unit_rate]" class="form-control"></td>
            <td><input type="number" name="items[${itemIndex}][vendor_{{ $loop->index }}_value]" class="form-control"></td>
        `;
    @endforeach

    html += `
        <td><button type="button" class="btn btn-danger" onclick="removeRow(this)">Remove</button></td>
    `;

    tr.innerHTML = html;
    tbody.appendChild(tr);
    itemIndex++;
}

function removeRow(button) {
    button.closest('tr').remove();
}

// Add initial vendor row
document.addEventListener('DOMContentLoaded', function () {
    addVendorRow();
    updateVendorColumns();
    calculateVendorTotals();
});

// Add Vendor Row
document.getElementById('addVendorBtn').addEventListener('click', function () {
    addVendorRow();
    updateVendorColumns();
    calculateVendorTotals();
});

function addVendorRow() {
    let options = `<option value="">Select Vendor</option>`;
    vendorList.forEach(vendor => {
        options += `<option value="${vendor.id}" data-number="${vendor.contact_no_1 || ''}" data-address="${vendor.full_address || ''}">${vendor.vendor_firm_name}</option>`;
    });

    const row = document.createElement('tr');
    row.innerHTML = `
        <td>
            <select name="vendors[${vendorIndex}][id]" class="form-control vendor-select" required>
                ${options}
            </select>
        </td>
        <td><input type="text" name="vendors[${vendorIndex}][number]" class="form-control number" readonly></td>
        <td><input type="text" name="vendors[${vendorIndex}][address]" class="form-control address" readonly></td>
        <td><button type="button" class="btn btn-danger btn-sm remove-vendor">&times;</button></td>
    `;
    document.getElementById('vendorTableBody').appendChild(row);
    vendorIndex++;
}

// Remove Vendor Row
document.getElementById('vendorTableBody').addEventListener('click', function(e) {
    if (e.target.classList.contains('remove-vendor')) {
        e.target.closest('tr').remove();
        updateVendorColumns();
        calculateVendorTotals();
    }
});

// Auto-fill number and address
document.getElementById('vendorTableBody').addEventListener('change', function(e) {
    if (e.target.classList.contains('vendor-select')) {
        const selected = e.target.options[e.target.selectedIndex];
        const row = e.target.closest('tr');
        row.querySelector('.number').value = selected.dataset.number || '';
        row.querySelector('.address').value = selected.dataset.address || '';
        updateVendorColumns();
        calculateVendorTotals();
    }
});

// Add Item Row
document.getElementById('addItemButton').addEventListener('click', function () {
    const itemBody = document.getElementById('itemBody');
    const currentIndex = itemBody.querySelectorAll('tr').length;
    const newRow = document.createElement('tr');
    newRow.innerHTML = `
        <td><input type="text" name="items[${currentIndex}][item]" class="form-control" required></td>
        <td><input type="text" name="items[${currentIndex}][specification]" class="form-control"></td>
        <td><input type="number" name="items[${currentIndex}][quantity]" class="form-control"></td>
        <td><input type="text" name="items[${currentIndex}][unit]" class="form-control"></td>
        <td><button type="button" class="btn btn-danger btn-sm remove-item">&times;</button></td>
    `;
    document.getElementById('itemBody').appendChild(newRow);
    updateVendorColumns();
    calculateVendorTotals();
});

// Remove Item Row
document.getElementById('itemBody').addEventListener('click', function(e) {
    if (e.target.classList.contains('remove-item')) {
        e.target.closest('tr').remove();
        calculateVendorTotals();
    }
});

// Update Vendor Columns in Items Table
function updateVendorColumns() {
    const vendorSelects = document.querySelectorAll('.vendor-select');
    const vendorNames = [];
    vendorSelects.forEach(select => {
        if (select.value) {
            const vendorName = select.options[select.selectedIndex].text;
            if (!vendorNames.includes(vendorName)) {
                vendorNames.push(vendorName);
            }
        }
    });

    const itemTable = document.getElementById('itemTable');
    const headerMain = document.getElementById('itemHeaderMain');
    const headerSub = document.getElementById('itemHeaderSub');
    const tbodyRows = itemTable.querySelectorAll('tbody tr');

    // Remove old vendor columns in both header rows
    while (headerMain.cells.length > 5) {
        headerMain.deleteCell(4);
    }
    while (headerSub.cells.length > 0) {
        headerSub.deleteCell(0);
    }

    // Add new vendor header columns
    vendorNames.forEach(name => {
        const th = document.createElement('th');
        th.colSpan = 2;
        th.className = 'text-center';
        th.textContent = name;
        headerMain.insertBefore(th, headerMain.cells[headerMain.cells.length - 1]);
    });

    // Add subcolumns for each vendor
    vendorNames.forEach(() => {
        const thUnit = document.createElement('th');
        thUnit.textContent = 'Unit Rate';
        headerSub.appendChild(thUnit);

        const thValue = document.createElement('th');
        thValue.textContent = 'Value';
        headerSub.appendChild(thValue);
    });
    const previousValues = {};
    tbodyRows.forEach((row, rowIndex) => {
        previousValues[rowIndex] = {};
        Array.from(row.querySelectorAll('input')).forEach(input => {
            previousValues[rowIndex][input.name] = input.value;
        });
    });


    // For each row in tbody, remove old vendor-specific cells and add new inputs
    tbodyRows.forEach((row, rowIndex) => {
        // Remove old vendor-specific cells (always keep last cell as remove button)
        while (row.cells.length > 5) {
            row.deleteCell(4);
        }
        // Insert vendor columns BEFORE the last cell (remove button)
        vendorNames.forEach((name, vendorIndex) => {
            // Unit Rate
            const tdUnit = document.createElement('td');
            const inputUnit = document.createElement('input');
            const unitRateName = `items[${rowIndex}][vendor_${vendorIndex}_unit_rate]`;
            inputUnit.type = 'text';
            inputUnit.name = unitRateName;
            inputUnit.classList.add('form-control');
            inputUnit.value = previousValues[rowIndex]?.[unitRateName] || '';

            inputUnit.classList.add('form-control');
            tdUnit.appendChild(inputUnit);
            row.insertBefore(tdUnit, row.cells[row.cells.length - 1]);

            // Value
            const tdValue = document.createElement('td');
            const inputValue = document.createElement('input');
            const valueName = `items[${rowIndex}][vendor_${vendorIndex}_value]`;
            inputValue.type = 'text';
            inputValue.name = valueName;
            inputValue.classList.add('form-control');
            inputValue.value = previousValues[rowIndex]?.[valueName] || '';

            inputValue.classList.add('form-control');
            tdValue.appendChild(inputValue);
            row.insertBefore(tdValue, row.cells[row.cells.length - 1]);
        });
    });

    // Update the footer row for totals
    const footerRow = document.getElementById('totalRow');
    while (footerRow.cells.length > 1) {
        footerRow.deleteCell(1);
    }
    footerRow.cells[0].colSpan = 4;

    // Payment Terms and Status rows
    const paymentTermsRow = document.getElementById('paymentTermsRow');
    while (paymentTermsRow.cells.length > 1) {
        paymentTermsRow.deleteCell(1);
    }
    paymentTermsRow.cells[0].colSpan = 4;

    const statusRow = document.getElementById('statusRow');
    while (statusRow.cells.length > 1) {
        statusRow.deleteCell(1);
    }
    statusRow.cells[0].colSpan = 4;

    // For each vendor, add two cells for totals, but only one cell (colspan=2) for payment terms and status
    vendorNames.forEach((name, vendorIndex) => {
        // Unit Rate (empty)
        const tdUnitRate = document.createElement('td');
        tdUnitRate.innerHTML = '';
        footerRow.appendChild(tdUnitRate);

        // Value (total)
        const tdValue = document.createElement('td');
        const totalSpan = document.createElement('span');
        totalSpan.id = `total_vendor_${vendorIndex}`;
        totalSpan.innerText = '0';
        tdValue.appendChild(totalSpan);
        footerRow.appendChild(tdValue);
    });

    vendorNames.forEach((name, vendorIndex) => {
        // Payment Terms (one cell per vendor, spanning both subcolumns)
        const tdPayment = document.createElement('td');
        tdPayment.colSpan = 2;
        tdPayment.innerHTML = `<input type="text" name="vendors[${vendorIndex}][payment_terms]" class="form-control" placeholder="Payment Terms">`;
        paymentTermsRow.appendChild(tdPayment);

        // Status (one cell per vendor, spanning both subcolumns)
        const tdStatus = document.createElement('td');
        tdStatus.colSpan = 2;
       tdStatus.innerHTML = `<input type="text" name="vendors[${vendorIndex}][status]" class="form-control" placeholder="Status">`;
        statusRow.appendChild(tdStatus);
    });
}

// Calculate Vendor Totals
function calculateVendorTotals() {
    const itemBody = document.getElementById('itemBody');
    const rows = itemBody.querySelectorAll('tr');
    const totalSpans = document.querySelectorAll('#totalRow span[id^="total_vendor_"]');

    totalSpans.forEach((span, vendorIndex) => {
        let total = 0;
        rows.forEach((row, rowIndex) => {
            const input = row.querySelector(`input[name="items[${rowIndex}][vendor_${vendorIndex}_value]"]`);
            if (input && input.value) {
                total += parseFloat(input.value) || 0;
            }
        });
        span.innerText = total.toFixed(2);
    });
}

// Listen for value input changes to recalculate totals
document.addEventListener('input', function (e) {
    if (e.target.name && e.target.name.includes('_value')) {
        calculateVendorTotals();
    }
});
</script>
@endpush