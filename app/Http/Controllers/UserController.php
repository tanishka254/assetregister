<?php

namespace App\Http\Controllers;

use App\Models\PurchaseOrder;
use App\Models\PurchaseProcessingDocument;

class UserController extends Controller
{
    public function dashboard()
    {
        $userId = auth()->id(); // Get logged in user's id

        // Count purchase orders for this user
        $purchaseOrderCount = PurchaseOrder::where('user_id', $userId)->count();

        // Count purchase processing documents for this user
        $purchaseProcessingCount = PurchaseProcessingDocument::where('user_id', $userId)->count();

        // PD HR approvals for this user's docs
        $pdhrApproved = PurchaseProcessingDocument::where('user_id', $userId)->where('pd_hr_status', 'Approved')->count();
        $pdhrPending = PurchaseProcessingDocument::where('user_id', $userId)->where('pd_hr_status', 'Pending')->count();
        $pdhrRejected = PurchaseProcessingDocument::where('user_id', $userId)->where('pd_hr_status', 'Rejected')->count();

        // Manager Finance
        $managerApproved = PurchaseProcessingDocument::where('user_id', $userId)->where('manager_finance_status', 'Approved')->count();
        $managerPending = PurchaseProcessingDocument::where('user_id', $userId)->where('manager_finance_status', 'Pending')->count();
        $managerRejected = PurchaseProcessingDocument::where('user_id', $userId)->where('manager_finance_status', 'Rejected')->count();

        // COO
        $cooApproved = PurchaseProcessingDocument::where('user_id', $userId)->where('coo_status', 'Approved')->count();
        $cooPending = PurchaseProcessingDocument::where('user_id', $userId)->where('coo_status', 'Pending')->count();
        $cooRejected = PurchaseProcessingDocument::where('user_id', $userId)->where('coo_status', 'Rejected')->count();



         $poTotalCount = PurchaseOrder::count();

    // PD HR
    $poPDHRApprovedCount = PurchaseOrder::where('pdhr_status', 'approved')->count();
    $poPDHRPendingCount = PurchaseOrder::where('pdhr_status', 'pending')->count();
    $poPDHRRejectedCount = PurchaseOrder::where('pdhr_status', 'rejected')->count();

   
        return view('user.dashboard', compact(
            'purchaseOrderCount',
            'purchaseProcessingCount',
            'pdhrApproved', 'pdhrPending', 'pdhrRejected',
            'managerApproved', 'managerPending', 'managerRejected',
            'cooApproved', 'cooPending', 'cooRejected','poTotalCount',
        'poPDHRApprovedCount', 'poPDHRPendingCount', 'poPDHRRejectedCount',
        
        ));
    }
}
