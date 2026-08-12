@extends('layouts.app')

@section('title', 'Purchase Order · ZAZA SCM')
@section('page_title', 'Purchase Order')
@section('breadcrumb', 'Purchase Orders / #PO-' . str_pad($purchaseOrder->po_id, 4, '0', STR_PAD_LEFT))

@section('content')
<div class="toolbar">
    <div>
        <div class="section-title">#PO-{{ str_pad($purchaseOrder->po_id, 4, '0', STR_PAD_LEFT) }}</div>
        <div class="section-sub">Internal purchase order review and approval workflow.</div>
    </div>
    <a href="{{ route('purchase-orders.index') }}" class="btn btn-outline-secondary">Back to Purchase Orders</a>
</div>

@if(session('success'))<div class="alert alert-success">{{ session('success') }}</div>@endif
@if($errors->has('status'))<div class="alert alert-danger">{{ $errors->first('status') }}</div>@endif

<div class="row g-3 mb-3">
    <div class="col-md-3"><div class="card-clean p-3"><div class="text-muted small">Related PR</div><div class="fw-semibold">#PR-{{ str_pad($purchaseOrder->purchaseRequest->request_id ?? 0, 4, '0', STR_PAD_LEFT) }}</div></div></div>
    <div class="col-md-3"><div class="card-clean p-3"><div class="text-muted small">Budget</div><div class="fw-semibold">{{ number_format((float) $purchaseOrder->budget, 2) }}</div></div></div>
    <div class="col-md-3"><div class="card-clean p-3"><div class="text-muted small">Status</div><div><span class="badge {{ ['Draft' => 'text-bg-secondary', 'PendingApproval' => 'text-bg-warning', 'Approved' => 'text-bg-success', 'Rejected' => 'text-bg-danger'][$purchaseOrder->status] ?? 'text-bg-secondary' }}">{{ $purchaseOrder->status }}</span></div></div></div>
    <div class="col-md-3"><div class="card-clean p-3"><div class="text-muted small">Approver</div><div class="fw-semibold">{{ $purchaseOrder->approver->name ?? '—' }}</div></div></div>
</div>

<div class="card-clean overflow-hidden">
    <div class="table-responsive"><table class="table table-hover align-middle mb-0"><thead class="table-light"><tr><th class="ps-3">Product</th><th>Qty</th><th>Unit Price</th><th>Total</th></tr></thead><tbody>@foreach($purchaseOrder->items as $item)<tr><td class="ps-3 fw-semibold">{{ $item->product->name ?? '—' }}</td><td>{{ $item->quantity }}</td><td>{{ number_format((float) $item->price, 2) }}</td><td>{{ number_format((float) ($item->price * $item->quantity), 2) }}</td></tr>@endforeach</tbody></table></div>
</div>

@php($role = Auth::user()->role->role_name ?? '')

@if($purchaseOrder->status === 'Draft')
    <div class="card-clean p-3 mt-3"><form method="POST" action="{{ route('purchase-orders.submit', $purchaseOrder) }}">@csrf<button class="btn btn-primary" type="submit">Submit for Approval</button></form></div>
@endif

@if($purchaseOrder->status === 'PendingApproval')
    <div class="card-clean p-3 mt-3 d-flex gap-2">
        <form method="POST" action="{{ route('purchase-orders.approve', $purchaseOrder) }}">@csrf<button class="btn btn-success" type="submit">Approve</button></form>
        <form method="POST" action="{{ route('purchase-orders.reject', $purchaseOrder) }}">@csrf<button class="btn btn-outline-danger" type="submit">Reject</button></form>
    </div>
@endif

@if($purchaseOrder->status === 'Approved' && in_array($role, ['Admin', 'Procurement & Finance Officer']))
    <div class="card-clean p-3 mt-3"><form method="POST" action="{{ route('purchase-orders.send', $purchaseOrder) }}">@csrf<button class="btn btn-warning" type="submit">Send to Supplier</button></form></div>
@endif

@if($purchaseOrder->status === 'Sent' && $role === 'Supplier')
    <div class="card-clean p-3 mt-3 d-flex gap-2">
        <form method="POST" action="{{ route('purchase-orders.confirm', $purchaseOrder) }}">@csrf<button class="btn btn-success" type="submit">Confirm Order</button></form>
        <form method="POST" action="{{ route('purchase-orders.reject.supplier', $purchaseOrder) }}">@csrf<button class="btn btn-outline-danger" type="submit">Reject Order</button></form>
    </div>
@endif

@if($purchaseOrder->status === 'Confirmed' && in_array($role, ['Admin', 'Warehouse Staff', 'Procurement & Finance Officer']))
    <div class="card-clean p-3 mt-3"><a class="btn btn-primary" href="{{ route('goods-receipts.create', $purchaseOrder) }}">Receive Goods</a></div>
@endif

<div class="card-clean p-3 mt-3">
    <div class="fw-semibold mb-3">History</div>
    @if($purchaseOrder->auditLogs->isEmpty())
        <div class="text-muted">No history available.</div>
    @else
        <ul class="list-group list-group-flush">
            @foreach($purchaseOrder->auditLogs as $log)
                <li class="list-group-item d-flex justify-content-between align-items-start">
                    <div>
                        <div class="fw-semibold">{{ $log->action }}</div>
                        <div class="text-muted">By {{ $log->user->name ?? 'System' }}</div>
                    </div>
                    <div class="text-end text-muted small">
                        {{ $log->created_at->format('d M Y H:i') }}
                        @if($log->old_status || $log->new_status)
                            <div>{{ $log->old_status ?? '—' }} → {{ $log->new_status ?? '—' }}</div>
                        @endif
                    </div>
                </li>
            @endforeach
        </ul>
    @endif
</div>
@endsection
