<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class FixedAssetRegister extends Model
{
    protected $fillable = [
        's_no', 'opening_qty', 'opening_amount', 'vendor_id', 'project_id', 'asset_code', 
        'invoice_no', 'location', 'purchase_qty', 'purchase_amount', 'sale_qty', 'sale_amount', 
        'depreciation', 'closing_qty', 'closing_amount',
    ];

    public function vendor()
    {
        return $this->belongsTo(Vendor::class);
    }
   
    // app/Models/FixedAssetRegister.php
    public function project()
    {
        return $this->belongsTo(AssetCode::class, 'project_id');
    }

    
    public function assetCode()
{
        return $this->belongsTo(AssetCode::class, 'project_id');
}
   
public function assetCodeByProject()
{
    // 'project' is the column in asset_codes, 'project_id' is the column in fixed_asset_registers
    return $this->belongsTo(\App\Models\AssetCode::class, 'project_id', 'project');
}
}
