<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\PurchaseProcessingDocument;
use Illuminate\Support\Facades\Auth;



class ApprovalController extends Controller
{
    public function approve($id)
    {
        $doc = PurchaseProcessingDocument::findOrFail($id);
        $user = Auth::user();

        if ($user->role == 'PD_HR') {
            $doc->pd_hr_status = 'Approved';
        } elseif ($user->role == 'Manager_Finance') {
            $doc->manager_finance_status = 'Approved';
        } elseif ($user->role == 'COO') {
            $doc->coo_status = 'Approved';
        }

        $doc->save();
        return back()->with('success', 'Document Approved');
    }

    public function reject($id)
    {
        $doc = PurchaseProcessingDocument::findOrFail($id);
        $user = Auth::user();

        if ($user->role == 'PD_HR') {
            $doc->pd_hr_status = 'Rejected';
        } elseif ($user->role == 'Manager_Finance') {
            $doc->manager_finance_status = 'Rejected';
        } elseif ($user->role == 'COO') {
            $doc->coo_status = 'Rejected';
        }

        $doc->save();
        return back()->with('error', 'Document Rejected');
    }
    
}
