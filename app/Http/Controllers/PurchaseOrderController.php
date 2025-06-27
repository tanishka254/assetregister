<?php


namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Vendor;
use App\Models\PurchaseOrder;
use App\Models\PurchaseOrderItem;
use Barryvdh\DomPDF\Facade\Pdf;

class PurchaseOrderController extends Controller
{   public function show($id)
{
    $order = PurchaseOrder::with(['vendor', 'items'])->findOrFail($id);
    return view('purchase-order.show', compact('order'));
}
    public function download($id)
{
    $order = PurchaseOrder::with('vendor', 'items')->findOrFail($id);
    $pdf = Pdf::loadView('purchase-order.pdf', compact('order'));
    return $pdf->download('purchase_order_'.$order->id.'.pdf');
}
    // Show the edit form
public function edit($id)
{
    $order = PurchaseOrder::with('items')->findOrFail($id);
    $vendors = Vendor::all();
    return view('purchase-order.edit', compact('order', 'vendors'));
}

// Handle update request
public function update(Request $request, $id)
{
    $order = PurchaseOrder::findOrFail($id);

    // Update main order
    $order->update([
        'vendor_id' => $request->vendor_id,
        'date' => $request->date,
        'reference' => $request->reference,
        'description' => $request->description,
        'terms' => $request->terms,
        'authorized_by' => $request->authorized_by,
    ]);

    // Delete old items
    

    // Re-insert updated items
    foreach ($request->items as $item) {
        PurchaseOrderItem::create([
            'purchase_order_id' => $order->id,
            'qty' => $item['qty'],
            'item' => $item['item'],
            'description' => $item['description'],
            'price' => $item['price'],
            'gst' => $item['gst'],
            'line_total' => $item['line_total'],
        ]);
    }

    return redirect()->route('purchase-order.index')->with('success', 'Purchase Order updated.');
}

// Delete purchase order
public function destroy($id)
{
    $order = PurchaseOrder::findOrFail($id);
    $order->delete();

    return redirect()->route('purchase-order.index')->with('success', 'Purchase Order deleted.');
}

         public function index()
 {
     $orders = PurchaseOrder::with('vendor')->latest()->paginate(10); // 10 items per page
     return view('purchase-order.index', compact('orders'));
 }
// Display a list of purchase orders
//    public function pdhrIndex(Request $request)
// {
//     $query = PurchaseOrder::query();

//     if ($request->filled('description')) {
//         $query->where('description', 'like', '%' . $request->description . '%');
//     }

//     if ($request->filled('pdhr_status')) {
//         $query->where('pdhr_status', $request->pdhr_status);
//     }

//     $orders = $query->get();

//     return view('dashboards.pdhr_purchase_orders', compact('orders'));
// }

// public function pdhrApprove($id)
// {
//     $order = PurchaseOrder::findOrFail($id);
//     $order->pdhr_status = 'Approved';
//     $order->save();

//     return back()->with('success', 'Purchase Order Approved');
// }

// public function pdhrReject($id)
// {
//     $order = PurchaseOrder::findOrFail($id);
//     $order->pdhr_status = 'Rejected';
//     $order->save();

//     return back()->with('error', 'Purchase Order Rejected');
// }


    // Show the form
    public function create()
    {
        $vendors = Vendor::all();
        return view('purchase-order.create', compact('vendors'));
    }

    // Store form data
    public function store(Request $request)
    {
        $request->validate([
            'vendor_id' => 'required|exists:vendors,id',
            'date' => 'required|date',
            'reference' => 'required|string',
            'terms' => 'required|string',
        ]);

        $order = PurchaseOrder::create([
            'vendor_id' => $request->vendor_id,
            'date' => $request->date,
            'reference' => $request->reference,
            'terms' => $request->terms,
            'authorized_by' => $request->authorized_by,
        ]);

        foreach ($request->items as $item) {
            PurchaseOrderItem::create([
                'purchase_order_id' => $order->id,
                'qty' => $item['qty'],
                'item' => $item['item'],
                'description' => $item['description'],
                'price' => $item['price'],
                'gst' => $item['gst'],
                'line_total' => $item['line_total'],
            ]);
        }

        return redirect()->route('purchase-order.show', $order->id)->with('success', 'Purchase Order saved.');
    }
}

