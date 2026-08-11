@extends('layouts.app')

@section('title', 'Product Detail · ZAZA SCM')
@section('page_title', 'Product Detail')

@section('content')
<div class="card-clean p-4">
    <div class="row g-4">
        <div class="col-md-4">
            <div class="border rounded p-3 text-center">
                @if($product->image_url)
                    <img src="{{ $product->image_url }}" alt="{{ $product->name }}" class="img-fluid rounded mb-3" style="max-height:300px; width:auto;">
                @else
                    <div class="rounded bg-light border d-flex align-items-center justify-content-center" style="min-height:300px;">
                        <span class="text-muted">No image available</span>
                    </div>
                @endif
                <h4 class="mt-3">{{ $product->name }}</h4>
                <div class="text-muted">{{ $product->category->category_name ?? '—' }}</div>
                <div class="mt-2"><span class="badge {{ $product->status === 'Active' ? 'text-bg-success' : 'text-bg-secondary' }}">{{ $product->status }}</span></div>
            </div>
        </div>
        <div class="col-md-8">
            <div class="card shadow-sm">
                <div class="card-body">
                    <h5 class="card-title">Product information</h5>
                    <div class="row g-3">
                        <div class="col-12"><strong>Supplier:</strong> {{ $product->supplier->company_name ?? '—' }}</div>
                        <div class="col-md-6"><strong>Stock:</strong> {{ $product->stock }}</div>
                        <div class="col-md-6"><strong>Reorder Point:</strong> {{ $product->reorder_point }}</div>
                        <div class="col-md-6"><strong>Max Stock Capacity:</strong> {{ $product->max_stock_capacity ?? '—' }}</div>
                        <div class="col-md-6"><strong>Unit Price:</strong> {{ number_format((float) $product->unit_price, 2) }}</div>
                    <div class="col-md-6"><strong>Barcode:</strong> {{ $product->barcode ?? '—' }}</div>
                    </div>
                    @if($product->barcode)
                        <div class="row g-3 mt-3">
                            <div class="col-12">
                                <div class="border rounded p-3 text-center">
                                    <div class="text-muted small mb-2">QR Code</div>
                                    <div id="product-qr"></div>
                                    <div class="mt-2 text-break">{{ $product->barcode }}</div>
                                </div>
                            </div>
                        </div>
                    @endif
                    <div class="mt-4">
                        <a href="{{ route('products.index') }}" class="btn btn-outline-secondary">Back to Products</a>
                        @if((Auth::user()->role->role_name ?? '') === 'Admin')
                            <a href="{{ route('products.edit', $product) }}" class="btn btn-zaza">Edit Product</a>
                        @endif
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
    document.addEventListener('DOMContentLoaded', function () {
        const target = document.getElementById('product-qr');
        if (!target) {
            return;
        }
        const barcode = '{{ $product->barcode }}';
        if (!barcode) {
            return;
        }
        new QRCode(target, {
            text: barcode,
            width: 200,
            height: 200,
        });
    });
</script>
@endpush
