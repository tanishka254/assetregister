@extends('layouts.app')

@section('content')
<div class="container">
    <h2 class="text-center">Action for Social Advancement (ASA) Bhopal</h2>
    <h4 class="text-center mb-4">Purchase Processing Document - Edit</h4>

    <form action="{{ route('purchase-processing.update', $document->id) }}" method="POST" id="purchaseForm">
        @csrf
        @method('PUT')

        <!-- Description -->
        <div class="mb-3">
            <label for="description">Description</label>
            <textarea name="description" class="form-control" required>{{ old('description', $document->description) }}</textarea>
        </div>

        <!-- Name of Work and Date -->
        <div class="row mb-3">
            <div class="col-md-6">
                <label for="name_of_work">Name of Work</label>
                <input type="text" name="name_of_work" class="form-control" required value="{{ old('name_of_work', $document->name_of_work) }}">
            </div>
            <div class="col-md-6">
                <label for="date">Date</label>
                <input type="date" name="date" class="form-control" required value="{{ old('date', $document->date ? date('Y-m-d', strtotime($document->date)) : '') }}">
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
                @php
                    $oldVendors = old('vendors', $document->vendors->toArray());
                @endphp

                @foreach ($oldVendors as $i => $v)
                    <tr>
                        <td>
                            <select name="vendors[{{ $i }}][id]" class="form-control vendor-select" required>
                                <option value="">Select Vendor</option>
                                @foreach ($vendors as $vendor)
                                    <option 
                                        value="{{ $vendor->id }}" 
                                        data-number="{{ $vendor->contact_no_1 ?? '' }}" 
                                        data-address="{{ $vendor->full_address ?? '' }}"
                                        {{ $vendor->id == ($v['id'] ?? $v['id']) ? 'selected' : '' }}>
                                        {{ $vendor->vendor_firm_name }}
                                    </option>
                                @endforeach
                            </select>
                        </td>
                        <td><input type="text" name="vendors[{{ $i }}][number]" class="form-control number" readonly value="{{ $v['number'] ?? '' }}"></td>
                        <td><input type="text" name="vendors[{{ $i }}][address]" class="form-control address" readonly value="{{ $v['address'] ?? '' }}"></td>
                        <td><button type="button" class="btn btn-danger btn-sm remove-vendor">&times;</button></td>
                    </tr>
                @endforeach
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
                @php
                    $oldItems = old('items', $document->items->toArray());
                @endphp

                @foreach ($oldItems as $index => $item)
                    <tr>
                        <td><input type="text" name="items[{{ $index }}][item]" class="form-control" required value="{{ $item['item'] ?? '' }}"></td>
                        <td><input type="text" name="items[{{ $index }}][specification]" class="form-control" value="{{ $item['specification'] ?? '' }}"></td>
                        <td><input type="number" name="items[{{ $index }}][quantity]" class="form-control" value="{{ $item['quantity'] ?? '' }}"></td>
                        <td><input type="text" name="items[{{ $index }}][unit]" class="form-control" value="{{ $item['unit'] ?? '' }}"></td>
                        <!-- Vendor specific inputs will be dynamically added by JS -->
                        <td><button type="button" class="btn btn-danger btn-sm remove-item">&times;</button></td>
                    </tr>
                @endforeach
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
            <label for="comment" class="form-label fw-bold">Comment</label>
            <textarea name="comment" id="comment" class="form-control" rows="3" placeholder="Write your comment here...">{{ old('comment', $document->comment) }}</textarea>
        </div>

        <!-- Approval Section -->
        <div class="mb-3">
            <label class="form-label fw-bold">Approval From:</label>
            <div class="row">
                <div class="col-md-4 mb-2">
                    <input type="text" name="approval_pd_hr" class="form-control" placeholder="PD/HR Name" value="{{ old('approval_pd_hr', $document->approval_pd_hr) }}">
                </div>
                <div class="col-md-4 mb-2">
                    <input type="text" name="approval_manager_finance" class="form-control" placeholder="Manager Finance Name" value="{{ old('approval_manager_finance', $document->approval_manager_finance) }}">
                </div>
                <div class="col-md-4 mb-2">
                    <input type="text" name="approval_coo" class="form-control" placeholder="COO Name" value="{{ old('approval_coo', $document->approval_coo) }}">
                </div>
            </div>
        </div>

        <button type="submit" class="btn btn-success">Update Document</button>
    </form>
</div>
@endsection

@push('scripts')
<script>
const vendorList = @json($vendors);

// Load vendors saved in form
const savedVendors = @json($document->vendors->toArray());
// Load items saved in form
const savedItems = @json($document->items->toArray());

// For payment terms and status for each vendor
const savedPaymentTerms = @json($document->vendors->mapWithKeys(function($vendor) {
    return ['payment_terms_vendor_'.$vendor->id => $vendor->pivot->payment_terms ?? ''];
}));

const savedStatus = @json($document->vendors->mapWithKeys(function($vendor) {
    return ['status_vendor_'.$vendor->id => $vendor->pivot->status ?? ''];
}));

let vendorIndex = savedVendors.length || 0;

// Initialize vendor rows and item rows on page load
document.addEventListener('DOMContentLoaded', function () {
    // Add vendor rows if empty (in case old input is empty)
    if(savedVendors.length === 0) {
        addVendorRow();
    }
    updateVendorColumns();
    fillVendorUnitRateAndValue();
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

// Auto-fill number and address on vendor select change
document.getElementById('vendorTableBody').addEventListener('change', function(e) {
    if (e.target.classList.contains('vendor-select')) {
        const selected = e.target.options[e.target.selectedIndex];
        const row = e.target.closest('tr');
        row.querySelector('.number').value = selected.dataset.number || '';
        row.querySelector('.address').value = selected.dataset.address || '';
        updateVendorColumns();
        fillVendorUnitRateAndValue();
        calculateVendorTotals();
    }
});

// Remove vendor row
document.getElementById('vendorTableBody').addEventListener('click', function(e) {
    if (e.target.classList.contains('remove-vendor')) {
        e.target.closest('tr').remove();
        updateVendorColumns();
        calculateVendorTotals();
    }
});

// Add item row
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

// Remove item row
document.getElementById('itemBody').addEventListener('click', function(e) {
    if (e.target.classList.contains('remove-item')) {
        e.target.closest('tr').remove();
        calculateVendorTotals();
    }
});

// Update vendor columns in items table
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

    // For each row in tbody, remove old vendor-specific cells and add new inputs
    tbodyRows.forEach((row, rowIndex) => {
        // Remove old vendor-specific cells (keep last cell as remove button)
        while (row.cells.length > 5) {
            row.deleteCell(4);
        }
        // Insert vendor columns BEFORE the last cell (remove button)
        vendorNames.forEach((name, vendorIndex) => {
            // Unit Rate
            const tdUnit = document.createElement('td');
            const inputUnit = document.createElement('input');
            inputUnit.type = 'text';
            inputUnit.name = `items[${rowIndex}][vendor_${vendorIndex}_unit_rate]`;
            inputUnit.classList.add('form-control');

            // Fill with saved value if exists
            if (savedItems[rowIndex] && savedItems[rowIndex][`vendor_${vendorIndex}_unit_rate`] !== undefined) {
                inputUnit.value = savedItems[rowIndex][`vendor_${vendorIndex}_unit_rate`];
            }

            tdUnit.appendChild(inputUnit);
            row.insertBefore(tdUnit, row.cells[row.cells.length - 1]);

            // Value
            const tdValue = document.createElement('td');
            const inputValue = document.createElement('input');
            inputValue.type = 'text';
            inputValue.name = `items[${rowIndex}][vendor_${vendorIndex}_value]`;
            inputValue.classList.add('form-control');

            // Fill with saved value if exists
            if (savedItems[rowIndex] && savedItems[rowIndex][`vendor_${vendorIndex}_value`] !== undefined) {
                inputValue.value = savedItems[rowIndex][`vendor_${vendorIndex}_value`];
            }

            tdValue.appendChild(inputValue);
            row.insertBefore(tdValue, row.cells[row.cells.length - 1]);
        });
    });

    // Update footer rows for totals, payment terms and status
    const footerRow = document.getElementById('totalRow');
    while (footerRow.cells.length > 1) {
        footerRow.deleteCell(1);
    }
    footerRow.cells[0].colSpan = 4;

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

    vendorSelects.forEach((select, vendorIndex) => {
        if (!select.value) return; // skip if no vendor selected

        // Total row (unit rate blank, value total)
        const tdUnitRate = document.createElement('td');
        tdUnitRate.innerHTML = '';
        footerRow.appendChild(tdUnitRate);

        const tdValue = document.createElement('td');
        const totalSpan = document.createElement('span');
        totalSpan.id = `total_vendor_${vendorIndex}`;
        totalSpan.innerText = '0';
        tdValue.appendChild(totalSpan);
        footerRow.appendChild(tdValue);

        // Payment Terms (colspan 2)
        const tdPayment = document.createElement('td');
        tdPayment.colSpan = 2;

        // Try to find payment terms by matching vendor ID
        const vendorId = select.value;
        let paymentVal = '';
        if (savedPaymentTerms && savedPaymentTerms[`payment_terms_vendor_${vendorId}`] !== undefined) {
            paymentVal = savedPaymentTerms[`payment_terms_vendor_${vendorId}`];
        }
        tdPayment.innerHTML = `<input type="text" name="payment_terms_vendor_${vendorIndex}" class="form-control" placeholder="Payment Terms" value="${paymentVal}">`;
        paymentTermsRow.appendChild(tdPayment);

        // Status (colspan 2)
        const tdStatus = document.createElement('td');
        tdStatus.colSpan = 2;

        let statusVal = '';
        if (savedStatus && savedStatus[`status_vendor_${vendorId}`] !== undefined) {
            statusVal = savedStatus[`status_vendor_${vendorId}`];
        }
        tdStatus.innerHTML = `<input type="text" name="status_vendor_${vendorIndex}" class="form-control" placeholder="Status" value="${statusVal}">`;
        statusRow.appendChild(tdStatus);
    });
}

// Calculate total per vendor (sum of all values for each vendor column)
function calculateVendorTotals() {
    const vendorSelects = document.querySelectorAll('.vendor-select');
    vendorSelects.forEach((select, vendorIndex) => {
        if (!select.value) return;

        let total = 0;
        document.querySelectorAll(`#itemBody tr`).forEach(row => {
            const valueInput = row.querySelector(`input[name^="items"][name$="[vendor_${vendorIndex}_value]"]`);
            if (valueInput && !isNaN(parseFloat(valueInput.value))) {
                total += parseFloat(valueInput.value);
            }
        });

        const totalSpan = document.getElementById(`total_vendor_${vendorIndex}`);
        if (totalSpan) {
            totalSpan.innerText = total.toFixed(2);
        }
    });
}

// Fill vendor unit rate and value inputs from savedItems data if any
function fillVendorUnitRateAndValue() {
    // (Already handled in updateVendorColumns function when building inputs)
}

// Recalculate totals when value inputs change
document.getElementById('itemBody').addEventListener('input', function(e) {
    if(e.target.name.includes('value')) {
        calculateVendorTotals();
    }
});

document.getElementById('vendorTableBody').addEventListener('change', function(e) {
    if(e.target.classList.contains('vendor-select')) {
        calculateVendorTotals();
    }
});

document.getElementById('addVendorBtn').addEventListener('click', function() {
    addVendorRow();
    updateVendorColumns();
});

</script>
@endpush
