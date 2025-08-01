<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Vendor;
use App\Models\PurchaseProcessingDocument;
use App\Models\PurchaseVendor;
use App\Models\PurchaseItem;
use Illuminate\Support\Facades\Auth;
use PDF;
class PurchaseProcessingController extends Controller

{   // Manager Finance Dashboard


public function pdhrView(Request $request)
{
    $query = PurchaseProcessingDocument::query();

    if ($request->filled('description')) {
        $query->where('description', 'like', '%' . $request->description . '%');
    }

    if ($request->filled('name_of_work')) {
        $query->where('name_of_work', 'like', '%' . $request->name_of_work . '%');
    }

    if ($request->filled('date')) {
        $query->whereDate('date', $request->date);
    }

    if ($request->filled('pd_hr_status')) {
        $query->where('pd_hr_status', $request->pd_hr_status);
    }

    $documents = $query->latest()->paginate(10);

    return view('dashboards.pdhr', compact('documents'));
}
public function managerIndex(Request $request)
{
    $query = PurchaseProcessingDocument::query();

    if ($request->filled('description')) {
        $query->where('description', 'like', '%' . $request->description . '%');
    }

    if ($request->filled('name_of_work')) {
        $query->where('name_of_work', 'like', '%' . $request->name_of_work . '%');
    }

    if ($request->filled('date')) {
        $query->whereDate('date', $request->date);
    }

    if ($request->filled('manager_finance_status')) {
        $query->where('manager_finance_status', $request->manager_finance_status);
    }

     $documents = $query->orderBy('created_at', 'desc')->paginate(10); // 10 per page

    return view('dashboards.manager', compact('documents'));
}

// COO Dashboard
// public function cooIndex(Request $request)
// {
//     $query = PurchaseProcessingDocument::query();

//     if ($request->filled('description')) {
//         $query->where('description', 'like', '%' . $request->description . '%');
//     }

//     if ($request->filled('name_of_work')) {
//         $query->where('name_of_work', 'like', '%' . $request->name_of_work . '%');
//     }

//     if ($request->filled('date')) {
//         $query->whereDate('date', $request->date);
//     }

//     if ($request->filled('coo_status')) {
//         $query->where('coo_status', $request->coo_status);
//     }

//      $documents = $query->orderBy('created_at', 'desc')->paginate(10); // 10 per page

//     return view('dashboards.coo_documents', compact('documents'));
// }
// Approve / Reject Manager Finance
public function approveByManagerFinance($id)
{
    $doc = PurchaseProcessingDocument::findOrFail($id);
    $doc->manager_finance_status = 'Approved';
    $doc->save();
    return redirect()->back()->with('success', 'Approved by Manager Finance');
}

public function rejectByManagerFinance($id)
{
    $doc = PurchaseProcessingDocument::findOrFail($id);
    $doc->manager_finance_status = 'Rejected';
    $doc->save();
    return redirect()->back()->with('error', 'Rejected by Manager Finance');
}

// Approve / Reject COO
public function approveByCOO($id)
{
    $doc = PurchaseProcessingDocument::findOrFail($id);
    $doc->coo_status = 'Approved';
    $doc->save();
    return redirect()->back()->with('success', 'Approved by COO');
}

public function rejectByCOO($id)
{
    $doc = PurchaseProcessingDocument::findOrFail($id);
    $doc->coo_status = 'Rejected';
    $doc->save();
    return redirect()->back()->with('error', 'Rejected by COO');
}

  public function cooDashboard(Request $request)
{
    $pendingCount = \App\Models\PurchaseProcessingDocument::where('coo_status', 'Pending')->count();
    $approvedCount = \App\Models\PurchaseProcessingDocument::where('coo_status', 'Approved')->count();
    $rejectedCount = \App\Models\PurchaseProcessingDocument::where('coo_status', 'Rejected')->count();

    return view('dashboards.coo_dashboard', compact('pendingCount', 'approvedCount', 'rejectedCount'));
}

public function cooDocuments()
{
    $documents = \App\Models\PurchaseProcessingDocument::latest()->paginate(10);
    return view('dashboards.coo_documents', compact('documents'));
}
public function cooDocumentsByStatus($status)
{
    $validStatuses = ['Pending', 'Approved', 'Rejected'];
    if (!in_array($status, $validStatuses)) {
        abort(404);
    }

    $documents = \App\Models\PurchaseProcessingDocument::where('coo_status', $status)->orderBy('created_at', 'desc')->paginate(10);

    return view('dashboards.coo_documents', compact('documents', 'status'));
}

    
    

  public function pdhrIndex(Request $request)
{
    $query = PurchaseProcessingDocument::query();

    // Apply filters if present
    if ($request->filled('description')) {
        $query->where('description', 'like', '%' . $request->description . '%');
    }

    if ($request->filled('name_of_work')) {
        $query->where('name_of_work', 'like', '%' . $request->name_of_work . '%');
    }

    if ($request->filled('date')) {
        $query->whereDate('date', $request->date);
    }

    if ($request->filled('pd_hr_status')) {
        $query->where('pd_hr_status', $request->pd_hr_status);
    }

    // Fetch filtered documents
    $documents = $query->orderBy('created_at', 'desc')->paginate(10); // 10 per page


    return view('dashboards.pdhr', compact('documents'));
}

public function pdhrApprove($id)
{
    $document = PurchaseProcessingDocument::findOrFail($id);
    $document->pd_hr_status = 'Approved';
    $document->save();

    return back()->with('success', 'Document approved.');
}

public function pdhrReject($id)
{
    $document = PurchaseProcessingDocument::findOrFail($id);
    $document->pd_hr_status = 'rejected';
    $document->save();

    return back()->with('error', 'Document rejected.');}
    
    public function downloadPDF($id)
{
    $purchase = PurchaseProcessingDocument::with(['vendors', 'items'])->findOrFail($id);

    $pdf = PDF::loadView('purchase-processing.pdf', compact('purchase'));

    return $pdf->download('purchase_document_' . $id . '.pdf');
}
    
    public function edit($id)
{
    $document = PurchaseProcessingDocument::with(['vendors', 'items'])->findOrFail($id);
    $vendors = Vendor::all();
    return view('purchase-processing.edit', compact('document', 'vendors'));
}





public function userCreate()
{
    $vendors = Vendor::all();
    return view('user.purchase_processing_create', compact('vendors'));
}

public function userStore(Request $request)
{
    
     $request->validate([
            'description' => 'required|string',
            'name_of_work' => 'required|string',
            'date' => 'required|date',
            'vendors' => 'required|array|min:1',
            'items' => 'required|array|min:1',
        ]);

        // Save base document
        $document = PurchaseProcessingDocument::create([
            'description' => $request->description,
            'name_of_work' => $request->name_of_work,
            'date' => $request->date,
            'comment' => $request->comment,
            'user_id' => auth()->id(),
            
        ]);

        // Save all vendors
        foreach ($request->vendors as $vendor) {
            PurchaseVendor::create([
                'purchase_processing_document_id' => $document->id,
                'vendor_id' => $vendor['id'],
                'number' => $vendor['number'],
                'address' => $vendor['address'],
                'payment_terms' => $vendor['payment_terms'] ?? null,
                'status' => $vendor['status'] ?? null,
                'comment' => $vendor['comment'] ?? null,
                
        
            ]);
        }

        // Save all items
        foreach ($request->items as $item) {
            $vendorData = [];

            foreach ($request->vendors as $vendorIndex => $vendor) {
                $vendorData[$vendorIndex] = [
                    'unit_rate' => $item["vendor_{$vendorIndex}_unit_rate"] ?? null,
                    'value' => $item["vendor_{$vendorIndex}_value"] ?? null,
                ];
            }

            PurchaseItem::create([
                'purchase_processing_document_id' => $document->id,
                'item' => $item['item'],
                'specification' => $item['specification'],
                'quantity' => $item['quantity'],
                'unit' => $item['unit'],
                'vendor_data' => json_encode($vendorData),
                'payment_terms' => $item['payment_terms'] ?? null,
                'status' => $item['status'] ?? null,
                'comment' => $item['comment'] ?? null,
                
            ]);
        }

    return redirect()->route('user.dashboard')->with('success', 'Purchase Processing Document submitted successfully!');
}

public function update(Request $request, $id)
{
    $document = PurchaseProcessingDocument::findOrFail($id);

    $document->update([
        'description' => $request->description,
        'name_of_work' => $request->name_of_work,
        'date' => $request->date,
        'comment' => $request->comment,
    ]);

    // Delete old vendors/items
    $document->vendors()->delete();
    $document->items()->delete();

    foreach ($request->vendors as $vendor) {
        PurchaseVendor::create([
            'purchase_processing_document_id' => $document->id,
            'vendor_id' => $vendor['id'],
            'number' => $vendor['number'],
            'address' => $vendor['address'],
            'comment' => $vendor['comment'] ?? null,
            
        ]);
    }

    foreach ($request->items as $item) {
        $vendorData = [];
        foreach ($request->vendors as $vendorIndex => $vendor) {
            $vendorData[$vendorIndex] = [
                'unit_rate' => $item["vendor_{$vendorIndex}_unit_rate"] ?? null,
                'value' => $item["vendor_{$vendorIndex}_value"] ?? null,
            ];
        }

        PurchaseItem::create([
            'purchase_processing_document_id' => $document->id,
            'item' => $item['item'],
            'specification' => $item['specification'],
            'quantity' => $item['quantity'],
            'unit' => $item['unit'],
            'vendor_data' => json_encode($vendorData),
            'comment' => $item['comment'] ?? null,
        ]);   
    }

    return redirect()->route('purchase-processing.index')->with('success', 'Document updated successfully');
}

    public function destroy($id)
{
    $document = PurchaseProcessingDocument::findOrFail($id);

    // Delete related items and vendors
    $document->items()->delete();
    $document->vendors()->delete();

    // Delete the document itself
    $document->delete();

    return redirect()->route('purchase-processing.index')->with('success', 'Document deleted successfully.');
}
// Show form to create a new document
    public function create()
    {
        $vendors = Vendor::all();
        return view('purchase-processing.create', compact('vendors'));
    }

    // Store new document with vendors and items
    public function store(Request $request)
    {
        // Validate required fields
        
        $request->validate([
            'description' => 'required|string',
            'name_of_work' => 'required|string',
            'date' => 'required|date',
            'vendors' => 'required|array|min:1',
            'items' => 'required|array|min:1',
        ]);

        // Save base document
        $document = PurchaseProcessingDocument::create([
            'description' => $request->description,
            'name_of_work' => $request->name_of_work,
            'date' => $request->date,
            'comment' => $request->comment,
            'user_id' => auth()->id(),
            
        ]);

        // Save all vendors
        foreach ($request->vendors as $vendor) {
            PurchaseVendor::create([
                'purchase_processing_document_id' => $document->id,
                'vendor_id' => $vendor['id'],
                'number' => $vendor['number'],
                'address' => $vendor['address'],
                'payment_terms' => $vendor['payment_terms'] ?? null,
                'status' => $vendor['status'] ?? null,
                'comment' => $vendor['comment'] ?? null,
                
            ]);
        }

        // Save all items
        foreach ($request->items as $item) {
            $vendorData = [];

            foreach ($request->vendors as $vendorIndex => $vendor) {
                $vendorData[$vendorIndex] = [
                    'unit_rate' => $item["vendor_{$vendorIndex}_unit_rate"] ?? null,
                    'value' => $item["vendor_{$vendorIndex}_value"] ?? null,
                ];
            }

            PurchaseItem::create([
                'purchase_processing_document_id' => $document->id,
                'item' => $item['item'],
                'specification' => $item['specification'],
                'quantity' => $item['quantity'],
                'unit' => $item['unit'],
                'vendor_data' => json_encode($vendorData),
                'payment_terms' => $item['payment_terms'] ?? null,
                'status' => $item['status'] ?? null,
                'comment' => $item['comment'] ?? null,
                
            ]);
        }

        // Redirect to the detail page
        return redirect()->route('purchase-processing.show', $document->id)
                         ->with('success', 'Purchase Processing Document saved successfully!');
    }

    // Show all saved documents (index page)
   


    
public function myDocuments(Request $request)
{
    $user = Auth::user();

    $query = PurchaseProcessingDocument::with('user')->where('user_id', $user->id);

    // Apply search filters
    if ($request->filled('description')) {
        $query->where('description', 'like', '%' . $request->description . '%');
    }
    if ($request->filled('name_of_work')) {
        $query->where('name_of_work', 'like', '%' . $request->name_of_work . '%');
    }
    if ($request->filled('date')) {
        $query->whereDate('date', $request->date);
    }
    if ($request->filled('pd_hr_status')) {
        $query->where('pd_hr_status', $request->pd_hr_status);
    }
    if ($request->filled('manager_finance_status')) {
        $query->where('manager_finance_status', $request->manager_finance_status);
    }
    if ($request->filled('coo_status')) {
        $query->where('coo_status', $request->coo_status);
    }

    $documents = $query->orderBy('id', 'desc')->paginate(10);

    return view('purchase-processing.my-documents', compact('documents'));
}
public function index(Request $request)
{
    $user = Auth::user();

    $query = PurchaseProcessingDocument::with('user');

    // Role-based filtering
    if ($user->role === 'User') {
        // Always restrict to current user's documents
        $query->where('user_id', $user->id);
    } elseif ($user->role === 'PD_HR') {
        $query->where('pd_hr_status', 'Pending');
    } elseif ($user->role === 'Manager_Finance') {
        $query->where('manager_finance_status', 'Pending');
    } elseif ($user->role === 'COO') {
        $query->where('coo_status', 'Pending');
    }
    // Admin: no restriction

    // Search filters (apply to all roles)
    if ($request->filled('description')) {
        $query->where('description', 'like', '%' . $request->description . '%');
    }
    if ($request->filled('name_of_work')) {
        $query->where('name_of_work', 'like', '%' . $request->name_of_work . '%');
    }
    if ($request->filled('date')) {
        $query->whereDate('date', $request->date);
    }
    if ($request->filled('user_id')) {
        $query->whereHas('user', function($q) use ($request) {
            $q->where('name', 'like', '%' . $request->user_id . '%');
        });
    }
    if ($request->filled('pd_hr_status')) {
        $query->where('pd_hr_status', $request->pd_hr_status);
    }
    if ($request->filled('manager_finance_status')) {
        $query->where('manager_finance_status', $request->manager_finance_status);
    }
    if ($request->filled('coo_status')) {
        $query->where('coo_status', $request->coo_status);
    }

    $documents = $query->orderBy('id', 'desc')->paginate(10);

    return view('purchase-processing.index', compact('documents'));
}
    // Show one saved document with vendors/items
    public function show($id)
    {
        $purchase = PurchaseProcessingDocument::with(['vendors', 'items','user'])->findOrFail($id);
        return view('purchase-processing.show', compact('purchase'));
    }

//     public function myDocuments()
// {
//     $user = auth()->user();
//     $documents = PurchaseProcessingDocument::where('user_id', $user->id)->orderBy('id', 'desc')->paginate(10);

//     return view('purchase-processing.my-documents', compact('documents'));
// }

}
