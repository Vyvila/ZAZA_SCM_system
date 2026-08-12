@extends('layouts.app')

@section('title', 'Goods Receipts · ZAZA SCM')
@section('page_title', 'Goods Receipts')
@section('breadcrumb', 'Goods Receipts')

@section('content')
<div class="toolbar">
    <div>
        <div class="section-title">Goods Receipts</div>
        <div class="section-sub">Track received goods and inventory updates for confirmed purchase orders.</div>
    </div>
    @if($confirmedPurchaseOrders->isNotEmpty())
        <a href="{{ route('goods-receipts.create', $confirmedPurchaseOrders->first()) }}" class="btn btn-zaza"><i class="bi bi-plus-lg"></i> Create Goods Receipt</a>
    @else
        <button class="btn btn-zaza" disabled>No confirmed PO available</button>
    @endif
</div>

@if(session('success'))<div class="alert alert-success">{{ session('success') }}</div>@endif
@if($errors->has('purchase_order'))<div class="alert alert-danger">{{ $errors->first('purchase_order') }}</div>@endif

<div class="card-clean overflow-hidden">
    <div class="table-responsive">
        <table class="table table-hover align-middle mb-0">
            <thead class="table-light">
                <tr>
                    <th class="ps-3">Receipt ID</th>
                    <th>PO</th>
                    <th>PR</th>
                    <th>Received By</th>
                    <th>Date</th>
                    <th></th>
                </tr>
            </thead>
            <tbody>
                @forelse($goodsReceipts as $receipt)
                    <tr>
                        <td class="ps-3">#GR-{{ str_pad($receipt->receipt_id, 4, '0', STR_PAD_LEFT) }}</td>
                        <td>#PO-{{ str_pad($receipt->purchaseOrder->po_id ?? 0, 4, '0', STR_PAD_LEFT) }}</td>
                        <td>#PR-{{ str_pad($receipt->purchaseOrder->purchaseRequest->request_id ?? 0, 4, '0', STR_PAD_LEFT) }}</td>
                        <td>{{ $receipt->receiver->name ?? '—' }}</td>
                        <td>{{ $receipt->date->format('Y-m-d H:i') }}</td>
                        <td><a href="#" class="btn btn-sm btn-outline-secondary">View</a></td>
                    </tr>
                @empty
                    <tr><td colspan="6" class="text-center text-muted py-4">No goods receipts found.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>

@if($goodsReceipts->hasPages())<div class="mt-3">{{ $goodsReceipts->links() }}</div>@endif
@endsection
