<?php

use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\BudgetController;
use App\Http\Controllers\GoodsReceiptController;
use App\Http\Controllers\InventoryController;
use App\Http\Controllers\PurchaseOrderController;
use App\Http\Controllers\PurchaseRequestController;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\ReportController;
use App\Http\Controllers\ShipmentController;
use App\Http\Controllers\SupplierController;
use App\Http\Controllers\CategoryController;
use App\Models\Product;
use App\Models\ShipmentItem;

Route::get('/', function () {
    return redirect('/dashboard');
});

Route::get('/login', [AuthController::class, 'showLoginForm'])->name('login')->middleware('guest');
Route::post('/login', [AuthController::class, 'login'])->middleware('guest');
Route::post('/logout', [AuthController::class, 'logout'])->name('logout')->middleware('auth');

Route::middleware(['auth'])->group(function () {
    Route::get('/dashboard', function () {
        $role = Auth::user()?->role?->role_name ?? null;
        $canViewInventory = in_array($role, ['Admin', 'Warehouse Staff', 'Procurement & Finance Officer']);
        $canViewForecast  = in_array($role, ['Admin', 'Warehouse Staff']);

        // ── Forecast Data (30-day shipment velocity per product) ──────────────
        $forecastData = [];
        if ($canViewForecast) {
            // Sum quantities shipped (Completed shipments) in the last 30 days per product
            $salesVelocity = ShipmentItem::select('product_id', DB::raw('SUM(quantity) as sold_30d'))
                ->whereHas('shipment', fn ($q) => $q->where('status', 'Completed')
                    ->where('created_at', '>=', now()->subDays(30)))
                ->groupBy('product_id')
                ->pluck('sold_30d', 'product_id');

            $products = Product::with('category')
                ->where('status', 'Active')
                ->orderBy('name')
                ->get();

            foreach ($products as $product) {
                $sold30d  = (int) ($salesVelocity[$product->product_id] ?? 0);
                $dailyAvg = round($sold30d / 30, 1);
                $daysLeft = ($dailyAvg > 0)
                    ? (int) floor($product->stock / $dailyAvg)
                    : null; // null = no movement, effectively infinite

                // Suggestion logic
                if ($product->stock <= $product->reorder_point) {
                    $suggestion = 'Reorder Now';
                } elseif ($daysLeft !== null && $daysLeft <= 14) {
                    $suggestion = 'Reorder Soon';
                } else {
                    $suggestion = 'Sufficient';
                }

                $forecastData[] = [
                    'name'          => $product->name,
                    'category'      => $product->category?->category_name ?? 'N/A',
                    'stock'         => (int) $product->stock,
                    'reorder_point' => (int) $product->reorder_point,
                    'sold_30d'      => $sold30d,
                    'daily_avg'     => $dailyAvg,
                    'days_left'     => $daysLeft,
                    'suggestion'    => $suggestion,
                    'urgent'        => $suggestion === 'Reorder Now',
                    'warning'       => $suggestion === 'Reorder Soon',
                ];
            }

            // Sort: Reorder Now → Reorder Soon → Sufficient
            usort($forecastData, fn ($a, $b) => ($b['urgent'] <=> $a['urgent']) ?: ($b['warning'] <=> $a['warning']));
        }

        return view('dashboard', [
            'lowStockProducts' => $canViewInventory
                ? Product::whereColumn('stock', '<=', 'reorder_point')->orderBy('stock')->limit(5)->get()
                : collect(),
            'overstockProducts' => $canViewInventory
                ? Product::whereNotNull('max_stock_capacity')
                    ->whereColumn('stock', '>', 'max_stock_capacity')
                    ->orderBy('stock', 'desc')
                    ->limit(5)
                    ->get()
                : collect(),
            'forecastData'     => $forecastData,
            'canViewForecast'  => $canViewForecast,
        ]);
    })->name('dashboard');

    Route::get('/notifications/{notification}/read', [\App\Http\Controllers\NotificationController::class, 'read'])->name('notifications.read');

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

    Route::middleware('role:Admin')->group(function () {
        Route::get('/products/create', [ProductController::class, 'create'])->name('products.create');
        Route::post('/products', [ProductController::class, 'store'])->name('products.store');
        Route::get('/products/{product}/edit', [ProductController::class, 'edit'])->name('products.edit');
        Route::put('/products/{product}', [ProductController::class, 'update'])->name('products.update');
        Route::delete('/products/{product}', [ProductController::class, 'destroy'])->name('products.destroy');
    });

    Route::get('/products', [ProductController::class, 'index'])
        ->name('products.index')
        ->middleware('role:Admin,Warehouse Staff,Procurement & Finance Officer');
    Route::get('/products/{product}', [ProductController::class, 'show'])
        ->name('products.show')
        ->middleware('role:Admin,Warehouse Staff,Procurement & Finance Officer');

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
        ->middleware('role:Admin,Warehouse Staff,Procurement & Finance Officer,Supplier');
    Route::get('/purchase-orders/create/{purchaseRequest}', [PurchaseOrderController::class, 'create'])
        ->name('purchase-orders.create')
        ->middleware('role:Admin,Procurement & Finance Officer');
    Route::post('/purchase-orders/{purchaseRequest}', [PurchaseOrderController::class, 'store'])
        ->name('purchase-orders.store')
        ->middleware('role:Admin,Procurement & Finance Officer');
    Route::get('/purchase-orders/{purchaseOrder}', [PurchaseOrderController::class, 'show'])
        ->name('purchase-orders.show')
        ->middleware('role:Admin,Warehouse Staff,Procurement & Finance Officer,Supplier');
    Route::post('/purchase-orders/{purchaseOrder}/submit', [PurchaseOrderController::class, 'submitForApproval'])
        ->name('purchase-orders.submit')
        ->middleware('role:Admin,Procurement & Finance Officer');
    Route::post('/purchase-orders/{purchaseOrder}/approve', [PurchaseOrderController::class, 'approve'])
        ->name('purchase-orders.approve')
        ->middleware('role:Admin,Procurement & Finance Officer');
    Route::post('/purchase-orders/{purchaseOrder}/reject', [PurchaseOrderController::class, 'reject'])
        ->name('purchase-orders.reject')
        ->middleware('role:Admin,Procurement & Finance Officer');
    Route::post('/purchase-orders/{purchaseOrder}/send', [PurchaseOrderController::class, 'sendToSupplier'])
        ->name('purchase-orders.send')
        ->middleware('role:Admin,Procurement & Finance Officer');
    Route::post('/purchase-orders/{purchaseOrder}/confirm', [PurchaseOrderController::class, 'confirmBySupplier'])
        ->name('purchase-orders.confirm')
        ->middleware('role:Supplier');
    Route::post('/purchase-orders/{purchaseOrder}/reject-by-supplier', [PurchaseOrderController::class, 'rejectBySupplier'])
        ->name('purchase-orders.reject.supplier')
        ->middleware('role:Supplier');

    Route::get('/goods-receipts', [GoodsReceiptController::class, 'index'])
        ->name('goods-receipts.index')
        ->middleware('role:Admin,Warehouse Staff,Procurement & Finance Officer');
    Route::get('/goods-receipts/create/{purchaseOrder}', [GoodsReceiptController::class, 'create'])
        ->name('goods-receipts.create')
        ->middleware('role:Admin,Warehouse Staff,Procurement & Finance Officer');
    Route::post('/goods-receipts/{purchaseOrder}', [GoodsReceiptController::class, 'store'])
        ->name('goods-receipts.store')
        ->middleware('role:Admin,Warehouse Staff,Procurement & Finance Officer');

    Route::get('/shipments', [ShipmentController::class, 'index'])
        ->name('shipments.index')
        ->middleware('role:Admin,Warehouse Staff');
    Route::get('/shipments/create', [ShipmentController::class, 'create'])
        ->name('shipments.create')
        ->middleware('role:Admin,Warehouse Staff');
    Route::post('/shipments', [ShipmentController::class, 'store'])
        ->name('shipments.store')
        ->middleware('role:Admin,Warehouse Staff');

    Route::get('/reports', [ReportController::class, 'index'])
        ->name('reports.index')
        ->middleware('role:Admin,Warehouse Staff,Procurement & Finance Officer');
    Route::get('/reports/export', [ReportController::class, 'export'])
        ->name('reports.export')
        ->middleware('role:Admin,Warehouse Staff,Procurement & Finance Officer');

    Route::middleware('role:Admin,Procurement & Finance Officer')->group(function () {
        Route::get('/budgets', [BudgetController::class, 'index'])->name('budgets.index');
        Route::get('/budgets/create', [BudgetController::class, 'create'])->name('budgets.create');
        Route::post('/budgets', [BudgetController::class, 'store'])->name('budgets.store');
        Route::get('/budgets/{budget}/edit', [BudgetController::class, 'edit'])->name('budgets.edit');
        Route::put('/budgets/{budget}', [BudgetController::class, 'update'])->name('budgets.update');
        Route::delete('/budgets/{budget}', [BudgetController::class, 'destroy'])->name('budgets.destroy');
    });

    // Test routes for CheckRole middleware
    Route::get('/admin/test', function () {
        return 'Admin Access Granted!';
    })->middleware('role:Admin');

    Route::get('/warehouse/test', function () {
        return 'Warehouse Access Granted!';
    })->middleware('role:Warehouse Staff');
});
