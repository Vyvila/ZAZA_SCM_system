@extends('layouts.app')

@section('title', 'Create Purchase Order · ZAZA SCM')
@section('page_title', 'Create Purchase Order')
@section('breadcrumb', 'Purchase Orders / Create')

@section('content')
<div class="section-title mb-1">Create Purchase Order</div>
<div class="section-sub mb-4">Convert a reviewed purchase request into a draft purchase order.</div>

@if($errors->any())
    <div class="alert alert-danger"><ul class="mb-0">@foreach($errors->all() as $error)<li>{{ $error }}</li>@endforeach</ul></div>
@endif

<div class="card-clean p-4 mb-4">
    <div class="row g-3 mb-3">
        <div class="col-md-4"><div class="card-clean p-3"><div class="text-muted small">PR ID</div><div class="fw-semibold">#PR-{{ str_pad($purchaseRequest->request_id, 4, '0', STR_PAD_LEFT) }}</div></div></div>
        <div class="col-md-4"><div class="card-clean p-3"><div class="text-muted small">Requested by</div><div class="fw-semibold">{{ $purchaseRequest->requester->name ?? '—' }}</div></div></div>
        <div class="col-md-4"><div class="card-clean p-3"><div class="text-muted small">Estimated budget</div><div class="fw-semibold">{{ number_format((float) $estimatedBudget, 2) }}</div></div></div>
    </div>

    <div class="card-clean overflow-hidden mb-4">
        <div class="table-responsive"><table class="table table-hover align-middle mb-0"><thead class="table-light"><tr><th class="ps-3">Product</th><th>Current Stock</th><th>Qty</th><th>Unit Price</th><th>Total</th></tr></thead><tbody>@foreach($purchaseRequest->items as $item)<tr><td class="ps-3 fw-semibold">{{ $item->product->name ?? '—' }}</td><td>{{ $item->product->stock ?? '—' }}</td><td>{{ $item->quantity }}</td><td>{{ number_format((float) ($item->product->unit_price ?? 0), 2) }}</td><td>{{ number_format((float) ($item->quantity * ($item->product->unit_price ?? 0)), 2) }}</td></tr>@endforeach</tbody></table></div>
    </div>

    <form method="POST" action="{{ route('purchase-orders.store', $purchaseRequest) }}">
        @csrf
        <div class="row g-3 mb-3">
            <div class="col-md-6">
                <label for="budget" class="form-label-zaza">Purchase Order Budget</label>
                <input id="budget" name="budget" type="number" step="0.01" min="0" class="form-control form-control-zaza" value="{{ old('budget', $estimatedBudget) }}" required>
            </div>
        </div>
        <div class="d-flex gap-2"><button type="submit" class="btn btn-zaza">Create Purchase Order</button><a href="{{ route('purchase-requests.show', $purchaseRequest) }}" class="btn btn-outline-secondary">Back to Request</a></div>
    </form>
</div>
@endsection
