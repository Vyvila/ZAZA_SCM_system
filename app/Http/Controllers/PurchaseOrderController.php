<?php

namespace App\Http\Controllers;

use App\Models\Budget;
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

        $activeBudget = Budget::where('status', 'Active')
            ->where('period', now()->format('Y-m'))
            ->first();

        if (! $activeBudget) {
            return back()->withErrors(['budget' => 'No active budget is configured for the current period.']);
        }

        if (! $activeBudget->hasAvailable($validated['budget'])) {
            return back()->withErrors(['budget' => sprintf('Insufficient budget remaining. Remaining: %s', number_format($activeBudget->remaining(), 2))]);
        }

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

        $activeBudget = Budget::where('status', 'Active')
            ->where('period', now()->format('Y-m'))
            ->first();

        if (! $activeBudget) {
            return back()->withErrors(['budget' => 'No active budget is configured for the current period.']);
        }

        if (! $activeBudget->hasAvailable($purchaseOrder->budget)) {
            return back()->withErrors(['budget' => sprintf('Insufficient budget remaining. Remaining: %s', number_format($activeBudget->remaining(), 2))]);
        }

        $purchaseOrder->update(['status' => 'PendingApproval']);

        return back()->with('success', 'Purchase order submitted for approval.');
    }

    public function approve(PurchaseOrder $purchaseOrder)
    {
        if ($purchaseOrder->status !== 'PendingApproval') {
            return back()->withErrors(['status' => 'Only purchase orders pending approval can be approved.']);
        }

        $activeBudget = Budget::where('status', 'Active')
            ->where('period', now()->format('Y-m'))
            ->first();

        if (! $activeBudget) {
            return back()->withErrors(['budget' => 'No active budget is configured for the current period.']);
        }

        if (! $activeBudget->hasAvailable($purchaseOrder->budget)) {
            return back()->withErrors(['budget' => sprintf('Insufficient budget remaining. Remaining: %s', number_format($activeBudget->remaining(), 2))]);
        }

        DB::transaction(function () use ($purchaseOrder, $activeBudget) {
            $activeBudget->increment('used_amount', $purchaseOrder->budget);

            $purchaseOrder->update([
                'status' => 'Approved',
                'approved_by' => Auth::id(),
            ]);
        });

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

    public function sendToSupplier(PurchaseOrder $purchaseOrder)
    {
        if ($purchaseOrder->status !== 'Approved') {
            return back()->withErrors(['status' => 'Only approved purchase orders can be sent to suppliers.']);
        }

        $purchaseOrder->update(['status' => 'Sent']);

        return back()->with('success', 'Purchase order sent to supplier.');
    }

    public function confirmBySupplier(PurchaseOrder $purchaseOrder)
    {
        if ($purchaseOrder->status !== 'Sent') {
            return back()->withErrors(['status' => 'Only sent purchase orders can be confirmed by supplier.']);
        }

        $purchaseOrder->update(['status' => 'Confirmed']);

        return back()->with('success', 'Purchase order confirmed by supplier.');
    }

    public function rejectBySupplier(PurchaseOrder $purchaseOrder)
    {
        if ($purchaseOrder->status !== 'Sent') {
            return back()->withErrors(['status' => 'Only sent purchase orders can be rejected by supplier.']);
        }

        $purchaseOrder->update(['status' => 'RejectedBySupplier']);

        return back()->with('success', 'Purchase order rejected by supplier.');
    }
}
