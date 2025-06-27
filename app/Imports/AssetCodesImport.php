<?php

namespace App\Imports;

use App\Models\AssetCode;
use PhpOffice\PhpSpreadsheet\Shared\Date;
use Carbon\Carbon;
use Illuminate\Support\Facades\Log;
use Maatwebsite\Excel\Concerns\ToModel;
use Maatwebsite\Excel\Concerns\WithHeadingRow;

class AssetCodesImport implements ToModel, WithHeadingRow
{
    /**
     * @param array $row
     *
     * @return \Illuminate\Database\Eloquent\Model|null
     */
    public function model(array $row)
    {
        try {
            // Sanitize numerics
            $qty = isset($row['qty']) && is_numeric($row['qty']) ? (int) $row['qty'] : null;
            $g_total = isset($row['g_total']) && is_numeric($row['g_total']) ? (float) $row['g_total'] : null;
            $vendor_id = isset($row['vendor_id']) && is_numeric($row['vendor_id']) ? (int) $row['vendor_id'] : null;

            if (is_null($qty) || is_null($g_total) || is_null($vendor_id)) {
                return null; // skip if required numeric fields are invalid
            }

            // Handle date: Excel timestamp or string
            $dateValue = $row['date'] ?? null;
            if (is_numeric($dateValue)) {
                $date = Date::excelToDateTimeObject($dateValue);
            } else {
                $date = Carbon::parse($dateValue);
            }

            return new AssetCode([
                'state'        => $row['state'] ?? '',
                'office_type'  => $row['office_type'] ?? '',
                'office_name'  => $row['office_name'] ?? '',
                'item_type'    => $row['item_type'] ?? '',
                'item_name'    => $row['item_name'] ?? '',
                'item_code'    => $row['item_code'] ?? '',
                'project_id'   => $row['project_id'] ?? '',
                'qty'          => $qty,
                'g_total'      => $g_total,
                'vendor_id'    => $vendor_id,
                'bill_no'      => $row['bill_no'] ?? '',
                'date'         => $date,
                'remark'       => $row['remark'] ?? '',
            ]);
        } catch (\Exception $e) {
            Log::error('Import Error: ' . $e->getMessage());
            return null;
        }
    }
}
