<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\PurchaseOrder;
use App\Models\PurchaseProcessingDocument;


class PDHRController extends Controller
{   


    public function ppdDocuments(Request $request)
{
    $query = PurchaseProcessingDocument::whereNull('pdhr_status'); // Only pending

    // Optional filters
    if ($request->filled('description')) {
        $query->where('description', 'like', '%' . $request->description . '%');
    }
    if ($request->filled('name_of_work')) {
        $query->where('name_of_work', 'like', '%' . $request->name_of_work . '%');
    }
    if ($request->filled('date')) {
        $query->whereDate('date', $request->date);
    }

    $documents = $query->get();

    return view('dashboards.pdhr_ppd_documents', compact('documents'));
}
    public function purchaseOrders(Request $request)
    {
        $query = PurchaseOrder::query();

        if ($request->filled('vendor_name')) {
            $query->where('vendor_name', 'like', '%' . $request->vendor_firm_name . '%');
        }
        if ($request->filled('reference')) {
            $query->where('reference', 'like', '%' . $request->reference . '%');
        }
        if ($request->filled('date')) {
            $query->whereDate('date', $request->date);
        }
        if ($request->filled('terms')) {
            $query->where('terms', 'like', '%' . $request->terms . '%');
        }
        if ($request->filled('authorized_by')) {
            $query->where('authorized_by', 'like', '%' . $request->authorized_by . '%');
        }
        if ($request->filled('pd_hr_status')) {
    if ($request->pdhr_status == 'Pending') {
        $query->whereNull('pd_hr_status');
    } else {
        $query->where('pd_hr_status', $request->pd_hr_status);
    }
}

        $purchaseOrders = $query->paginate(10); // 10 items per page

        //  $orders = PurchaseOrder::whereNull('pdhr_status')->get();

        return view('dashboards.pdhr_purchase_orders', compact('purchaseOrders'));
    }

    public function pdhrApprove($id)
{
    $order = PurchaseOrder::findOrFail($id);
    $order->pdhr_status = 'Approved';
    $order->save();

    return back()->with('success', 'Purchase Order Approved');
}

public function pdhrReject($id)
{
    $order = PurchaseOrder::findOrFail($id);
    $order->pdhr_status = 'Rejected';
    $order->save();

    return back()->with('error', 'Purchase Order Rejected');
}

}

