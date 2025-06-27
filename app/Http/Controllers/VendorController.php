<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Vendor;
use App\Exports\VendorsExport;
use Maatwebsite\Excel\Facades\Excel;
use App\Imports\VendorImport;
class VendorController extends Controller
{   
    


    public function showImportForm()
    {
        return view('vendors.import');
    }

    /**
     * Handle the import from the uploaded Excel file.
     */
    public function import(Request $request)
    {
        // Validate that an Excel file is uploaded
        $request->validate([
            'file' => 'required|file|mimes:xls,xlsx'
        ]);

        // Import the file using the VendorImport class
        Excel::import(new VendorImport, $request->file('file'));

        return back()->with('success', 'Vendors imported successfully!');
    }
    public function getVendor($id)
{
    $vendor = Vendor::findOrFail($id);
    return response()->json([
        'phone' => $vendor->contact_no_1,
        'address' => $vendor->full_address,
    ]);
}

    public function show($id)
{
    // Optional: redirect or return not found
    return redirect()->route('vendors.index');
}

//     public function download()
// {
//     return Excel::download(new VendorsExport, 'vendors.xlsx');
// }
    public function downloadVendors()
{
    return Excel::download(new VendorsExport, 'vendor_list.xlsx');
}

//     public function exportExcel()
// {
//     return Excel::download(new VendorsExport, 'vendor_list.xlsx');
// }
// Show the vendor registration form
    public function edit($id)
{
    $vendor = Vendor::findOrFail($id);
    return view('vendors.edit', compact('vendor'));
}

    public function update(Request $request, $id)
    {
        $vendor = Vendor::findOrFail($id);
        $vendor->update($request->all());
        return redirect()->route('vendors.index')->with('success', 'Vendor updated successfully.');
    }

    public function destroy($id)
    {
        Vendor::findOrFail($id)->delete();
        return redirect()->route('vendors.index')->with('success', 'Vendor deleted successfully.');
    }

public function index(Request $request)
{
    $query = Vendor::query();

    // Apply filters based on the request inputs
    if ($request->filled('id')) {
        $query->where('id', $request->id);
    }

    

    if ($request->filled('vendor_firm_name')) {
        $query->where('vendor_firm_name', 'like', '%' . $request->vendor_firm_name . '%');
    }

    if ($request->filled('business_of_vendor')) {
        $query->where('business_of_vendor', 'like', '%' . $request->business_of_vendor . '%');
    }

    if ($request->filled('full_address')) {
        $query->where('full_address', 'like', '%' . $request->full_address . '%');
    }

    if ($request->filled('contact_no_1')) {
        $query->where('contact_no_1', 'like', '%' . $request->contact_no_1 . '%');
    }

    if ($request->filled('contact_no_2')) {
        $query->where('contact_no_2', 'like', '%' . $request->contact_no_2 . '%');
    }
    if ($request->filled('vendor_email')) {
        $query->where('vendor_email', 'like', '%' . $request->vendor_email . '%');
    }

    if ($request->filled('bank_name')) {
        $query->where('bank_name', 'like', '%' . $request->bank_name . '%');
    }

    if ($request->filled('branch_name')) {
        $query->where('branch_name', 'like', '%' . $request->branch_name . '%');
    }

    if ($request->filled('account_number')) {
        $query->where('account_number', 'like', '%' . $request->account_number . '%');
    }

    if ($request->filled('ifsc_code')) {
        $query->where('ifsc_code', 'like', '%' . $request->ifsc_code . '%');
    }

    if ($request->filled('pan_no')) {
        $query->where('pan_no', 'like', '%' . $request->pan_no . '%');
    }

    if ($request->filled('cst_no')) {
        $query->where('cst_no', 'like', '%' . $request->cst_no . '%');
    }

    if ($request->filled('state_st_no')) {
        $query->where('state_st_no', 'like', '%' . $request->state_st_no . '%');
    }

    if ($request->filled('tin_no')) {
        $query->where('tin_no', 'like', '%' . $request->tin_no . '%');
    }

    if ($request->filled('service_tax_no')) {
        $query->where('service_tax_no', 'like', '%' . $request->service_tax_no . '%');
    }

    if ($request->filled('reg_date')) {
        // Parse date if it's in d-m-Y format
        try {
            $date = \Carbon\Carbon::createFromFormat('d-m-Y', $request->reg_date)->format('Y-m-d');
            $query->whereDate('reg_date', $date);
        } catch (\Exception $e) {
            // Ignore invalid date format
        }
    }

    // Fetch results
    $vendors = $query->latest()->paginate(10); // 10 records per page


    return view('vendors.index', compact('vendors'));
}

    // public function index()
    // {
    //     // You can return a view or simple message for now
    //     return view('vendors.index');  // create this view if you want
    // }

    public function create()
    {
        return view('vendor.create');
    }

    // Handle form submission and save vendor data
    public function store(Request $request)
    {
        $request->validate([
           
            'vendor_firm_name' => 'nullable|string|max:255',
            'business_of_vendor' => 'nullable|string|max:255',
            'full_address' => 'nullable|string',
            'contact_no_1' => 'nullable|string|max:20',
            'contact_no_2' => 'nullable|string|max:20',
            'vendor_email' => 'nullable|email|max:255',
            'bank_name' => 'nullable|string|max:255',
            'branch_name' => 'nullable|string|max:255',
            'account_number' => 'nullable|string|max:50',
            'ifsc_code' => 'nullable|string|max:20',
            'pan_no' => 'nullable|string|max:20',
            'cst_no' => 'nullable|string|max:20',
            'state_st_no' => 'nullable|string|max:20',
            'tin_no' => 'nullable|string|max:20',
            'service_tax_no' => 'nullable|string|max:20',
            'reg_date' => 'nullable|date',

            'firm_reg_image' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
            'pan_card_image' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
            'cst_cert_image' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
            'tin_cert_image' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
            'service_tax_cert_image' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
        ]);

        $vendor = new Vendor();

        
        $vendor->vendor_firm_name = $request->vendor_firm_name;
        $vendor->business_of_vendor = $request->business_of_vendor;
        $vendor->full_address = $request->full_address;
        $vendor->contact_no_1 = $request->contact_no_1;
        $vendor->contact_no_2 = $request->contact_no_2;
        $vendor->vendor_email = $request->vendor_email;
        $vendor->bank_name = $request->bank_name;
        $vendor->branch_name = $request->branch_name;
        $vendor->account_number = $request->account_number;
        $vendor->ifsc_code = $request->ifsc_code;
        $vendor->pan_no = $request->pan_no;
        $vendor->cst_no = $request->cst_no;
        $vendor->state_st_no = $request->state_st_no;
        $vendor->tin_no = $request->tin_no;
        $vendor->service_tax_no = $request->service_tax_no;
        $vendor->reg_date = $request->reg_date;

        // Handle image uploads
        if ($request->hasFile('firm_reg_image')) {
            $vendor->firm_reg_image = $request->file('firm_reg_image')->store('vendor_images', 'public');
        }
        if ($request->hasFile('pan_card_image')) {
            $vendor->pan_card_image = $request->file('pan_card_image')->store('vendor_images', 'public');
        }
        if ($request->hasFile('cst_cert_image')) {
            $vendor->cst_cert_image = $request->file('cst_cert_image')->store('vendor_images', 'public');
        }
        if ($request->hasFile('tin_cert_image')) {
            $vendor->tin_cert_image = $request->file('tin_cert_image')->store('vendor_images', 'public');
        }
        if ($request->hasFile('service_tax_cert_image')) {
            $vendor->service_tax_cert_image = $request->file('service_tax_cert_image')->store('vendor_images', 'public');
        }

        $vendor->save();

        return redirect()->route('vendor.registration')->with('success', 'Vendor registered successfully!');
    }
}
