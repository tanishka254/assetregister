<?php

namespace App\Http\Controllers;

use App\Models\PurchaseProcessingDocument;

class DashboardController extends Controller
{
    public function cooDashboard()
    {
        $pendingCount = PurchaseProcessingDocument::where('coo_status', 'Pending')->count();
        $approvedCount = PurchaseProcessingDocument::where('coo_status', 'Approved')->count();
        $rejectedCount = PurchaseProcessingDocument::where('coo_status', 'Rejected')->count();

        return view('dashboards.coo_dashboard', compact('pendingCount', 'approvedCount', 'rejectedCount'));
    }
}

