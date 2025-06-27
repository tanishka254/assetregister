<!-- filepath: resources/views/fixed_asset_register/create.blade.php -->
@extends('layouts.app')

@section('content')
<div class="container">
    <h3 class="text-center mb-2">Action for Social Advancement (ASA) Bhopal</h3>
    <h4 class="text-center mb-4">Purchase Processing Document</h4>

    <form method="POST" action="{{ route('purchase-processing.store') }}">
        @csrf

        {{-- Description & Name of Work --}}
        <div class="row mb-3">
            <div class="col-md-8">
                <label>Description</label>
                <input type="text" name="description" class="form-control">
            </div>
            <div class="col-md-4">
                <label>Name of Work</label>
                <input type="text" name="name_of_work" class="form-control">
                <label class="mt-2">Date</label>
                <input type="date" name="date" class="form-control">
            </div>
        </div>

        {{-- Vendor Section --}}
        {{-- Vendor Section --}}
<h5>Vendors</h5>
<table class="table table-bordered" id="vendorTable">
    <thead>
        <tr>
            <th>Vendor Name</th>
            <th>Phone</th>
            <th>Address</th>
            <th>Action</th>
        </tr>
    </thead>
    <tbody id="vendorTableBody">
        <!-- Vendor rows will be added here -->
    </tbody>
</table>
<button type="button" class="btn btn-outline-primary mb-4" id="addVendorBtn">+ Add Vendor</button>
        {{-- Items Section --}}
        <h5>Items</h5>
        <table class="table table-bordered" id="itemsTable">
            <thead>
                <tr>
                    <th>Item</th>
                    <th>Specification</th>
                    <th>Quantity</th>
                    <th>Unit</th>
                    <th class="vendor-header-placeholder" colspan="0"></th>
                    <th>Action</th>
                </tr>
            </thead>
            <tbody id="itemsBody">
                <tr>
                    <td><input type="text" name="items[0][item]" class="form-control"></td>
                    <td><input type="text" name="items[0][specification]" class="form-control"></td>
                    <td><input type="number" name="items[0][quantity]" class="form-control"></td>
                    <td><input type="text" name="items[0][unit]" class="form-control"></td>
                    <!-- Vendor columns will be inserted here -->
                    <td>
                        <button type="button" class="btn btn-danger btn-sm remove-item">&times;</button>
                    </td>
                </tr>
            </tbody>
        </table>
        <button type="button" class="btn btn-outline-secondary mb-4" id="addItemBtn">+ Add Item</button>

        <button type="submit" class="btn btn-success">Save Purchase Document</button>
    </form>

    {{-- Mockup: Saved Data Table --}}
    <hr>
    <h5>Saved Purchase Documents (Example)</h5>
    <table class="table table-bordered">
        <thead>
            <tr>
                <th>Description</th>
                <th>Name of Work</th>
                <th>Date</th>
                <th>Vendors</th>
                <th>Items</th>
            </tr>
        </thead>
        <tbody>
            {{-- Example row, replace with @foreach($documents as $doc) --}}
            <tr>
                <td>Example Description</td>
                <td>Example Work</td>
                <td>2025-06-07</td>
                <td>Vendor1, Vendor2</td>
                <td>Item1, Item2</td>
            </tr>
        </tbody>
    </table>
</div>
@endsection

@section('scripts')
<script>
const vendorList = @json($vendors);

document.addEventListener('DOMContentLoaded', function () {
    const vendorWrapper = document.getElementById('vendorTableWrapper');
    const addVendorBtn = document.getElementById('addVendorBtn');
    const itemsTable = document.getElementById('itemsTable');
    const itemsBody = document.getElementById('itemsBody');
    const addItemBtn = document.getElementById('addItemBtn');
    let itemIndex = 1;

    // Helper to add a vendor row
    function addVendorRow(showRemove = true) {
        let options = `<option value="">-- Select Vendor --</option>`;
        vendorList.forEach(function(vendor) {
            options += `<option value="${vendor.vendor_firm_name}" data-number="${vendor.contact_no_1 || ''}" data-address="${vendor.full_address || ''}">${vendor.vendor_firm_name}</option>`;
        });

        const vendorRow = document.createElement('div');
        vendorRow.classList.add('vendor-row', 'row', 'g-2', 'align-items-end', 'mb-3');
        vendorRow.innerHTML = `
            <div class="col-md-4">
                <label>Vendor Name</label>
                <select name="vendor_names[]" class="form-control vendor-select">
                    ${options}
                </select>
            </div>
            <div class="col-md-3">
                <label>Phone</label>
                <input type="text" class="form-control number" name="vendor_phones[]" readonly>
            </div>
            <div class="col-md-4">
                <label>Address</label>
                <input type="text" class="form-control address" name="vendor_addresses[]" readonly>
            </div>
            <div class="col-md-1 d-flex align-items-end">
                <button type="button" class="btn btn-danger btn-sm remove-vendor" ${showRemove ? '' : 'style="display:none;"'}>&times;</button>
            </div>
        `;
        vendorWrapper.appendChild(vendorRow);
        updateVendorHeaders();
    }

    // Remove Vendor Row
    vendorWrapper.addEventListener('click', function(e) {
        if (e.target.classList.contains('remove-vendor')) {
            e.target.closest('.vendor-row').remove();
            updateVendorHeaders();
        }
    });

    // Add initial vendor row (hide remove button)
    addVendorRow(false);

    // Add Vendor Row on button click
    addVendorBtn.addEventListener('click', function () {
        addVendorRow(true);
    });

    // Auto-fill phone and address on vendor select (event delegation)
    vendorWrapper.addEventListener('change', function (e) {
        if (e.target.classList.contains('vendor-select')) {
            const selectedOption = e.target.options[e.target.selectedIndex];
            const row = e.target.closest('.vendor-row');
            if (row) {
                row.querySelector('.number').value = selectedOption.dataset.number || '';
                row.querySelector('.address').value = selectedOption.dataset.address || '';
            }
            updateVendorHeaders();
        }
    });

    // Add Item Row
    addItemBtn.addEventListener('click', function () {
        const vendorCount = document.querySelectorAll('.vendor-row').length;
        let html = `
            <tr>
                <td><input type="text" name="items[${itemIndex}][item]" class="form-control"></td>
                <td><input type="text" name="items[${itemIndex}][specification]" class="form-control"></td>
                <td><input type="number" name="items[${itemIndex}][quantity]" class="form-control"></td>
                <td><input type="text" name="items[${itemIndex}][unit]" class="form-control"></td>
        `;
        for (let i = 0; i < vendorCount; i++) {
            html += `<td><input type="text" class="form-control" name="vendor_values[]"></td>`;
        }
        html += `<td><button type="button" class="btn btn-danger btn-sm remove-item">&times;</button></td></tr>`;
        itemsBody.insertAdjacentHTML('beforeend', html);
        itemIndex++;
    });

    // Remove Item Row
    itemsBody.addEventListener('click', function(e) {
        if (e.target.classList.contains('remove-item')) {
            e.target.closest('tr').remove();
        }
    });

    // Update vendor headers and columns in items table
    function updateVendorHeaders() {
        const vendorNames = Array.from(document.querySelectorAll('.vendor-select')).map(sel => {
            return sel.options[sel.selectedIndex]?.text || '-- Vendor --';
        });
        const theadRow = itemsTable.querySelector('thead tr');
        // Remove old vendor headers
        while (theadRow.children.length > 4) {
            theadRow.removeChild(theadRow.children[4]);
        }
        // Add new vendor headers
        vendorNames.forEach(name => {
            const th = document.createElement('th');
            th.textContent = name;
            theadRow.insertBefore(th, theadRow.children[theadRow.children.length - 1]);
        });

        // Update each item row to have the correct number of vendor columns
        itemsBody.querySelectorAll('tr').forEach(row => {
            // Remove old vendor columns
            while (row.children.length > 5) {
                row.removeChild(row.children[4]);
            }
            // Add new vendor columns
            vendorNames.forEach(() => {
                const td = document.createElement('td');
                td.innerHTML = `<input type="text" class="form-control" name="vendor_values[]">`;
                row.insertBefore(td, row.children[row.children.length - 1]);
            });
        });
    }
});
</script>
@endsection