<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class PurchaseProcessingDocument extends Model
{   
   protected $fillable = [
        'description',
        'name_of_work',
        'date',
        'purchase_processing_document_id','vendor_id','number',
        'full_address','item','specification',
        'quantity', 'unit', 'vendor_data','purchase_processing_document_id',
         'contact_no_1',
         'comment' ,
         'user_id', // Add user_id to fillable
         'pd_hr_status',
        'manager_finance_status',
        'coo_status',// Uncomment if you want to store vendor contact number
        // add other fields as needed
    ];
      public function vendors()
    {
        return $this->hasMany(PurchaseVendor::class, 'purchase_processing_document_id');
    }

    // ✅ Define relationship with PurchaseItem
    public function items()
    {
        return $this->hasMany(PurchaseItem::class, 'purchase_processing_document_id');
    }

   public function user()
{
    return $this->belongsTo(\App\Models\User::class, 'user_id');
}



}
