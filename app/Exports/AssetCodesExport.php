<?php

namespace App\Exports;

use App\Models\AssetCode;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;

class AssetCodesExport implements FromCollection, WithHeadings
{
    public function collection()
    {
        return AssetCode::with('vendor')->get()->map(function ($asset) {
            return [
                $asset->id,
                $asset->serial_no,
                 strtoupper($asset->office_type), // new
                $asset->office_name,      
                $asset->item_type,
                $asset->item_name,
                $asset->item_code,
                $asset->project,
                $asset->qty,
                $asset->g_total,
                optional($asset->vendor)->vendor_firm_name,
                $asset->bill_no,
                $asset->date,
                $asset->remark,
            ];
        });
    }

    public function headings(): array
    {
        return [
            'ID', 'Serial No',  'Office Type',    // changed
            'Office Name',  'Item Type', 'Item Name',
            'Item Code', 'Project', 'Qty', 'Grand Total',
            'Vendor Name', 'Bill No', 'Date', 'Remark'
        ];
    }
}
