<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Models\PurchaseOrder;
use App\Models\PurchaseOrderItem;
use App\Models\PurchaseRequest;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class PurchaseOrderController extends Controller
{
    public function index(Request $request)
    {
        $purchaseOrders = PurchaseOrder::query()
            ->with(['purchaseRequest.requester', 'approver'])
            ->when($request->filled('status'), function ($query) use ($request) {
                $query->where('status', $request->input('status'));
            })
            ->latest('po_id')
            ->paginate(15)
            ->withQueryString();

        return view('purchase-orders.index', compact('purchaseOrders'));
    }

    public function create(PurchaseRequest $purchaseRequest)
    {
        if ($purchaseRequest->status !== 'Reviewed' || $purchaseRequest->purchaseOrder) {
            return back()->withErrors(['purchase_request' => 'Only reviewed requests without an existing PO can be converted.']);
        }

        $purchaseRequest->load('items.product');

        $estimatedBudget = $purchaseRequest->items->sum(function ($item) {
            return $item->quantity * ($item->product->unit_price ?? 0);
        });

        return view('purchase-orders.create', compact('purchaseRequest', 'estimatedBudget'));
    }

    public function store(Request $request, PurchaseRequest $purchaseRequest)
    {
        if ($purchaseRequest->status !== 'Reviewed' || $purchaseRequest->purchaseOrder) {
            return back()->withErrors(['purchase_request' => 'Only reviewed requests without an existing PO can be converted.']);
        }

        $validated = $request->validate([
            'budget' => ['required', 'numeric', 'min:0'],
        ]);

        DB::transaction(function () use ($purchaseRequest, $validated) {
            $purchaseOrder = PurchaseOrder::create([
                'request_id' => $purchaseRequest->request_id,
                'approved_by' => Auth::id(),
                'budget' => $validated['budget'],
                'status' => 'Draft',
            ]);

            foreach ($purchaseRequest->items as $item) {
                $purchaseOrder->items()->create([
                    'product_id' => $item->product_id,
                    'quantity' => $item->quantity,
                    'price' => $item->product->unit_price ?? 0,
                ]);
            }

            $purchaseRequest->update(['status' => 'Converted']);
        });

        return redirect()->route('purchase-orders.index')->with('success', 'Purchase order created successfully.');
    }

    public function show(PurchaseOrder $purchaseOrder)
    {
        $purchaseOrder->load(['purchaseRequest.requester', 'approver', 'items.product']);

        return view('purchase-orders.show', compact('purchaseOrder'));
    }

    public function submitForApproval(PurchaseOrder $purchaseOrder)
    {
        if ($purchaseOrder->status !== 'Draft') {
            return back()->withErrors(['status' => 'Only draft purchase orders can be submitted for approval.']);
        }

        $purchaseOrder->update(['status' => 'PendingApproval']);

        return back()->with('success', 'Purchase order submitted for approval.');
    }

    public function approve(PurchaseOrder $purchaseOrder)
    {
        if ($purchaseOrder->status !== 'PendingApproval') {
            return back()->withErrors(['status' => 'Only purchase orders pending approval can be approved.']);
        }

        $purchaseOrder->update([
            'status' => 'Approved',
            'approved_by' => Auth::id(),
        ]);

        return back()->with('success', 'Purchase order approved.');
    }

    public function reject(PurchaseOrder $purchaseOrder)
    {
        if ($purchaseOrder->status !== 'PendingApproval') {
            return back()->withErrors(['status' => 'Only purchase orders pending approval can be rejected.']);
        }

        $purchaseOrder->update([
            'status' => 'Rejected',
            'approved_by' => Auth::id(),
        ]);

        return back()->with('success', 'Purchase order rejected.');
    }
}
