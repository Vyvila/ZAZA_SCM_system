@extends('layouts.app')

@section('title', 'Record Goods Receipt · ZAZA SCM')
@section('page_title', 'Record Goods Receipt')
@section('breadcrumb', 'Goods Receipts / Record')

@section('content')
<div class="section-title mb-1">Record Goods Receipt</div>
<div class="section-sub mb-4">Receive goods only after a supplier confirms the purchase order.</div>

@if($errors->any())
    <div class="alert alert-danger">
        <ul class="mb-0">
            @foreach($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
    </div>
@endif

<div class="card-clean p-4 mb-4">
    <div class="row g-3 mb-3">
        <div class="col-md-3"><div class="card-clean p-3"><div class="text-muted small">PO</div><div class="fw-semibold">#PO-{{ str_pad($purchaseOrder->po_id, 4, '0', STR_PAD_LEFT) }}</div></div></div>
        <div class="col-md-3"><div class="card-clean p-3"><div class="text-muted small">Status</div><div class="fw-semibold">{{ $purchaseOrder->status }}</div></div></div>
        <div class="col-md-3"><div class="card-clean p-3"><div class="text-muted small">Supplier</div><div class="fw-semibold">{{ $purchaseOrder->purchaseRequest->requester->name ?? '—' }}</div></div></div>
        <div class="col-md-3"><div class="card-clean p-3"><div class="text-muted small">Budget</div><div class="fw-semibold">{{ number_format((float) $purchaseOrder->budget, 2) }}</div></div></div>
    </div>

    <form method="POST" action="{{ route('goods-receipts.store', $purchaseOrder) }}">
        @csrf

        <div class="mb-3">
            <button type="button" class="btn btn-outline-primary" id="start-goods-receipt-scan">Scan Barcode</button>
            <div id="goods-receipt-scan-feedback" class="mt-2"></div>
            <div id="goods-receipt-scan-area" class="mt-3" style="display:none;">
                <div id="goods-receipt-qr-reader" style="width:100%;"></div>
                <button type="button" class="btn btn-outline-danger mt-2" id="stop-goods-receipt-scan">Stop Scan</button>
            </div>
        </div>
        <div class="card-clean overflow-hidden mb-4">
            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0">
                    <thead class="table-light">
                        <tr>
                            <th class="ps-3">Product</th>
                            <th>Qty Ordered</th>
                            <th>Qty Received</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($purchaseOrder->items as $item)
                            <tr data-product-id="{{ $item->product_id }}" data-barcode="{{ $item->product->barcode ?? '' }}">
                                <td class="ps-3 fw-semibold">{{ $item->product->name ?? '—' }}</td>
                                <td>{{ $item->quantity }}</td>
                                <td>
                                    <input type="hidden" name="items[{{ $loop->index }}][product_id]" value="{{ $item->product_id }}">
                                    <input name="items[{{ $loop->index }}][quantity]" type="number" min="1" max="{{ $item->quantity }}" value="{{ old('items.' . $loop->index . '.quantity', $item->quantity) }}" class="form-control form-control-zaza" required>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>

        <div class="d-flex gap-2">
            <button type="submit" class="btn btn-zaza">Record Receipt</button>
            <a href="{{ route('goods-receipts.index') }}" class="btn btn-outline-secondary">Back to Goods Receipts</a>
        </div>
    </form>
</div>
@endsection

@push('scripts')
<script>
    document.addEventListener('DOMContentLoaded', function () {
        window.ZazaBarcodeHelpers.startScanner(
            'start-goods-receipt-scan',
            'goods-receipt-qr-reader',
            'goods-receipt-scan-feedback',
            'goods-receipt-scan-area',
            'stop-goods-receipt-scan'
        );
    });
</script>
@endpush
