<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\InventoryController;
use App\Http\Controllers\PurchaseOrderController;
use App\Http\Controllers\PurchaseRequestController;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\SupplierController;
use App\Http\Controllers\CategoryController;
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
    Route::get('/categories', [CategoryController::class, 'index'])->name('categories.index')->middleware('role:Admin,Warehouse Staff,Procurement & Finance Officer');
    Route::middleware('role:Admin')->group(function () {
        Route::get('/categories/create', [CategoryController::class, 'create'])->name('categories.create');
        Route::post('/categories', [CategoryController::class, 'store'])->name('categories.store');
        Route::get('/categories/{category}/edit', [CategoryController::class, 'edit'])->name('categories.edit');
        Route::put('/categories/{category}', [CategoryController::class, 'update'])->name('categories.update');
        Route::delete('/categories/{category}', [CategoryController::class, 'destroy'])->name('categories.destroy');
    });

    Route::get('/products', [ProductController::class, 'index'])
        ->name('products.index')
        ->middleware('role:Admin,Warehouse Staff,Procurement & Finance Officer');
    Route::middleware('role:Admin')->group(function () {
        Route::get('/products/create', [ProductController::class, 'create'])->name('products.create');
        Route::post('/products', [ProductController::class, 'store'])->name('products.store');
        Route::get('/products/{product}/edit', [ProductController::class, 'edit'])->name('products.edit');
        Route::put('/products/{product}', [ProductController::class, 'update'])->name('products.update');
        Route::delete('/products/{product}', [ProductController::class, 'destroy'])->name('products.destroy');
    });

    Route::get('/suppliers', [SupplierController::class, 'index'])
        ->name('suppliers.index')
        ->middleware('role:Admin,Warehouse Staff,Procurement & Finance Officer');
    Route::get('/suppliers/{supplier}', [SupplierController::class, 'show'])
        ->name('suppliers.show')
        ->middleware('role:Admin,Warehouse Staff,Procurement & Finance Officer');
    Route::middleware('role:Admin')->group(function () {
        Route::get('/suppliers/create', [SupplierController::class, 'create'])->name('suppliers.create');
        Route::post('/suppliers', [SupplierController::class, 'store'])->name('suppliers.store');
        Route::get('/suppliers/{supplier}/edit', [SupplierController::class, 'edit'])->name('suppliers.edit');
        Route::put('/suppliers/{supplier}', [SupplierController::class, 'update'])->name('suppliers.update');
        Route::delete('/suppliers/{supplier}', [SupplierController::class, 'destroy'])->name('suppliers.destroy');
    });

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

    Route::get('/purchase-orders', [PurchaseOrderController::class, 'index'])
        ->name('purchase-orders.index')
        ->middleware('role:Admin,Warehouse Staff,Procurement & Finance Officer');
    Route::get('/purchase-orders/create/{purchaseRequest}', [PurchaseOrderController::class, 'create'])
        ->name('purchase-orders.create')
        ->middleware('role:Admin,Procurement & Finance Officer');
    Route::post('/purchase-orders/{purchaseRequest}', [PurchaseOrderController::class, 'store'])
        ->name('purchase-orders.store')
        ->middleware('role:Admin,Procurement & Finance Officer');
    Route::get('/purchase-orders/{purchaseOrder}', [PurchaseOrderController::class, 'show'])
        ->name('purchase-orders.show')
        ->middleware('role:Admin,Warehouse Staff,Procurement & Finance Officer');
    Route::post('/purchase-orders/{purchaseOrder}/submit', [PurchaseOrderController::class, 'submitForApproval'])
        ->name('purchase-orders.submit')
        ->middleware('role:Admin,Procurement & Finance Officer');
    Route::post('/purchase-orders/{purchaseOrder}/approve', [PurchaseOrderController::class, 'approve'])
        ->name('purchase-orders.approve')
        ->middleware('role:Admin,Procurement & Finance Officer');
    Route::post('/purchase-orders/{purchaseOrder}/reject', [PurchaseOrderController::class, 'reject'])
        ->name('purchase-orders.reject')
        ->middleware('role:Admin,Procurement & Finance Officer');

    // Test routes for CheckRole middleware
    Route::get('/admin/test', function () {
        return 'Admin Access Granted!';
    })->middleware('role:Admin');

    Route::get('/warehouse/test', function () {
        return 'Warehouse Access Granted!';
    })->middleware('role:Warehouse Staff');
});
