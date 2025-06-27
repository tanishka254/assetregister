<?php

// app/Imports/VendorImport.php


namespace App\Imports;

use App\Models\Vendor;
use Maatwebsite\Excel\Concerns\ToModel;
use Maatwebsite\Excel\Concerns\WithHeadingRow;
use PhpOffice\PhpSpreadsheet\Shared\Date;
use Carbon\Carbon;
use Illuminate\Support\Facades\Log;

class VendorImport implements ToModel, WithHeadingRow
{
    public function model(array $row)
    {
        try {
            $rawDate = $row['registration_date'] ?? null;

            // Only use excelToDateTimeObject if it's truly numeric
            if (is_numeric($rawDate)) {
                $registrationDate = Date::excelToDateTimeObject($rawDate);
            }
            // Otherwise, if it’s a non-empty string, parse with Carbon
            elseif (is_string($rawDate) && trim($rawDate) !== '') {
                $registrationDate = Carbon::parse($rawDate);
            }
            else {
                $registrationDate = null;
            }

            return new Vendor([
                'vendor_firm_name'   => $row['vendor_firm_name']   ?? null,
                'business_of_vendor' => $row['business_of_vendor'] ?? null,
                'full_address'       => $row['full_address']       ?? null,
                'contact_no_1'       => $row['contact_no_1']       ?? null,
                'contact_no_2'       => $row['contact_no_2']       ?? null,
                'vendor_email'              => $row['email']              ?? null,
                'bank_name'          => $row['bank_name']          ?? null,
                'branch_name'        => $row['branch_name']        ?? null,
                'account_number'     => $row['account_number']     ?? null,
                'ifsc_code'          => $row['ifsc_code']          ?? null,
                'pan_no'             => $row['pan_no']             ?? null,
                'cst_no'             => $row['cst_no']             ?? null,
                'state_st_no'        => $row['state_st_no']        ?? null,
                'tin_no'             => $row['tin_no']             ?? null,
                'service_tax_no'     => $row['service_tax_no']     ?? null,
                'registration_date'  => $registrationDate,
            ]);
        } catch (\Exception $e) {
            Log::error('Vendor Import Error: ' . $e->getMessage(), $row);
            return null;
        }
    }
}
