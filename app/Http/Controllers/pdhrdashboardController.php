<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\PurchaseOrder;
use App\Models\PurchaseProcessingDocument;

class PdhrDashboardController extends Controller
{
    public function index()
    {
        // Purchase Orders status counts
        $poCounts = [
            'pending' => PurchaseOrder::where('pdhr_status', 'pending')->count(),
            'approved' => PurchaseOrder::where('pdhr_status', 'approved')->count(),
            'rejected' => PurchaseOrder::where('pdhr_status', 'rejected')->count(),
        ];

        // Purchase Processing Documents status counts
        $ppdCounts = [
            'pending' => PurchaseProcessingDocument::where('pd_hr_status', 'pending')->count(),
            'approved' => PurchaseProcessingDocument::where('pd_hr_status', 'approved')->count(),
            'rejected' => PurchaseProcessingDocument::where('pd_hr_status', 'rejected')->count(),
        ];

        // Fetch data for table views
        $purchaseOrders = [
            'pending' => PurchaseOrder::where('pdhr_status', 'pending')->get(),
            'approved' => PurchaseOrder::where('pdhr_status', 'approved')->get(),
            'rejected' => PurchaseOrder::where('pdhr_status', 'rejected')->get(),
        ];

        $purchaseProcessingDocuments = [
            'pending' => PurchaseProcessingDocument::where('pd_hr_status', 'pending')->get(),
            'approved' => PurchaseProcessingDocument::where('pd_hr_status', 'approved')->get(),
            'rejected' => PurchaseProcessingDocument::where('pd_hr_status', 'rejected')->get(),
        ];

        return view('pdhrdashboard', compact('poCounts', 'ppdCounts', 'purchaseOrders', 'purchaseProcessingDocuments',));
    }

     public function filter($type)
    {
        $validTypes = ['pending', 'approved', 'rejected'];
        if (!in_array($type, $validTypes)) {
            abort(404);
        }

        $purchaseOrders = PurchaseOrder::where('pdhr_status', $type)->get();
        $purchaseProcessingDocuments = PurchaseProcessingDocument::where('pd_hr_status', $type)->get();

        return view('pdhrdashboard', compact('type', 'purchaseOrders', 'purchaseProcessingDocuments'));
    }
    public function purchaseOrders(Request $request)
{
    $query = PurchaseOrder::query();

    if ($request->filled('pdhr_status')) {
        $status = ucfirst(strtolower($request->pdhr_status));

        if ($status === 'Pending') {
            $query->whereNull('pdhr_status');
        } else {
            $query->where('pdhr_status', $status);
        }
    }

    $purchaseOrders = $query->get();

    return view('dashboards.pdhr_purchase_orders', compact('purchaseOrders'));
}
public function ppdDocuments(Request $request)
{
    $query = PurchaseProcessingDocument::query();

    if ($request->filled('pd_hr_status')) {
        $status = ucfirst(strtolower($request->pd_hr_status));

        if ($status === 'Pending') {
            $query->whereNull('pd_hr_status');
        } else {
            $query->where('pd_hr_status', $status);
        }
    }

    $ppdDocuments = $query->get();

    return view('dashboards.pdhr_ppd_documents', compact('ppdDocuments'));
}

}
