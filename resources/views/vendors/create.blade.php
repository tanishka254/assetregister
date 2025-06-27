@extends('layouts.admin')

@section('content')
<div class="container mt-4">
    <h2>Vendor Registration</h2>

    @if(session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif

    <form action="{{ route('vendor.store') }}" method="POST" enctype="multipart/form-data">
        @csrf

        <div class="mb-3">
            <label>Area Office</label>
            <input type="text" name="area_office" class="form-control" value="{{ old('area_office') }}">
        </div>

        <div class="mb-3">
            <label>Vendor/Firm Name</label>
            <input type="text" name="vendor_firm_name" class="form-control" value="{{ old('vendor_firm_name') }}">
        </div>

        <div class="mb-3">
            <label>Business of Vendor</label>
            <input type="text" name="business_of_vendor" class="form-control" value="{{ old('business_of_vendor') }}">
        </div>

        <div class="mb-3">
            <label>Full Address</label>
            <textarea name="full_address" class="form-control">{{ old('full_address') }}</textarea>
        </div>

        <div class="mb-3">
            <label>Contact No. 1</label>
            <input type="text" name="contact_no_1" class="form-control" value="{{ old('contact_no_1') }}">
        </div>

        <div class="mb-3">
            <label>Contact No. 2</label>
            <input type="text" name="contact_no_2" class="form-control" value="{{ old('contact_no_2') }}">
        </div>

        <div class="mb-3">
            <label>Bank Name</label>
            <input type="text" name="bank_name" class="form-control" value="{{ old('bank_name') }}">
        </div>

        <div class="mb-3">
            <label>Branch Name</label>
            <input type="text" name="branch_name" class="form-control" value="{{ old('branch_name') }}">
        </div>

        <div class="mb-3">
            <label>Account Number</label>
            <input type="text" name="account_number" class="form-control" value="{{ old('account_number') }}">
        </div>

        <div class="mb-3">
            <label>IFSC Code</label>
            <input type="text" name="ifsc_code" class="form-control" value="{{ old('ifsc_code') }}">
        </div>

        <div class="mb-3">
            <label>PAN No.</label>
            <input type="text" name="pan_no" class="form-control" value="{{ old('pan_no') }}">
        </div>

        <div class="mb-3">
            <label>CST No.</label>
            <input type="text" name="cst_no" class="form-control" value="{{ old('cst_no') }}">
        </div>

        <div class="mb-3">
            <label>State ST No.</label>
            <input type="text" name="state_st_no" class="form-control" value="{{ old('state_st_no') }}">
        </div>

        <div class="mb-3">
            <label>TIN No.</label>
            <input type="text" name="tin_no" class="form-control" value="{{ old('tin_no') }}">
        </div>

        <div class="mb-3">
            <label>Service Tax No.</label>
            <input type="text" name="service_tax_no" class="form-control" value="{{ old('service_tax_no') }}">
        </div>

        <div class="mb-3">
            <label>Registration Date</label>
            <input type="date" name="reg_date" class="form-control" value="{{ old('reg_date') }}">
        </div>

        <div class="mb-3">
            <label>Firm Registration Image</label>
            <input type="file" name="firm_reg_image" class="form-control">
        </div>

        <div class="mb-3">
            <label>PAN Card Image</label>
            <input type="file" name="pan_card_image" class="form-control">
        </div>

        <div class="mb-3">
            <label>CST Certificate Image</label>
            <input type="file" name="cst_cert_image" class="form-control">
        </div>

        <div class="mb-3">
            <label>TIN Certificate Image</label>
            <input type="file" name="tin_cert_image" class="form-control">
        </div>

        <div class="mb-3">
            <label>Service Tax Certificate Image</label>
            <input type="file" name="service_tax_cert_image" class="form-control">
        </div>

        <button type="submit" class="btn btn-primary">Register Vendor</button>
    </form>
</div>
@endsection
