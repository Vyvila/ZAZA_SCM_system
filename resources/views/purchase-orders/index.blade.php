@extends('layouts.app')

@section('title', 'Purchase Orders · ZAZA SCM')
@section('page_title', 'Purchase Orders')

@section('content')
<div class="toolbar">
    <div>
        <div class="section-title">Purchase Orders</div>
        <div class="section-sub">Track PO status from Draft through internal approval.</div>
    </div>
</div>

@if(session('success'))<div class="alert alert-success">{{ session('success') }}</div>@endif
@if($errors->has('status'))<div class="alert alert-danger">{{ $errors->first('status') }}</div>@endif

<div class="card-clean p-3 mb-3">
    <form method="GET" action="{{ route('purchase-orders.index') }}" class="row g-2 align-items-end">
        <div class="col-sm-4">
            <label for="status" class="form-label-zaza">Status</label>
            <select id="status" name="status" class="form-select form-select-zaza">
                <option value="">All statuses</option>
                @foreach(['Draft', 'PendingApproval', 'Approved', 'Sent', 'Confirmed', 'Rejected', 'RejectedBySupplier', 'Completed'] as $status)
                    <option value="{{ $status }}" @selected(request('status') === $status)>{{ $status }}</option>
                @endforeach
            </select>
        </div>
        <div class="col-sm-2"><button class="btn btn-outline-secondary w-100" type="submit">Filter</button></div>
    </form>
</div>

<div class="card-clean overflow-hidden">
    <div class="table-responsive">
        <table class="table table-hover align-middle mb-0">
            <thead class="table-light"><tr><th class="ps-3">PO ID</th><th>PR ID</th><th>Requested By</th><th>Budget</th><th>Status</th><th>Approver</th><th></th></tr></thead>
            <tbody>
                @forelse($purchaseOrders as $purchaseOrder)
                    <tr>
                        <td class="ps-3 fw-semibold">#PO-{{ str_pad($purchaseOrder->po_id, 4, '0', STR_PAD_LEFT) }}</td>
                        <td>#PR-{{ str_pad($purchaseOrder->purchaseRequest->request_id ?? 0, 4, '0', STR_PAD_LEFT) }}</td>
                        <td>{{ $purchaseOrder->purchaseRequest->requester->name ?? '—' }}</td>
                        <td>{{ number_format((float) $purchaseOrder->budget, 2) }}</td>
                        <td><span class="badge {{ ['Draft' => 'text-bg-secondary', 'PendingApproval' => 'text-bg-warning', 'Approved' => 'text-bg-success', 'Rejected' => 'text-bg-danger'][$purchaseOrder->status] ?? 'text-bg-secondary' }}">{{ $purchaseOrder->status }}</span></td>
                        <td>{{ $purchaseOrder->approver->name ?? '—' }}</td>
                        <td><a class="btn btn-sm btn-outline-secondary" href="{{ route('purchase-orders.show', $purchaseOrder) }}">View</a></td>
                    </tr>
                @empty
                    <tr><td colspan="7" class="text-center text-muted py-4">No purchase orders found.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>

@if($purchaseOrders->hasPages())<div class="mt-3">{{ $purchaseOrders->links() }}</div>@endif
@endsection
