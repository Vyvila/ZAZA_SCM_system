<?php

namespace App\Http\Controllers;

use App\Models\AuditLog;
use App\Models\Product;
use App\Models\PurchaseRequest as PurchaseRequestModel;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class PurchaseRequestController extends Controller
{
    public function index(Request $request)
    {
        $purchaseRequests = PurchaseRequestModel::query()
            ->with('requester')
            ->withCount('items')
            ->when($request->filled('status'), function ($query) use ($request) {
                $query->where('status', $request->input('status'));
            })
            ->latest('request_date')
            ->paginate(15)
            ->withQueryString();

        return view('purchase-requests.index', compact('purchaseRequests'));
    }

    public function create()
    {
        return view('purchase-requests.create', [
            'products' => Product::where('status', 'Active')->orderBy('name')->get(),
        ]);
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'items' => ['required', 'array', 'min:1'],
            'items.*.product_id' => ['required', 'integer', 'distinct', 'exists:products,product_id'],
            'items.*.quantity' => ['required', 'integer', 'min:1'],
        ]);

        $purchaseRequest = null;
        DB::transaction(function () use ($validated, $request, &$purchaseRequest) {
            $purchaseRequest = PurchaseRequestModel::create([
                'requested_by' => $request->user()->user_id,
                'request_date' => now(),
                'status' => 'Pending',
            ]);

            foreach ($validated['items'] as $item) {
                $purchaseRequest->items()->create($item);
            }
        });

        // Dispatch Notification
        $officers = \App\Models\User::whereHas('role', function($q) {
            $q->where('role_name', 'Procurement & Finance Officer');
        })->get();
        \Illuminate\Support\Facades\Notification::send($officers, new \App\Notifications\PurchaseRequestCreated($purchaseRequest));

        return redirect()->route('purchase-requests.index')->with('success', 'Purchase request created successfully.');
    }

    public function show(PurchaseRequestModel $purchaseRequest)
    {
        $purchaseRequest->load(['requester', 'items.product', 'purchaseOrder']);

        return view('purchase-requests.show', compact('purchaseRequest'));
    }

    public function updateStatus(Request $request, PurchaseRequestModel $purchaseRequest)
    {
        $validated = $request->validate([
            'status' => ['required', 'in:Reviewed,Cancelled'],
        ]);

        if ($purchaseRequest->status !== 'Pending') {
            return back()->withErrors(['status' => 'Only pending purchase requests can be reviewed or cancelled.']);
        }

        $purchaseRequest->update(['status' => $validated['status']]);

        AuditLog::create([
            'user_id' => Auth::id(),
            'action' => $validated['status'] === 'Reviewed' ? 'PR Reviewed' : 'PR Cancelled',
            'entity_type' => 'PurchaseRequest',
            'entity_id' => $purchaseRequest->request_id,
            'old_status' => 'Pending',
            'new_status' => $validated['status'],
        ]);

        return back()->with('success', 'Purchase request status updated.');
    }
}
