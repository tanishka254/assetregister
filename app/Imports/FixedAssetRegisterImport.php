<?php

namespace App\Imports;

use App\Models\FixedAssetRegister;
use Illuminate\Support\Collection;
use Maatwebsite\Excel\Concerns\ToModel;
use Maatwebsite\Excel\Concerns\WithHeadingRow;

class FixedAssetRegisterImport implements ToModel, WithHeadingRow
{
    public function model(array $row)
    {
        try {
            return new FixedAssetRegister([
                's_no'             => $row['s_no'],
                'opening_qty'      => (int) $row['opening_qty'],
                'opening_amount'   => (float) $row['opening_amount'],
                'vendor_id'        => (int) $row['vendor_id'],
                'project_id'       => $row['project_id'],
                'asset_code'       => $row['asset_code'],
                'invoice_no'       => $row['invoice_no'],
                'location'         => $row['location'],
                'purchase_qty'     => (int) $row['purchase_qty'],
                'purchase_amount'  => (float) $row['purchase_amount'],
                'sale_qty'         => (int) $row['sale_qty'],
                'sale_amount'      => (float) $row['sale_amount'],
                'depreciation'     => (float) $row['depreciation'],
                'closing_qty'      => (int) $row['closing_qty'],
                'closing_amount'   => (float) $row['closing_amount'],
            ]);
        } catch (\Throwable $e) {
            \Log::error('Import error: ' . $e->getMessage());
            return null; // Skip row if any error occurs
        }
    }
}
