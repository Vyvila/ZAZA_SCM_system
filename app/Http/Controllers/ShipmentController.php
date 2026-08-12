<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Models\Shipment;
use App\Models\ShipmentItem;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class ShipmentController extends Controller
{
    public function index()
    {
        $shipments = Shipment::with(['creator', 'items.product'])
            ->latest('shipment_id')
            ->paginate(15);

        return view('shipments.index', compact('shipments'));
    }

    public function create()
    {
        $products = Product::where('status', 'Active')->orderBy('name')->get();

        return view('shipments.create', compact('products'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'items' => ['required', 'array', 'min:1'],
            'items.*.product_id' => ['required', 'integer', 'distinct', 'exists:products,product_id'],
            'items.*.quantity' => ['required', 'integer', 'min:1'],
        ]);

        $status = 'Completed';
        $message = 'Shipment completed and inventory updated.';

        DB::transaction(function () use ($validated, &$status, &$message) {
            $products = Product::whereIn('product_id', collect($validated['items'])->pluck('product_id'))->get()->keyBy('product_id');

            foreach ($validated['items'] as $item) {
                $product = $products->get($item['product_id']);

                if (! $product || $product->stock < $item['quantity']) {
                    $status = 'Rejected';
                    $message = 'Shipment rejected due to insufficient stock.';
                    return;
                }
            }

            $shipment = Shipment::create([
                'created_by' => Auth::id(),
                'status' => 'Pending',
            ]);

            $warehouseAndAdmins = \App\Models\User::whereHas('role', function($q) {
                $q->whereIn('role_name', ['Warehouse Staff', 'Admin']);
            })->get();

            foreach ($validated['items'] as $item) {
                $shipment->items()->create([
                    'product_id' => $item['product_id'],
                    'quantity' => $item['quantity'],
                ]);

                $product = $products->get($item['product_id']);
                $product->decrement('stock', $item['quantity']);
                $product->refresh();
                if ($product->stock <= $product->reorder_point) {
                    \Illuminate\Support\Facades\Notification::send($warehouseAndAdmins, new \App\Notifications\LowStockAlert($product));
                }
            }

            $shipment->update(['status' => 'Completed']);
        });

        if ($status === 'Rejected') {
            Shipment::create([
                'created_by' => Auth::id(),
                'status' => 'Rejected',
            ]);
        }

        $flashType = $status === 'Rejected' ? 'warning' : 'success';

        return redirect()->route('shipments.index')->with($flashType, $message);
    }
}
