<?php

namespace App\Exports;

use App\Models\Vendor;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;

class VendorsExport implements FromCollection, WithHeadings
{
    public function collection()
    {
        return Vendor::select([
            'area_office',
            'vendor_firm_name',
            'business_of_vendor',
            'full_address',
            'contact_no_1',
            'contact_no_2',
            'bank_name',
            'branch_name',
            'account_number',
            'ifsc_code',
            'pan_no',
            'cst_no',
            'state_st_no',
            'tin_no',
            'service_tax_no',
            'reg_date',
        ])->get();
    }

    public function headings(): array
    {
        return [
            'Area Office',
            'Vendor Name',
            'Business Type',
            'Full Address',
            'Contact No. 1',
            'Contact No. 2',
            'Bank Name',
            'Branch Name',
            'Account Number',
            'IFSC Code',
            'PAN No.',
            'CST No.',
            'State ST No.',
            'TIN No.',
            'Service Tax No.',
            'Registration Date',
        ];
    }
}
