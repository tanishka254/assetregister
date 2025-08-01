<?php

namespace App\Http\Controllers;

use App\Models\Vendor;
use App\Models\PurchaseOrder;
use App\Models\PurchaseProcessingDocument;
use App\Models\FixedAssetRegister;

class AdminController extends Controller
{
    public function index()
    {
        $vendorCount = Vendor::count();
        $purchaseOrderCount = PurchaseOrder::count();
        $purchaseProcessingCount = PurchaseProcessingDocument::count();
        $fixedAssetCount = FixedAssetRegister::count();

        // PD HR
    $pdhrApproved = PurchaseProcessingDocument::where('pd_hr_status', 'Approved')->count();
    $pdhrPending = PurchaseProcessingDocument::where('pd_hr_status', 'Pending')->count();
    $pdhrRejected = PurchaseProcessingDocument::where('pd_hr_status', 'rejected')->count();

    // Manager Finance
    $managerApproved = PurchaseProcessingDocument::where('manager_finance_status', 'Approved')->count();
    $managerPending = PurchaseProcessingDocument::where('manager_finance_status', 'Pending')->count();
    $managerRejected = PurchaseProcessingDocument::where('manager_finance_status', 'Rejected')->count();

    // COO
    $cooApproved = PurchaseProcessingDocument::where('coo_status', 'Approved')->count();
    $cooPending = PurchaseProcessingDocument::where('coo_status', 'Pending')->count();
    $cooRejected = PurchaseProcessingDocument::where('coo_status', 'Rejected')->count();
    
        // Purchase Order statuses (new, using pdhr_status only)
        $pdhrApprovedPO = PurchaseOrder::where('pdhr_status', 'Approved')->count();
        $pdhrPendingPO = PurchaseOrder::where('pdhr_status', 'Pending')->count();
        $pdhrRejectedPO = PurchaseOrder::where('pdhr_status', 'rejected')->count();

    
        return view('admin.dashboard', compact(
            'vendorCount',
            'purchaseOrderCount',
            'purchaseProcessingCount',
            'fixedAssetCount','pdhrApproved', 'pdhrPending', 'pdhrRejected',
        'managerApproved', 'managerPending', 'managerRejected',
        'cooApproved', 'cooPending', 'cooRejected', 'pdhrApprovedPO',
            'pdhrPendingPO',
            'pdhrRejectedPO'
        ));
    }
}