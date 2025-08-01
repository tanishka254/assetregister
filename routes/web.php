<?php

use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;

use Illuminate\Support\Facades\Auth;
use App\Http\Controllers\VendorController;
use App\Http\Controllers\AssetCodeController;
use App\Exports\VendorsExport;
use App\Exports\AssetCodesExport;
use App\Exports\FixedAssetRegisterExport;
use Maatwebsite\Excel\Facades\Excel;
use App\Http\Controllers\AssetCodesImport;
use App\Http\Controllers\VendorImport;
use App\Http\Controllers\FixedAssetRegisterImport;

use App\Http\Controllers\FixedAssetRegisterController;

use App\Http\Controllers\PurchaseProcessingController;
use App\Models\Vendor;

use App\Http\Controllers\PurchaseOrderController;
use App\Models\PurchaseOrder;
use App\Http\Middleware\RoleMiddleware;
use App\Http\Controllers\ApprovalController;
use App\Http\Controllers\PDHRController;
use App\Http\Controllers\AdminController;
use App\Http\Controllers\UserController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\PdhrDashboardController;
Route::get('/pdhr/purchase-orders', [PDHRController::class, 'purchaseOrders'])->name('pdhr.purchase_orders');
Route::get('/pdhr/ppd-documents', [PDHRController::class, 'ppdDocuments'])->name('pdhr.purchase_processing');

Route::post('/pdhr/po-approve/{id}', [PDHRController::class, 'pdhrApprove'])->name('pdhr.po.approve');
Route::post('/pdhr/po-reject/{id}', [PDHRController::class, 'pdhrReject'])->name('pdhr.po.reject');
Route::get('/pdhr-view', [PurchaseProcessingController::class, 'showFilteredDocuments'])->name('pdhr.view');
Route::post('/pdhr/ppd-approve/{id}', [PDHRController::class, 'ppdApprove'])->name('pdhr.ppd.approve');
Route::post('/pdhr/ppd-reject/{id}', [PDHRController::class, 'ppdReject'])->name('pdhr.ppd.reject');
// PD HR Full View (detailed list with filters)
// In web.php, make sure both routes point to the same controller method:
Route::get('/dashboard/pdhr', [PurchaseProcessingController::class, 'pdhrIndex'])->name('pdhr.dashboard');
Route::get('/pdhr-view', [PurchaseProcessingController::class, 'pdhrView'])->name('pdhr.view');

Route::resource('purchase_orders', PurchaseOrderController::class);
Route::resource('purchase_processing', PurchaseProcessingController::class);
Route::get('/pdhr-view', function () {
    return view('dashboards.pdhr');
})->name('pdhr.view');
Route::get('/dashboard/pdhr', [PdhrDashboardController::class, 'index'])->name('dashboard.pdhr');
Route::get('/dashboard/pdhr/{type}', [PdhrDashboardController::class, 'filter'])->name('dashboard.pdhr.filter');

Route::get('/dashboard/pdhr', [PdhrDashboardController::class, 'index'])
    ->name('dashboard.pdhr')
    ->middleware(['auth']);

Route::get('/pdhr/dashboard', [App\Http\Controllers\PdhrdashboardController::class, 'index'])->name('pdhr.dashboard');

Route::get('/coo/documents/{status}', [PurchaseProcessingController::class, 'cooDocumentsByStatus'])->name('coo.documents.status');

Route::get('/coo/dashboard', [PurchaseProcessingController::class, 'cooDashboard'])->name('coo.dashboard');
Route::get('/coo/documents', [PurchaseProcessingController::class, 'cooDocuments'])->name('coo.documents');


// Route::get('/coo/dashboard', [App\Http\Controllers\PurchaseProcessingController::class, 'cooDashboard'])->name('coo.dashboard');


// For creating a purchase order (user)
Route::get('/purchase-order/create', [PurchaseOrderController::class, 'create'])->name('purchase-order.create');
// For viewing purchase orders (user)
Route::get('/purchase-orders/my', [PurchaseOrderController::class, 'myOrders'])->name('purchase-order.my');

// For creating a purchase processing document (user)
Route::get('/purchase-processing/create', [PurchaseProcessingController::class, 'create'])->name('purchase-processing.create');
// For viewing purchase processing documents (user)
Route::get('/purchase-processing', [PurchaseProcessingController::class, 'my'])->name('purchase-processing.my');

Route::get('/user/dashboard', [UserController::class, 'dashboard'])->name('user.dashboard');

Route::get('/admin/vendor-registration', [VendorController::class, 'index'])->name('vendor.index');
Route::get('/purchase-order/create', [PurchaseOrderController::class, 'create'])->name('purchase-order.create');
Route::get('/admin/vendor-registration', [VendorController::class, 'create'])->name('vendor.create');
Route::get('/admin/purchase-order', [PurchaseOrderController::class, 'create'])->name('purchase-order.create');
Route::get('/admin/purchase-processing', [PurchaseProcessingController::class, 'index'])->name('purchase-processing.index');
Route::get('/admin/fixed-asset', [FixedAssetController::class, 'index'])->name('fixed-asset.index');

Route::get('/admin/dashboard', [AdminController::class, 'index'])
    ->middleware(['auth'])
    ->name('admin.dashboard');

// Route::get('/admin/dashboard', [AdminController::class, 'index'])->name('admin.dashboard');

Route::get('/purchase-processing/create', [PurchaseProcessingDocumentController::class, 'create'])->name('purchase-processing.create');

Route::get('/purchase-processing/my', [PurchaseProcessingController::class, 'myDocuments'])->name('purchase-processing.my');
// Show only the logged-in user's documents
Route::get('/purchase-processing/my', [PurchaseProcessingController::class, 'myDocuments'])->name('purchase-processing.my');
Route::middleware(['auth'])->prefix('user')->group(function () {
    Route::get('/my-purchase-orders', [PurchaseOrderController::class, 'myOrders'])->name('purchase-orders.my');
    Route::get('/my-purchase-documents', [PurchaseProcessingController::class, 'myDocuments'])->name('purchase-documents.my');


// Route::middleware(['auth'])->prefix('user')->group(function () {
//     Route::get('/dashboard', function () {
//         return view('user.dashboard');
//     })->name('user.dashboard');

    // Purchase Order routes for user
    Route::get('/purchase-order/create', [PurchaseOrderController::class, 'userCreate'])->name('user.purchase-order.create');
    Route::post('/purchase-order/store', [PurchaseOrderController::class, 'userStore'])->name('user.purchase-order.store');

    // Purchase Processing routes for user
    Route::get('/purchase-processing/create', [PurchaseProcessingController::class, 'userCreate'])->name('user.purchase-processing.create');
    Route::post('/purchase-processing/store', [PurchaseProcessingController::class, 'userStore'])->name('user.purchase-processing.store');
});

Route::get('/fixed_asset_register/import', [FixedAssetRegisterController::class, 'showImportForm'])->name('fixed_asset_register.showimport');
Route::post('/fixed-asset-register/import', [FixedAssetRegisterController::class, 'import'])->name('fixed_asset_register.import');

Route::get('/vendors/import', [VendorController::class, 'showImportForm'])->name('vendors.import.form');
Route::post('/vendors/import', [VendorController::class, 'import'])->name('vendors.import');
Route::get('/asset-codes/import', [AssetCodeController::class, 'showImportForm'])->name('asset_codes.import.form');
Route::post('/asset-codes/import', [AssetCodeController::class, 'import'])->name('asset_codes.import');
// Route::get('/purchase-orders/{id}', [PurchaseOrderController::class, 'show'])->name('purchase-orders.show');
// Route::get('/purchase-orders/{id}/edit', [PurchaseOrderController::class, 'edit'])->name('purchase-orders.edit');
Route::get('/get-office-types/{state}', [LocationController::class, 'getOfficeTypes']);
Route::get('/get-office-names/{state}/{type}', [LocationController::class, 'getOfficeNames']);
Route::resource('asset_codes', AssetCodeController::class);

Route::resource('purchase-orders', PurchaseOrderController::class);
Route::middleware(['auth', RoleMiddleware::class . ':PD_HR'])->group(function () {
    Route::get('/pdhr/purchase-documents', [PDHRController::class, 'ppdDocuments'])->name('pdhr.ppd_documents');
    Route::post('/documents/{id}/pdhr-approve', [ApprovalController::class, 'pdhrApprove'])->name('pdhr.approve');
    Route::post('/documents/{id}/pdhr-reject', [ApprovalController::class, 'pdhrReject'])->name('pdhr.reject');
});



Route::middleware(['auth',  RoleMiddleware::class.':PD_HR'])->group(function () {
    Route::get('/pdhr/purchase-orders', [PDHRController::class, 'purchaseOrders'])->name('pdhr.purchase_orders');
    Route::post('/pdhr/purchase-orders/{id}/approve', [PDHRController::class, 'pdhrApprove'])->name('pdhr.purchase.approve');
    Route::post('/pdhr/purchase-orders/{id}/reject', [PDHRController::class, 'pdhrReject'])->name('pdhr.purchase.reject');
});
// Route::get('/pdhr/purchase-orders', [PurchaseOrderController::class, 'pdhrIndex'])->name('pdhr.purchase_orders');
// Route::get('/pdhr/purchase-orders', [PDHRController::class, 'purchaseOrders'])->name('pdhr.purchase.orders');


// Route::middleware(['auth', RoleMiddleware::class.':PD_HR'])->group(function () {
//     Route::get('/pdhr/dashboard', [PurchaseProcessingController::class, 'pdhrIndex'])->name('pdhr.dashboard');
//     Route::post('/pdhr/documents/{id}/approve', [PurchaseProcessingController::class, 'pdhrApprove'])->name('pdhr.documents.approve');
//     Route::post('/pdhr/documents/{id}/reject', [PurchaseProcessingController::class, 'pdhrReject'])->name('pdhr.documents.reject');
// });

 Route::middleware(['auth', RoleMiddleware::class.':PD_HR'])->get('/pdhr/dashboard', function () {
     return view('dashboards.pdhr');
 });
Route::middleware(['auth',  RoleMiddleware::class.':Manager_Finance'])->group(function () {
    Route::get('/manager/dashboard', [PurchaseProcessingController::class, 'managerIndex'])->name('manager.dashboard');
    Route::post('/manager/documents/{id}/approve', [PurchaseProcessingController::class, 'managerFinanceApprove'])->name('manager.finance.approve');
    Route::post('/manager/documents/{id}/reject', [PurchaseProcessingController::class, 'managerFinanceReject'])->name('manager.finance.reject');

});

// Route::post('/manager/documents/{id}/approve', [PurchaseProcessingController::class, 'managerFinanceApprove'])->name('manager.finance.approve');
// Route::post('/manager/documents/{id}/reject', [PurchaseProcessingController::class, 'managerFinanceReject'])->name('manager.finance.reject');
Route::post('/documents/{id}/coo-approve', [ApprovalController::class, 'cooApprove'])->name('coo.approve');
Route::post('/documents/{id}/coo-reject', [ApprovalController::class, 'cooReject'])->name('coo.reject');
Route::post('/documents/{id}/pdhr-approve', [ApprovalController::class, 'pdhrApprove'])->name('pdhr.approve');
Route::post('/documents/{id}/pdhr-reject', [ApprovalController::class, 'pdhrReject'])->name('pdhr.reject');
Route::get('/dashboard/coo', [DashboardController::class, 'cooDashboard'])->name('dashboard.coo');
Route::get('/dashboard/manager', [DashboardController::class, 'managerDashboard'])->name('dashboard.manager');
// Route::get('/dashboard/pdhr', [DashboardController::class, 'pdhrDashboard'])->name('dashboard.pdhr');
Route::middleware(['auth', RoleMiddleware::class.':COO'])->get('/coo/dashboard', function () {
    return view('dashboards.coo');
});
Route::middleware(['auth', RoleMiddleware::class. ':Manager_Finance'])->get('/manager/dashboard', function () {
    return view('dashboards.manager');
});

// Dashboards
Route::get('/manager/dashboard', [PurchaseProcessingController::class, 'managerIndex'])->name('manager.dashboard');
// Route::get('/coo/dashboard', [PurchaseProcessingController::class, 'cooIndex'])->name('coo.dashboard');
// Route::get('/pdhr/dashboard', [PurchaseProcessingController::class, 'pdhrIndex'])->name('pdhr.dashboard');

// Approve/Reject routes
Route::post('/documents/{id}/approve-manager-finance', [PurchaseProcessingController::class, 'approveByManagerFinance'])->name('manager.finance.approve');
Route::post('/documents/{id}/reject-manager-finance', [PurchaseProcessingController::class, 'rejectByManagerFinance'])->name('manager.finance.reject');
 Route::post('/documents/{id}/approve-coo', [PurchaseProcessingController::class, 'approveByCOO'])->name('coo.approve');
Route::post('/documents/{id}/reject-coo', [PurchaseProcessingController::class, 'rejectByCOO'])->name('coo.reject');



Route::get('/dashboard', function () {
    $user = Auth::user();
    if (!$user) {
        return redirect('/login');
    }
    return match ($user->role) {
        'Admin' => redirect()->route('admin.dashboard'),
        'PD_HR' => redirect()->route('pdhr.dashboard'),
        'Manager_Finance' => redirect()->route('dashboard.manager'),
        'COO' => redirect()->route('dashboard.coo'),
        default => redirect()->route('user.dashboard'),
    };
})->middleware(['auth'])->name('dashboard');

// Route::get('/admin/dashboard', function () {
//     return view('admin.dashboard');
// })->middleware(['auth'])->name('admin.dashboard');

// Route::get('/user/dashboard', function () {
//     return view('user.dashboard');
// })->middleware(['auth'])->name('user.dashboard');


Route::get('/pdhr/dashboard', [PurchaseProcessingController::class, 'pdhrIndex'])->middleware(['auth'])->name('pdhr.dashboard');
Route::get('/manager/dashboard', [PurchaseProcessingController::class, 'managerIndex'])
    ->middleware(['auth', RoleMiddleware::class.':Manager_Finance'])
    ->name('manager.dashboard');

// COO Dashboard
Route::get('/coo/dashboard', [PurchaseProcessingController::class, 'cooDashboard'])
    ->middleware(['auth', RoleMiddleware::class.':COO'])
    ->name('coo.dashboard');


 Route::get('/redirect-by-role', function () {
    $role = auth()->user()->role;

    return match ($role) {
        'admin' => redirect('/admin/dashboard'),
        'PD_HR' => redirect('/pdhr/dashboard'),
         'Manager_Finance' => redirect('/manager/dashboard'),
        'COO' => redirect('/coo/dashboard'),
        default => redirect('/home'),
    };
 });


Route::middleware(['auth'])->group(function () {
    Route::get('/purchase-documents', [PurchaseProcessingController::class, 'index'])->name('documents.index');
    Route::get('/purchase-documents/{id}', [PurchaseProcessingController::class, 'show'])->name('documents.show');

    Route::post('/purchase-documents/{id}/approve', [ApprovalController::class, 'approve'])->name('documents.approve');
    Route::post('/purchase-documents/{id}/reject', [ApprovalController::class, 'reject'])->name('documents.reject');
});

Route::get('/purchase-order/{id}/download', [PurchaseOrderController::class, 'download'])->name('purchase-order.download');

Route::get('/purchase-order/{id}/edit', [PurchaseOrderController::class, 'edit'])->name('purchase-order.edit');
Route::put('/purchase-order/{id}', [PurchaseOrderController::class, 'update'])->name('purchase-order.update');
Route::delete('/purchase-order/{id}', [PurchaseOrderController::class, 'destroy'])->name('purchase-order.destroy');


Route::get('/purchase-order/{id}', [PurchaseOrderController::class, 'show'])->name('purchase-order.show');
Route::get('/purchase-order', [PurchaseOrderController::class, 'index'])->name('purchase-order.index');


Route::get('/purchase-order/create', [PurchaseOrderController::class, 'create'])->name('purchase-order.create');
Route::post('/purchase-order/store', [PurchaseOrderController::class, 'store'])->name('purchase-order.store');

Route::delete('/purchase-processing/{id}', [PurchaseProcessingController::class, 'destroy'])->name('purchase-processing.destroy');
Route::get('/purchase-processing/{id}/edit', [PurchaseProcessingController::class, 'edit'])->name('purchase-processing.edit');
Route::put('/purchase-processing/{id}', [PurchaseProcessingController::class, 'update'])->name('purchase-processing.update');
Route::get('/purchase-processing/{id}/download-pdf', [PurchaseProcessingController::class, 'downloadPDF'])->name('purchase-processing.downloadPDF');


Route::get('/purchase-processing', [PurchaseProcessingController::class, 'index'])->name('purchase-processing.index');

Route::get('/vendors/{id}', function ($id) {
    $vendor = App\Models\Vendor::findOrFail($id);
    return response()->json([
        'phone' => $vendor->contact_no_1,
        'address' => $vendor->full_address,
    ]);
});

Route::get('/purchase-processing/{id}', [PurchaseProcessingController::class, 'show'])->name('purchase-processing.show');

Route::get('/purchase-processing/create', [PurchaseProcessingController::class, 'create'])->name('purchase-processing.create');
Route::post('/purchase-processing/store', [PurchaseProcessingController::class, 'store'])->name('purchase-processing.store');
Route::get('/vendors/{id}', [VendorController::class, 'getVendor']);


Route::get('/get-vendor-details/{id}', [PurchaseProcessingController::class, 'getVendorDetails']);
Route::post('/purchase-processing/vendors', [PurchaseProcessingController::class, 'storeVendors'])->name('purchase-processing.storeVendors');


Route::get('/fixed-asset-register/download', [FixedAssetRegisterController::class, 'download'])->name('fixed_asset_register.download');


Route::middleware(['auth'])->group(function () {
    Route::get('/fixed-asset-register', [FixedAssetRegisterController::class, 'index'])->name('fixed_asset_register.index');
});

Route::put('/admin/fixed-asset-register/{id}', [FixedAssetRegisterController::class, 'update'])->name('fixed_asset_register.update');


Route::get('/admin/fixed-asset-register', [FixedAssetRegisterController::class, 'index'])->name('fixed_asset_register.index');
Route::get('/admin/fixed-asset-register/{id}/edit', [FixedAssetRegisterController::class, 'edit'])->name('fixed_asset_register.edit');

Route::delete('/admin/fixed-asset-register/{id}/destroy', [FixedAssetRegisterController::class, 'destroy'])->name('fixed_asset_register.destroy');


Route::get('/fixed-asset-register/create', [FixedAssetRegisterController::class, 'create'])->name('fixed_asset_register.create');
Route::post('/fixed-asset-register', [FixedAssetRegisterController::class, 'store'])->name('fixed_asset_register.store');


Route::get('/download/asset-codes', function () {
    return Excel::download(new AssetCodesExport, 'asset_codes.xlsx');
})->name('asset_codes.download');

// Route::get('/vendors/export-excel', function () {
//     return Excel::download(new VendorExport, 'vendors.xlsx');
// // })->name('vendors.export.excel');
//  Route::get('/vendors/export', function () {
//     return Excel::download(new VendorsExport, 'vendors.xlsx');
//  })->name('vendors.export');


// Route::get('/download/vendors', function () {
//     return Excel::download(new VendorsExport, 'vendors.xlsx');
// })->name('vendors.download');
Route::get('/export-vendors', [VendorController::class, 'downloadVendors'])->name('vendors.exportExcel');
Route::get('/vendors/export', [VendorController::class, 'downloadVendors'])->name('vendors.export');
// Route::get('/download/vendors', [VendorController::class, 'downloadVendors'])->name('vendors.download');

// Route::get('/vendors/export-excel', [VendorController::class, 'exportExcel'])->name('vendors.exportExcel');

// Route::get('/vendors/export-excel', [VendorController::class, 'exportExcel'])->name('vendors.exportExcel');
Route::resource('vendors', VendorController::class);
Route::resource('asset_codes', AssetCodeController::class);
// Route::get('/vendors/export-excel', [VendorController::class, 'exportExcel'])->name('vendors.export.excel');
//  Route::get('/vendors/download', [VendorController::class, 'download'])->name('vendors.download');
Route::get('/asset-codes/download', [AssetCodeController::class, 'download'])->name('asset_codes.download');





    Route::get('/asset-code/create', [AssetCodeController::class, 'create'])->name('asset_codes.create');
    Route::post('/asset-code/store', [AssetCodeController::class, 'store'])->name('asset_codes.store');
    Route::get('/asset-code/list', [AssetCodeController::class, 'index'])->name('asset_codes.index');





  Route::get('/vendors', [VendorController::class, 'index'])->name('vendors.index');


   

    Route::get('/vendor-registration', [VendorController::class, 'create'])->name('vendor.create');
    Route::post('/vendor-registration', [VendorController::class, 'store'])->name('vendor.store');



// Admin Routes
Route::middleware(['auth'])->group(function () {
    Route::get('/admin/vendor-registration', [VendorController::class, 'create'])->name('vendor.registration');
    Route::get('/admin/asset-code', [AssetCodeController::class, 'create'])->name('asset.code');
    Route::get('/admin/purchase-order', [PurchaseOrderController::class, 'create'])->name('purchase.order');
    Route::get('/admin/purchase-processing', [PurchaseProcessingController::class, 'create'])->name('purchase.processing');
    Route::get('/admin/fixed-asset-register', [FixedAssetregisterController::class, 'create'])->name('fixed.asset.register');
});





// Route::get('/admin/dashboard', function () {
//     return view('admin.dashboard');
// })->middleware(['auth'])->name('admin.dashboard');

// Route::get('/user/dashboard', function () {
//     return view('user.dashboard');
// })->middleware(['auth'])->name('user.dashboard');

Route::get('/', function () {
    return view('welcome');
});

Route::get('/dashboard', function () {
    return view('dashboard');
})->middleware(['auth', 'verified'])->name('dashboard');

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

require __DIR__.'/auth.php';
