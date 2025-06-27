<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class PurchaseVendor extends Model
{
    protected $fillable = [
        'purchase_processing_document_id',
        'vendor_id',
        'number',
        'address',
        'payment_terms',
        'status',
        'comment',
        
        // add other fields as needed
    ];

    public function vendor()
{
    return $this->belongsTo(Vendor::class);
}
    public function document()
    {
        return $this->belongsTo(PurchaseProcessingDocument::class, 'purchase_processing_document_id');
    }
}
