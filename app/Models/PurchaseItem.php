<?php


namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class PurchaseItem extends Model
{
    protected $fillable = [
        'purchase_processing_document_id',
        'item',
        'specification',
        'quantity',
        'unit',
        'vendor_data',
        'payment_terms', // Add this field if needed
        'status',
        'comment', // Add this field if needed
         // Add this field if needed
        // add other fields as needed
    ];
       public function document()
    {
        return $this->belongsTo(PurchaseProcessingDocument::class, 'purchase_processing_document_id');
    }
}