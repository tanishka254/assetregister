@extends('layouts.admin')

@section('content')
<h2>Vendor List</h2>

<a href="{{ route('vendors.exportExcel') }}" class="btn btn-success mb-3">Download Vendor List</a>

<form action="{{ route('vendors.import') }}" method="POST" enctype="multipart/form-data" class="d-flex gap-2 mb-3">
    @csrf
    <input type="file" name="file" class="form-control w-auto" required>
    <button type="submit" class="btn btn-primary">Import Excel</button>
</form>


<form method="GET" action="{{ route('vendors.index') }}">
    <table class="table table-bordered table-striped">
        <thead>
            {{-- Filter Inputs Row --}}
            <tr>
                <th><input type="text" name="id" value="{{ request('id') }}" class="form-control" placeholder="ID"></th>
                <!-- <th><input type="text" name="area_office" value="{{ request('area_office') }}" class="form-control" placeholder="Area Office"></th> -->
                <th><input type="text" name="vendor_firm_name" value="{{ request('vendor_firm_name') }}" class="form-control" placeholder="Vendor Name"></th>
                <th><input type="text" name="business_of_vendor" value="{{ request('business_of_vendor') }}" class="form-control" placeholder="Business"></th>
                <th><input type="text" name="full_address" value="{{ request('full_address') }}" class="form-control" placeholder="Address"></th>
                <th><input type="text" name="contact_no_1" value="{{ request('contact_no_1') }}" class="form-control" placeholder="Contact 1"></th>
                
                <th><input type="text" name="contact_no_2" value="{{ request('contact_no_2') }}" class="form-control" placeholder="Contact 2"></th>
                <th><input type="email" name="vendor_email" value="{{ request('vendor_email') }}" class="form-control" placeholder="Email"></th>
                <th><input type="text" name="bank_name" value="{{ request('bank_name') }}" class="form-control" placeholder="Bank Name"></th>
                <th><input type="text" name="branch_name" value="{{ request('branch_name') }}" class="form-control" placeholder="Branch"></th>
                <th><input type="text" name="account_number" value="{{ request('account_number') }}" class="form-control" placeholder="Account #"></th>
                <th><input type="text" name="ifsc_code" value="{{ request('ifsc_code') }}" class="form-control" placeholder="IFSC"></th>
                <th><input type="text" name="pan_no" value="{{ request('pan_no') }}" class="form-control" placeholder="PAN"></th>
                <th><input type="text" name="cst_no" value="{{ request('cst_no') }}" class="form-control" placeholder="CST"></th>
                <th><input type="text" name="state_st_no" value="{{ request('state_st_no') }}" class="form-control" placeholder="State ST"></th>
                <th><input type="text" name="tin_no" value="{{ request('tin_no') }}" class="form-control" placeholder="TIN"></th>
                <th><input type="text" name="service_tax_no" value="{{ request('service_tax_no') }}" class="form-control" placeholder="Service Tax No"></th>
                <th><input type="text" name="reg_date" value="{{ request('reg_date') }}" class="form-control" placeholder="DD-MM-YYYY"></th>
                <th colspan="6">
                    <button type="submit" class="btn btn-primary">Search</button>
                    <a href="{{ route('vendors.index') }}" class="btn btn-secondary">Reset</a>
                </th>
            </tr>

            {{-- Column Headers --}}
            <tr>
                <th>ID</th>
                
                <th>Vendor/Firm Name</th>
                <th>Business of Vendor</th>
                <th>Full Address</th>
                <th>Contact No. 1</th>
                <th>Contact No. 2</th>
                <th>Email</th>

                <th>Bank Name</th>
                <th>Branch Name</th>
                <th>Account Number</th>
                <th>IFSC Code</th>
                <th>PAN No.</th>
                <th>CST No.</th>
                <th>State ST No.</th>
                <th>TIN No.</th>
                <th>Service Tax No.</th>
                <th>Registration Date</th>
                <th>Firm Registration Image</th>
                <th>PAN Card Image</th>
                <th>CST Certificate Image</th>
                <th>TIN Certificate Image</th>
                <th>Service Tax Certificate Image</th>
                <th>Action</th>
            </tr>
        </thead>

        <tbody>
            @foreach ($vendors as $vendor)
            <tr>
                <td>{{ $vendor->id }}</td>
                
                <td>{{ $vendor->vendor_firm_name }}</td>
                <td>{{ $vendor->business_of_vendor }}</td>
                <td>{{ $vendor->full_address }}</td>
                <td>{{ $vendor->contact_no_1 }}</td>
                <td>{{ $vendor->contact_no_2 }}</td>
                <td>{{ $vendor->vendor_email }}</td>
                <td>{{ $vendor->bank_name }}</td>
                <td>{{ $vendor->branch_name }}</td>
                <td>{{ $vendor->account_number }}</td>
                <td>{{ $vendor->ifsc_code }}</td>
                <td>{{ $vendor->pan_no }}</td>
                <td>{{ $vendor->cst_no }}</td>
                <td>{{ $vendor->state_st_no }}</td>
                <td>{{ $vendor->tin_no }}</td>
                <td>{{ $vendor->service_tax_no }}</td>
                <td>{{ \Carbon\Carbon::parse($vendor->reg_date)->format('d-m-Y') }}</td>

                <td>
                    @if($vendor->firm_reg_image)
                        <a href="{{ asset('storage/' . $vendor->firm_reg_image) }}" target="_blank">
                        <img src="{{ asset('storage/'.$vendor->firm_reg_image) }}" alt="Firm Reg" width="80" />
                        </a>
                    @endif
                </td>

                <td>
                    @if($vendor->pan_card_image)
                        <a href="{{ asset('storage/' . $vendor->pan_card_image) }}" target="_blank">
                        <img src="{{ asset('storage/'.$vendor->pan_card_image) }}" alt="PAN Card" width="80" />
                        </a>
                    @endif
                </td>

                <td>
                    @if($vendor->cst_cert_image)
                        <a href="{{ asset('storage/' . $vendor->cst_cert_image) }}" target="_blank">
                        <img src="{{ asset('storage/'.$vendor->cst_cert_image) }}" alt="CST Cert" width="80" />
                        </a>
                    @endif
                </td>

                <td>
                    @if($vendor->tin_cert_image)
                        <a href="{{ asset('storage/' . $vendor->tin_cert_image) }}" target="_blank">
                        <img src="{{ asset('storage/'.$vendor->tin_cert_image) }}" alt="TIN Cert" width="80" />
                        </a>
                    @endif
                </td>

                <td>
                    @if($vendor->service_tax_cert_image)
                        <a href="{{ asset('storage/' . $vendor->service_tax_cert_image) }}" target="_blank">
                        <img src="{{ asset('storage/'.$vendor->service_tax_cert_image) }}" alt="Service Tax Cert" width="80" />
                        </a>
                    @endif
                </td>

                <td>
                    <a href="{{ route('vendors.edit', $vendor->id) }}" class="btn btn-sm btn-primary">Edit</a>

                    <form action="{{ route('vendors.destroy', $vendor->id) }}" method="POST" style="display:inline-block;">
                        @csrf
                        @method('DELETE')
                        <button class="btn btn-sm btn-danger" onclick="return confirm('Are you sure?')">Delete</button>
                    </form>
                </td>
            </tr>
            @endforeach
        </tbody>
    </table>
    <div class="d-flex justify-content-center mt-3">
    {{ $vendors->withQueryString()->links() }}


</form>
@endsection
