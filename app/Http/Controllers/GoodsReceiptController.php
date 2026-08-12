<?php

namespace App\Http\Controllers;

use App\Models\GoodsReceipt;
use App\Models\GoodsReceiptItem;
use App\Models\PurchaseOrder;
use App\Models\Product;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class GoodsReceiptController extends Controller
{
    public function index(Request $request)
    {
        $goodsReceipts = GoodsReceipt::with(['purchaseOrder.purchaseRequest.requester', 'receiver'])
            ->latest('date')
            ->paginate(15)
            ->withQueryString();

        $confirmedPurchaseOrders = PurchaseOrder::where('status', 'Confirmed')
            ->with(['purchaseRequest.requester'])
            ->latest('po_id')
            ->get();

        return view('goods-receipts.index', compact('goodsReceipts', 'confirmedPurchaseOrders'));
    }

    public function create(PurchaseOrder $purchaseOrder)
    {
        if ($purchaseOrder->status !== 'Confirmed') {
            return back()->withErrors(['purchase_order' => 'Goods can only be received for confirmed purchase orders.']);
        }

        return view('goods-receipts.create', compact('purchaseOrder'));
    }

    public function store(Request $request, PurchaseOrder $purchaseOrder)
    {
        if ($purchaseOrder->status !== 'Confirmed') {
            return back()->withErrors(['purchase_order' => 'Goods can only be received for confirmed purchase orders.']);
        }

        $validated = $request->validate([
            'items' => ['required', 'array', 'min:1'],
            'items.*.product_id' => ['required', 'integer', 'distinct', 'exists:products,product_id'],
            'items.*.quantity' => ['required', 'integer', 'min:1'],
        ]);

        $receipt = null;
        DB::transaction(function () use ($purchaseOrder, $validated, &$receipt) {
            $receipt = GoodsReceipt::create([
                'po_id' => $purchaseOrder->po_id,
                'received_by' => Auth::id(),
                'date' => now(),
            ]);

            $warehouseAndAdmins = \App\Models\User::whereHas('role', function($q) {
                $q->whereIn('role_name', ['Warehouse Staff', 'Admin']);
            })->get();

            foreach ($validated['items'] as $item) {
                $receipt->items()->create($item);
                $product = Product::find($item['product_id']);
                if ($product) {
                    $product->increment('stock', $item['quantity']);
                    $product->refresh();
                    if ($product->max_stock_capacity && $product->stock > $product->max_stock_capacity) {
                        \Illuminate\Support\Facades\Notification::send($warehouseAndAdmins, new \App\Notifications\OverstockAlert($product));
                    }
                }
            }

            $purchaseOrder->update(['status' => 'Completed']);
        });

        $officers = \App\Models\User::whereHas('role', function($q) {
            $q->where('role_name', 'Procurement & Finance Officer');
        })->get();
        \Illuminate\Support\Facades\Notification::send($officers, new \App\Notifications\GoodsReceiptCreated($receipt));

        return redirect()->route('goods-receipts.index')->with('success', 'Goods receipt recorded and inventory updated.');
    }
}
