<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\AssetCode;
use App\Models\Vendor;
use App\Exports\AssetCodesExport;
use Maatwebsite\Excel\Facades\Excel;
use App\Imports\AssetCodesImport;

class AssetCodeController extends Controller
{   


    public function showImportForm()
{
    return view('asset_codes.import');
}

public function import(Request $request)
{
    $request->validate([
        'excel_file' => 'required|mimes:xlsx,xls'
    ]);

    Excel::import(new AssetCodesImport, $request->file('excel_file'));

    return redirect()->route('asset_codes.index')->with('success', 'Asset codes imported successfully!');
}

    public function download()
{
    return Excel::download(new AssetCodesExport, 'asset_codes.xlsx');
}

    public function update(Request $request, $id)
{
    $assetCode = AssetCode::findOrFail($id);
    $assetCode->update($request->all());

    return redirect()->route('asset_codes.index')->with('success', 'Asset updated successfully.');
}

    public function destroy($id)
    {
        AssetCode::findOrFail($id)->delete();
        return redirect()->route('asset_codes.index')->with('success', 'Asset code deleted successfully.');
    }
    public function edit($id)
    {
        $asset = AssetCode::findOrFail($id);
        $vendors = Vendor::all();
        return view('asset_codes.edit', compact('asset', 'vendors'));
    }
    public function create()
    {
        $vendors = Vendor::all(); // for vendor dropdown
        return view('asset_codes.create', compact('vendors'));
    }
    
    public function store(Request $request)
    {   
        $request->validate([
            'state' => 'required',
            'office_type' => 'required|in:fco,to,fpo,pmu,ho',
            'office_name' => 'required|string',

            'item_type' => 'required',
            'item_name' => 'required',
            'item_code' => 'required|unique:asset_codes',
            'project_id' => 'required',
            'qty' => 'required|integer',
            'unit_cost' => 'required|numeric',
            'g_total' => 'required|numeric',
            'vendor_id' => 'required|exists:vendors,id',
            'bill_no' => 'required',
            'date' => 'required|date',
        ]);

        AssetCode::create($request->all());

        return redirect()->route('asset_codes.create')->with('success', 'Asset code added successfully.');
    }

    public function index(Request $request)
{
     $query = AssetCode::query();
     if ($request->filled('state')) {
        $query->where('state', $request->state);
    }

    if ($request->filled('office_type')) {
        $query->where('office_type', $request->office_type);
    }

    if ($request->filled('office_name')) {
        $query->where('office_name', 'like', '%' . $request->office_name . '%');
    }

    if ($request->filled('item_type')) {
        $query->where('item_type', 'like', '%' . $request->item_type . '%');
    }

    if ($request->filled('item_name')) {
        $query->where('item_name', 'like', '%' . $request->item_name . '%');
    }

    if ($request->filled('item_code')) {
        $query->where('item_code', 'like', '%' . $request->item_code . '%');
    }

    if ($request->filled('project_id')) {
        $query->where('project_id', 'like', '%' . $request->project_id . '%');
    }

    if ($request->filled('qty')) {
        $query->where('qty', $request->qty);
    }

    if ($request->filled('g_total')) {
        $query->where('g_total', $request->g_total);
    }

    if ($request->filled('vendor_name')) {
        $query->whereHas('vendor', function ($q) use ($request) {
            $q->where('vendor_firm_name', 'like', '%' . $request->vendor_name . '%');
        });
    }

    if ($request->filled('bill_no')) {
        $query->where('bill_no', 'like', '%' . $request->bill_no . '%');
    }

    if ($request->filled('date')) {
        $query->whereDate('date', $request->date);
    }

    if ($request->filled('remark')) {
        $query->where('remark', 'like', '%' . $request->remark . '%');
    }

   $assets = $query->with('vendor')->paginate(10); // 10 items per page


    return view('asset_codes.index', compact('assets'));
}}