<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;



class AssetCode extends Model
{   use HasFactory;
    protected $fillable = [
    'state',
    'office_type',
    'office_name', 'item_type', 'item_name', 'item_code', 'project_id', 'qty','unit_cost',
    'g_total', 'vendor_id', 'bill_no', 'date', 'remark',
];

public function vendor()
{
    return $this->belongsTo(Vendor::class);
}

}
