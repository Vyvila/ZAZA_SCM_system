@extends('layouts.app')

@section('title', 'Create Shipment · ZAZA SCM')
@section('page_title', 'Create Shipment')
@section('breadcrumb', 'Shipments / Create')

@section('content')
<div class="section-title mb-1">Create Shipment</div>
<div class="section-sub mb-4">The system checks available stock before allowing a shipment to proceed.</div>

@if($errors->any())
    <div class="alert alert-danger">
        <ul class="mb-0">
            @foreach($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
    </div>
@endif

<div class="card-clean p-4 mb-4" style="max-width: 760px;">
    <form method="POST" action="{{ route('shipments.store') }}">
        @csrf

        <div class="mb-3">
            <button type="button" class="btn btn-outline-primary" id="start-shipment-scan">Scan Barcode</button>
            <div id="shipment-scan-feedback" class="mt-2"></div>
            <div id="shipment-scan-area" class="mt-3" style="display:none;">
                <div id="shipment-qr-reader" style="width:100%;"></div>
                <button type="button" class="btn btn-outline-danger mt-2" id="stop-shipment-scan">Stop Scan</button>
            </div>
        </div>
        <label class="form-label-zaza">Products to ship</label>
        <table class="table table-hover align-middle mb-3">
            <thead class="table-light">
                <tr>
                    <th class="ps-3">Product</th>
                    <th>Current Stock</th>
                    <th>Quantity</th>
                </tr>
            </thead>
            <tbody>
                @foreach($products as $product)
                    <tr data-product-id="{{ $product->product_id }}" data-barcode="{{ $product->barcode ?? '' }}">
                        <td class="ps-3 fw-semibold">{{ $product->name }}</td>
                        <td>{{ $product->stock }}</td>
                        <td>
                            <input type="hidden" name="items[{{ $loop->index }}][product_id]" value="{{ $product->product_id }}">
                            <input name="items[{{ $loop->index }}][quantity]" type="number" min="1" max="{{ $product->stock }}" value="{{ old('items.' . $loop->index . '.quantity', 1) }}" class="form-control form-control-zaza" required>
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>

        @if($products->isEmpty())
            <div class="alert alert-info">No active products are available for shipment.</div>
        @endif

        <div class="alert alert-warning">
            <i class="bi bi-exclamation-triangle"></i>
            <span>If the requested quantity exceeds available stock, the shipment is rejected and inventory stays unchanged.</span>
        </div>

        <div class="d-flex gap-2">
            <button type="submit" class="btn btn-zaza">Confirm Shipment</button>
            <a href="{{ route('shipments.index') }}" class="btn btn-outline-secondary">Cancel</a>
        </div>
    </form>
</div>
@endsection

@push('scripts')
<script>
    document.addEventListener('DOMContentLoaded', function () {
        window.ZazaBarcodeHelpers.startScanner(
            'start-shipment-scan',
            'shipment-qr-reader',
            'shipment-scan-feedback',
            'shipment-scan-area',
            'stop-shipment-scan'
        );
    });
</script>
@endpush
