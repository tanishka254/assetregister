<?php

namespace App\Exports;

use App\Models\FixedAssetRegister;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;

class FixedAssetRegisterExport implements FromCollection, WithHeadings
{
    public function collection()
    {
        return FixedAssetRegister::with(['vendor', 'project'])->get()->map(function ($asset) {
            return [
                'S.No' => $asset->s_no,
                'Vendor' => $asset->vendor->vendor_firm_name ?? 'N/A',
                'Project' => $asset->project->project_id ?? 'N/A',
                'Asset Code' => $asset->asset_code,
                'Invoice No' => $asset->invoice_no,
                'Location' => $asset->location,
                'Opening Qty' => $asset->opening_qty,
                'Opening Amount' => $asset->opening_amount,
                'Purchase Qty' => $asset->purchase_qty,
                'Purchase Amount' => $asset->purchase_amount,
                'Sale Qty' => $asset->sale_qty,
                'Sale Amount' => $asset->sale_amount,
                'Depreciation' => $asset->depreciation,
                'Closing Qty' => $asset->closing_qty,
                'Closing Amount' => $asset->closing_amount,
            ];
        });
    }

    public function headings(): array
    {
        return [
            'S.No', 'Vendor', 'Project', 'Asset Code', 'Invoice No', 'Location',
            'Opening Qty', 'Opening Amount',
            'Purchase Qty', 'Purchase Amount',
            'Sale Qty', 'Sale Amount',
            'Depreciation',
            'Closing Qty', 'Closing Amount',
        ];
    }
}

