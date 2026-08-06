@extends('layouts.app')

@section('title', 'Purchase Requests · ZAZA SCM')
@section('page_title', 'Purchase Requests')

@section('content')
@php($role = Auth::user()->role->role_name ?? '')
<div class="toolbar">
    <div>
        <div class="section-title">Purchase Requests</div>
        <div class="section-sub">Warehouse Staff create requests. Admin and Procurement &amp; Finance Officer can review or cancel pending requests.</div>
    </div>
    @if($role === 'Warehouse Staff')
        <a href="{{ route('purchase-requests.create') }}" class="btn btn-zaza"><i class="bi bi-plus-lg"></i> Create Purchase Request</a>
    @endif
</div>

@if(session('success'))<div class="alert alert-success">{{ session('success') }}</div>@endif
@if($errors->has('status'))<div class="alert alert-danger">{{ $errors->first('status') }}</div>@endif

<div class="card-clean p-3 mb-3">
    <form method="GET" action="{{ route('purchase-requests.index') }}" class="row g-2 align-items-end">
        <div class="col-sm-4">
            <label for="status" class="form-label-zaza">Status</label>
            <select id="status" name="status" class="form-select form-select-zaza">
                <option value="">All statuses</option>
                @foreach(['Pending', 'Reviewed', 'Converted', 'Cancelled'] as $status)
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
            <thead class="table-light"><tr><th class="ps-3">Request ID</th><th>Requested By</th><th>Request Date</th><th>Items</th><th>Status</th><th></th></tr></thead>
            <tbody>
                @forelse($purchaseRequests as $purchaseRequest)
                    <tr>
                        <td class="ps-3 fw-semibold">#PR-{{ str_pad($purchaseRequest->request_id, 4, '0', STR_PAD_LEFT) }}</td>
                        <td>{{ $purchaseRequest->requester->name ?? '—' }}</td>
                        <td>{{ $purchaseRequest->request_date->format('d M Y, H:i') }}</td>
                        <td>{{ $purchaseRequest->items_count }}</td>
                        <td><span class="badge {{ ['Pending' => 'text-bg-warning', 'Reviewed' => 'text-bg-primary', 'Converted' => 'text-bg-success', 'Cancelled' => 'text-bg-secondary'][$purchaseRequest->status] }}">{{ $purchaseRequest->status }}</span></td>
                        <td><a class="btn btn-sm btn-outline-secondary" href="{{ route('purchase-requests.show', $purchaseRequest) }}">View</a></td>
                    </tr>
                @empty
                    <tr><td colspan="6" class="text-center text-muted py-4">No purchase requests found.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>

@if($purchaseRequests->hasPages())<div class="mt-3">{{ $purchaseRequests->links() }}</div>@endif
@endsection
