<?php
namespace App\Http\Controllers;

use App\Models\FixedAssetRegister;
use App\Models\Vendor;
use App\Models\AssetCode; // Your asset code list may be under project or a separate model
use Illuminate\Http\Request;
use App\Exports\FixedAssetRegisterExport;
use Maatwebsite\Excel\Facades\Excel;
use App\Imports\FixedAssetRegisterImport;

class FixedAssetRegisterController extends Controller

{  public function showImportForm()
{
    return view('fixed_asset_register.import');
}

    
    
    
    public function import(Request $request)
{
    $request->validate([
        'excel_file' => 'required|file|mimes:xls,xlsx'
    ]);

    Excel::import(new FixedAssetRegisterImport, $request->file('excel_file'));

    return redirect()->route('fixed_asset_register.index')->with('success', 'Data imported successfully.');
}

    public function download()
{
    return Excel::download(new FixedAssetRegisterExport, 'fixed_asset_register.xlsx');
}


    public function update(Request $request, $id)
{
    $request->validate([
        's_no' => 'required|integer',
        'opening_qty' => 'required|integer',
        'opening_amount' => 'required|numeric',
        'vendor_id' => 'required|exists:vendors,id',
        'project_id' => 'required|exists:asset_codes,id',
        'asset_code' => 'required|string',
        'invoice_no' => 'required|string',
        'location' => 'required|string',
        'purchase_qty' => 'nullable|integer',
        'purchase_amount' => 'nullable|numeric',
        'sale_qty' => 'nullable|integer',
        'sale_amount' => 'nullable|numeric',
        'depreciation' => 'nullable|numeric',
        'closing_qty' => 'nullable|integer',
        'closing_amount' => 'nullable|numeric',
    ]);
     $location = $request->input('location');

    $asset = FixedAssetRegister::findOrFail($id);
    $asset->update($request->all());

    return redirect()->route('fixed_asset_register.index')->with('success', 'Asset updated successfully.');
}

    public function edit($id)
{
        $asset = FixedAssetRegister::findOrFail($id);
        $vendors = Vendor::all();
        $projects = AssetCode::all();

       
        $locations = ['FCO-Mandla', 'FCO-Shahdol', 'FCO Kotma', 'FCO-Sidhi', 'Direct Reporting to PO', 'FCO Betul', 'FCO Kukshi','FCO-Jobat', 'FCO-Ranapur', 'FCO-Rajpur', 'FCO-Ratlam','TO-Podi','TO-Bichiya','TO-Mehedwani','TO-Shahpura','TO Raipura','TO-Sohagpur','TO-Jaisinghnagar','TO-Karkeli','TO-Nowrozabad', 'TO-Kotma','TO-Amadand','TO-Amdari 1 (Pushprajgarh)','TO-Jaithari','TO-Sidhi','TO-Papodh', 'TO-Atarikhejda (Gyaraspur)','TO-Nowgaon','TO-Bijawar','TO-Betul','TO- Shahpur','TO-Kukshi','TO-Dahi','TO-Nanpur','TO-Jobat','TO-Bhabhra','TO-Bori' ,'TO-Sondwa','TO-Pavi Jetpur','TO-Ranapur','TO-Pitol','TO-Rama (Para)','TO-Petlawad','TO-Rawti','TO-Kakanwani','TO-Rajpur','TO-Ojhar','TO-Sendhwa','TO-Pati','TO-Thikri (Baruafatak)','TO-Bajna','TO_Chintaman','TO-Khachrod',
    'PMU Indore','TO-Chalisgaon','TO-Shirur (Beed)','TO-Raimoha','Raver FPO Location',
'FCO-Bhawanipatna (Kalahandi)','TO-Narla','TO-Bhawanipatna','TO-Kesinga','TO-Lanjigarh','TO-Muniguda',
'Sambalpur FPO','PMU - Bhubaneshwar', 'Direct reporting to CISSPO at HO', 'TO-Naraini FPO Location','TO-Karera (FPO location)','TO-Joura (Morena)-FPO location',
        'Jagner FPO Location','Khairgarh FPO Location','Saiyan FPO Location','Fatepurseekri FPO Location','Banda (Jaspura)','Manikpur FPO Location',
        'FCO-Ambikapur',
        'TO-Batauli','TO-Sitapur','TO-Baikunthpur','TO-Bastar',
        'FCO-Jamtara','Direct reporting to HO','FCO-Pakur','FCO-Barhait',
        'TO-Jamtara','TO-Fatehpur','TO-Kundohit', 'TO-Ghaghra','TO-Ghaghra','TO-Pakur','TO-Hiranpur','TO-Littipada','TO-Chainpur (Shahpur)',
        'PMU Ranchi',
        'Sarhait FPO ','Jharmundi FPO Location','Gopikandar FPO Location','Sonua FPO Location','Tonto FPO Location','Jhinkpani FPO Location','Meral (Gorwa)FPO Location','Manjian FPO Location','Panki FPO Location','Ramgarh FPO Location','Pathna FPO Location',

        'Direct reporting to CISSPO unit- JH & BH',
        'TO- Chakai (HQ FPO Off.)','TO- Jhajha','TO- Samastipur (Kalyanpur FPO Location)',
        'Warsinagar FPO Location','Khanpur FPO Location','RoseraKalyanpur FPO Location','Maithani FPO Location','Mansurchak FPO Location','Bachwara FPO Location'
     ];
        return view('admin.fixed_asset_register.edit', compact('asset', 'vendors', 'projects', 'locations'));
    }
    public function destroy($id)
    {
        $asset = FixedAssetRegister::findOrFail($id);
        $asset->delete();
        return redirect()->route('fixed_asset_register.index')->with('success', 'Record deleted successfully!');
    }

public function index(Request $request)
{
    $query = \App\Models\FixedAssetRegister::query();

    // Apply filters
    if ($request->filled('s_no')) {
        $query->where('s_no', 'like', '%' . $request->s_no . '%');
    }

    if ($request->filled('opening_qty')) {
        $query->where('opening_qty', 'like', '%' . $request->opening_qty . '%');
    }

    if ($request->filled('opening_amount')) {
        $query->where('opening_amount', 'like', '%' . $request->opening_amount . '%');
    }

    if ($request->filled('vendor_name')) {
        $query->whereHas('vendor', function ($q) use ($request) {
            $q->where('vendor_firm_name', 'like', '%' . $request->vendor_name . '%');
        });
    }

    if ($request->filled('project')) {
        $query->where('project_id', 'like', '%' . $request->project . '%');
    }

    if ($request->filled('asset_code')) {
        $query->where('asset_code', 'like', '%' . $request->asset_code . '%');
    }

    if ($request->filled('invoice_no')) {
        $query->where('invoice_no', 'like', '%' . $request->invoice_no . '%');
    }

    if ($request->filled('location')) {
        $query->where('location', 'like', '%' . $request->location . '%');
    }

    if ($request->filled('purchase_qty')) {
        $query->where('purchase_qty', 'like', '%' . $request->purchase_qty . '%');
    }

    if ($request->filled('purchase_amount')) {
        $query->where('purchase_amount', 'like', '%' . $request->purchase_amount . '%');
    }

    if ($request->filled('sale_qty')) {
        $query->where('sale_qty', 'like', '%' . $request->sale_qty . '%');
    }

    if ($request->filled('sale_amount')) {
        $query->where('sale_amount', 'like', '%' . $request->sale_amount . '%');
    }

    if ($request->filled('depreciation')) {
        $query->where('depreciation', 'like', '%' . $request->depreciation . '%');
    }

    if ($request->filled('closing_amount')) {
        $query->where('closing_amount', 'like', '%' . $request->closing_amount . '%');
    }

    // Eager load relationships
    $assets = $query->with(['vendor', 'project'])->paginate(10); // 10 items per page

    return view('fixed_asset_register.index', compact('assets'));
}

    public function assetCode()
{
        return $this->belongsTo(AssetCode::class, 'project_id');
}
    public function create()
    {
        $vendors = Vendor::all();
        $projects = AssetCode::all();


        $locations = ['FCO-Mandla', 'FCO-Shahdol', 'FCO Kotma', 'FCO-Sidhi', 'Direct Reporting to PO', 'FCO Betul', 'FCO Kukshi','FCO-Jobat', 'FCO-Ranapur', 'FCO-Rajpur', 'FCO-Ratlam','TO-Podi','TO-Bichiya','TO-Mehedwani','TO-Shahpura','TO Raipura','TO-Sohagpur','TO-Jaisinghnagar','TO-Karkeli','TO-Nowrozabad', 'TO-Kotma','TO-Amadand','TO-Amdari 1 (Pushprajgarh)','TO-Jaithari','TO-Sidhi','TO-Papodh', 'TO-Atarikhejda (Gyaraspur)','TO-Nowgaon','TO-Bijawar','TO-Betul','TO- Shahpur','TO-Kukshi','TO-Dahi','TO-Nanpur','TO-Jobat','TO-Bhabhra','TO-Bori' ,'TO-Sondwa','TO-Pavi Jetpur','TO-Ranapur','TO-Pitol','TO-Rama (Para)','TO-Petlawad','TO-Rawti','TO-Kakanwani','TO-Rajpur','TO-Ojhar','TO-Sendhwa','TO-Pati','TO-Thikri (Baruafatak)','TO-Bajna','TO_Chintaman','TO-Khachrod',
    'PMU Indore','TO-Chalisgaon','TO-Shirur (Beed)','TO-Raimoha','Raver FPO Location',
'FCO-Bhawanipatna (Kalahandi)','TO-Narla','TO-Bhawanipatna','TO-Kesinga','TO-Lanjigarh','TO-Muniguda',
'Sambalpur FPO','PMU - Bhubaneshwar', 'Direct reporting to CISSPO at HO', 'TO-Naraini FPO Location','TO-Karera (FPO location)','TO-Joura (Morena)-FPO location',
        'Jagner FPO Location','Khairgarh FPO Location','Saiyan FPO Location','Fatepurseekri FPO Location','Banda (Jaspura)','Manikpur FPO Location',
        'FCO-Ambikapur',
        'TO-Batauli','TO-Sitapur','TO-Baikunthpur','TO-Bastar',
        'FCO-Jamtara','Direct reporting to HO','FCO-Pakur','FCO-Barhait',
        'TO-Jamtara','TO-Fatehpur','TO-Kundohit', 'TO-Ghaghra','TO-Ghaghra','TO-Pakur','TO-Hiranpur','TO-Littipada','TO-Chainpur (Shahpur)',
        'PMU Ranchi',
        'Sarhait FPO ','Jharmundi FPO Location','Gopikandar FPO Location','Sonua FPO Location','Tonto FPO Location','Jhinkpani FPO Location','Meral (Gorwa)FPO Location','Manjian FPO Location','Panki FPO Location','Ramgarh FPO Location','Pathna FPO Location',

        'Direct reporting to CISSPO unit- JH & BH',
        'TO- Chakai (HQ FPO Off.)','TO- Jhajha','TO- Samastipur (Kalyanpur FPO Location)',
        'Warsinagar FPO Location','Khanpur FPO Location','RoseraKalyanpur FPO Location','Maithani FPO Location','Mansurchak FPO Location','Bachwara FPO Location'
     ]; // Or fetch from DB if you have locations table
        
        return view('admin.fixed_asset_register.create', compact('vendors', 'projects', 'locations'));
    }

    public function store(Request $request)
    {
        $request->validate([
            's_no' => 'required|integer',
            'opening_qty' => 'required|integer',
            'opening_amount' => 'required|numeric',
            'vendor_id' => 'required|exists:vendors,id',
            'project_id' => 'required|exists:asset_codes,id',
            'asset_code' => 'required|string',
            'invoice_no' => 'required|string',
            'location' => 'required|string',
            'purchase_qty' => 'nullable|integer',
            'purchase_amount' => 'nullable|numeric',
            'sale_qty' => 'nullable|integer',
            'sale_amount' => 'nullable|numeric',
            'depreciation' => 'nullable|numeric',
            'closing_qty' => 'nullable|integer',
            'closing_amount' => 'nullable|numeric',
        ]);

        FixedAssetRegister::create($request->all());

        return redirect()->route('fixed_asset_register.create')->with('success', 'Asset registered successfully.');
    }
}
