<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\InventoryController;
use App\Http\Controllers\PurchaseRequestController;
use App\Models\Product;

Route::get('/', function () {
    return redirect('/dashboard');
});

Route::get('/login', [AuthController::class, 'showLoginForm'])->name('login')->middleware('guest');
Route::post('/login', [AuthController::class, 'login'])->middleware('guest');
Route::post('/logout', [AuthController::class, 'logout'])->name('logout')->middleware('auth');

Route::middleware(['auth'])->group(function () {
    Route::get('/dashboard', function () {
        $role = auth()->user()->role->role_name ?? null;
        $canViewInventory = in_array($role, ['Admin', 'Warehouse Staff', 'Procurement & Finance Officer']);

        return view('dashboard', [
            'lowStockProducts' => $canViewInventory
                ? Product::whereColumn('stock', '<=', 'reorder_point')->orderBy('stock')->limit(5)->get()
                : collect(),
        ]);
    })->name('dashboard');

    Route::get('/inventory', [InventoryController::class, 'index'])
        ->name('inventory.index')
        ->middleware('role:Admin,Warehouse Staff,Procurement & Finance Officer');

    Route::get('/purchase-requests', [PurchaseRequestController::class, 'index'])
        ->name('purchase-requests.index')
        ->middleware('role:Admin,Warehouse Staff,Procurement & Finance Officer');
    Route::get('/purchase-requests/create', [PurchaseRequestController::class, 'create'])
        ->name('purchase-requests.create')
        ->middleware('role:Warehouse Staff');
    Route::post('/purchase-requests', [PurchaseRequestController::class, 'store'])
        ->name('purchase-requests.store')
        ->middleware('role:Warehouse Staff');
    Route::get('/purchase-requests/{purchaseRequest}', [PurchaseRequestController::class, 'show'])
        ->name('purchase-requests.show')
        ->middleware('role:Admin,Warehouse Staff,Procurement & Finance Officer');
    Route::patch('/purchase-requests/{purchaseRequest}/status', [PurchaseRequestController::class, 'updateStatus'])
        ->name('purchase-requests.status.update')
        ->middleware('role:Admin,Procurement & Finance Officer');

    // Test routes for CheckRole middleware
    Route::get('/admin/test', function () {
        return 'Admin Access Granted!';
    })->middleware('role:Admin');

    Route::get('/warehouse/test', function () {
        return 'Warehouse Access Granted!';
    })->middleware('role:Warehouse Staff');
});
