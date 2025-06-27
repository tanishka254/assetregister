@extends('layouts.admin')

@section('content')
<div class="container mt-4">
    <h2>Edit Vendor</h2>

    <form action="{{ route('vendors.update', $vendor->id) }}" method="POST" enctype="multipart/form-data">
        @csrf
        @method('PUT')

        <div class="mb-3">
            <label>Area Office</label>
            <input type="text" name="area_office" class="form-control" value="{{ $vendor->area_office }}" required>
        </div>

        <div class="mb-3">
            <label>Vendor/Firm Name</label>
            <input type="text" name="vendor_name" class="form-control" value="{{ $vendor->vendor_name }}" required>
        </div>

        <div class="mb-3">
            <label>Business of Vendor</label>
            <input type="text" name="business_type" class="form-control" value="{{ $vendor->business_type }}">
        </div>

        <div class="mb-3">
            <label>Full Address</label>
            <textarea name="address" class="form-control">{{ $vendor->address }}</textarea>
        </div>

        <div class="mb-3">
            <label>Contact No. 1</label>
            <input type="text" name="contact_no_1" class="form-control" value="{{ $vendor->contact_no_1 }}">
        </div>

        <div class="mb-3">
            <label>Contact No. 2</label>
            <input type="text" name="contact_no_2" class="form-control" value="{{ $vendor->contact_no_2 }}">
        </div>

        <div class="mb-3">
            <label>Bank Name</label>
            <input type="text" name="bank_name" class="form-control" value="{{ $vendor->bank_name }}">
        </div>

        <div class="mb-3">
            <label>Branch Name</label>
            <input type="text" name="branch_name" class="form-control" value="{{ $vendor->branch_name }}">
        </div>

        <div class="mb-3">
            <label>Account Number</label>
            <input type="text" name="account_no" class="form-control" value="{{ $vendor->account_no }}">
        </div>

        <div class="mb-3">
            <label>IFSC Code</label>
            <input type="text" name="ifsc_code" class="form-control" value="{{ $vendor->ifsc_code }}">
        </div>

        <div class="mb-3">
            <label>PAN No.</label>
            <input type="text" name="pan_no" class="form-control" value="{{ $vendor->pan_no }}">
        </div>

        <div class="mb-3">
            <label>GST No.</label>
            <input type="text" name="gst_no" class="form-control" value="{{ $vendor->gst_no }}">
        </div>

        <div class="mb-3">
            <label>Service Tax No.</label>
            <input type="text" name="service_tax_no" class="form-control" value="{{ $vendor->service_tax_no }}">
        </div>

        <div class="mb-3">
            <label>Registration Date</label>
            <input type="date" name="reg_date" class="form-control" value="{{ $vendor->reg_date }}">
        </div>

        <!-- Optional file upload fields -->
        <div class="mb-3">
            <label>Firm Reg. Image</label>
            <input type="file" name="firm_reg_image" class="form-control">
        </div>

        <div class="mb-3">
            <label>PAN Card Image</label>
            <input type="file" name="pan_card_image" class="form-control">
        </div>

        <div class="mb-3">
            <label>CST Cert. Image</label>
            <input type="file" name="cst_cert_image" class="form-control">
        </div>

        <div class="mb-3">
            <label>TIN Cert. Image</label>
            <input type="file" name="tin_cert_image" class="form-control">
        </div>

        <div class="mb-3">
            <label>Service Tax Cert. Image</label>
            <input type="file" name="service_tax_cert_image" class="form-control">
        </div>

        <button type="submit" class="btn btn-primary">Update Vendor</button>
    </form>
</div>
@endsection
