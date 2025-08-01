<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class PurchaseOrderItem extends Model
{
    use HasFactory;

    protected $fillable = [
        'purchase_order_id',
        'qty',
        'item',
        'description',
        'price',
        'gst',
        'line_total'
    ];

    public function purchaseOrder()
    {
        return $this->belongsTo(PurchaseOrder::class);
    }
    public function index(Request $request)
{
    $query = PurchaseOrder::query();

    if ($request->has('pdhr_status')) {
        $query->where('pdhr_status', $request->pd_hr_status);
    }

    

    $orders = $query->get();

    return view('purchase_orders.index', compact('orders'));
}

}
   //

