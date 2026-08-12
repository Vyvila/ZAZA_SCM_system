@extends('layouts.app')

@section('title', 'Purchase Request · ZAZA SCM')
@section('page_title', 'Purchase Request')
@section('breadcrumb', 'Purchase Requests / #PR-' . str_pad($purchaseRequest->request_id, 4, '0', STR_PAD_LEFT))

@section('content')
@php($role = Auth::user()->role->role_name ?? '')
<div class="toolbar">
    <div><div class="section-title">#PR-{{ str_pad($purchaseRequest->request_id, 4, '0', STR_PAD_LEFT) }}</div><div class="section-sub">Purchase request details and requested product quantities.</div></div>
    <a href="{{ route('purchase-requests.index') }}" class="btn btn-outline-secondary">Back to Requests</a>
</div>

@if(session('success'))<div class="alert alert-success">{{ session('success') }}</div>@endif
@if($errors->has('status'))<div class="alert alert-danger">{{ $errors->first('status') }}</div>@endif

<div class="row g-3 mb-3">
    <div class="col-md-4"><div class="card-clean p-3"><div class="text-muted small">Requested by</div><div class="fw-semibold">{{ $purchaseRequest->requester->name ?? '—' }}</div></div></div>
    <div class="col-md-4"><div class="card-clean p-3"><div class="text-muted small">Request date</div><div class="fw-semibold">{{ $purchaseRequest->request_date->format('d M Y, H:i') }}</div></div></div>
    <div class="col-md-4"><div class="card-clean p-3"><div class="text-muted small">Status</div><div><span class="badge {{ ['Pending' => 'text-bg-warning', 'Reviewed' => 'text-bg-primary', 'Converted' => 'text-bg-success', 'Cancelled' => 'text-bg-secondary'][$purchaseRequest->status] }}">{{ $purchaseRequest->status }}</span></div></div></div>
</div>

<div class="card-clean overflow-hidden">
    <div class="table-responsive"><table class="table table-hover align-middle mb-0"><thead class="table-light"><tr><th class="ps-3">Product</th><th>Current Stock</th><th>Quantity Requested</th></tr></thead><tbody>@foreach($purchaseRequest->items as $item)<tr><td class="ps-3 fw-semibold">{{ $item->product->name ?? '—' }}</td><td>{{ $item->product->stock ?? '—' }}</td><td>{{ $item->quantity }}</td></tr>@endforeach</tbody></table></div>
</div>

@if($purchaseRequest->status === 'Pending' && in_array($role, ['Admin', 'Procurement & Finance Officer']))
    <div class="card-clean p-3 mt-3"><div class="fw-semibold mb-2">Review request</div><div class="d-flex gap-2"><form method="POST" action="{{ route('purchase-requests.status.update', $purchaseRequest) }}">@csrf @method('PATCH')<input type="hidden" name="status" value="Reviewed"><button class="btn btn-primary" type="submit">Mark as Reviewed</button></form><form method="POST" action="{{ route('purchase-requests.status.update', $purchaseRequest) }}">@csrf @method('PATCH')<input type="hidden" name="status" value="Cancelled"><button class="btn btn-outline-danger" type="submit">Cancel Request</button></form></div></div>
@endif

@if($purchaseRequest->status === 'Reviewed' && in_array($role, ['Admin', 'Procurement & Finance Officer']) && !$purchaseRequest->purchaseOrder)
    <div class="card-clean p-3 mt-3"><div class="fw-semibold mb-2">Purchase order</div><a href="{{ route('purchase-orders.create', $purchaseRequest) }}" class="btn btn-zaza">Convert to Purchase Order</a></div>
@endif

@if($purchaseRequest->purchaseOrder)
    <div class="card-clean p-3 mt-3"><div class="fw-semibold mb-2">Purchase order</div><a href="{{ route('purchase-orders.show', $purchaseRequest->purchaseOrder) }}" class="btn btn-outline-secondary">View Linked PO</a></div>
@endif

<div class="card-clean p-3 mt-3">
    <div class="fw-semibold mb-3">History</div>
    @if($purchaseRequest->auditLogs->isEmpty())
        <div class="text-muted">No history available.</div>
    @else
        <ul class="list-group list-group-flush">
            @foreach($purchaseRequest->auditLogs as $log)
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
