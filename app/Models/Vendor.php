<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Vendor extends Model
{
    protected $fillable = [
    'area_office',
    'vendor_firm_name',
    'business_of_vendor',
    'full_address',
    'contact_no_1',
    'contact_no_2',
    'vendor_email',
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
    'firm_reg_image',
    'pan_card_image',
    'cst_cert_image',
    'tin_cert_image',
    'service_tax_cert_image',
];

}
