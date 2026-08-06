@extends('layouts.app')

@section('title', 'Create Purchase Request · ZAZA SCM')
@section('page_title', 'Create Purchase Request')
@section('breadcrumb', 'Purchase Requests / Create')

@section('content')
<div class="section-title mb-1">Create Purchase Request</div>
<div class="section-sub mb-4">The requester is automatically set to your Warehouse Staff account (BR02).</div>

@if($errors->any())
    <div class="alert alert-danger"><ul class="mb-0">@foreach($errors->all() as $error)<li>{{ $error }}</li>@endforeach</ul></div>
@endif

<div class="card-clean p-4" style="max-width: 820px;">
    <form method="POST" action="{{ route('purchase-requests.store') }}" id="purchase-request-form">
        @csrf
        <label class="form-label-zaza">Products to purchase</label>
        <div class="table-responsive">
            <table class="table table-bordered align-middle" id="pr-items-table">
                <thead class="table-light"><tr><th>Product</th><th style="width: 160px;">Quantity</th><th style="width: 64px;"></th></tr></thead>
                <tbody id="pr-items">
                    @php($oldItems = old('items', [['product_id' => '', 'quantity' => 1]]))
                    @foreach($oldItems as $index => $item)
                        <tr>
                            <td><select name="items[{{ $index }}][product_id]" class="form-select form-select-zaza" required><option value="">Select a product</option>@foreach($products as $product)<option value="{{ $product->product_id }}" @selected((string) ($item['product_id'] ?? '') === (string) $product->product_id)>{{ $product->name }} (Stock: {{ $product->stock }})</option>@endforeach</select></td>
                            <td><input type="number" name="items[{{ $index }}][quantity]" class="form-control form-control-zaza" value="{{ $item['quantity'] ?? 1 }}" min="1" required></td>
                            <td class="text-center"><button type="button" class="btn btn-sm btn-outline-danger remove-item" aria-label="Remove product"><i class="bi bi-x-lg"></i></button></td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
        <button type="button" class="btn btn-outline-secondary btn-sm mb-4" id="add-item"><i class="bi bi-plus-lg"></i> Add product</button>
        <div class="d-flex gap-2"><button type="submit" class="btn btn-zaza">Submit Request</button><a href="{{ route('purchase-requests.index') }}" class="btn btn-outline-secondary">Cancel</a></div>
    </form>
</div>

<template id="pr-item-template"><tr><td><select class="form-select form-select-zaza product-select" required><option value="">Select a product</option>@foreach($products as $product)<option value="{{ $product->product_id }}">{{ $product->name }} (Stock: {{ $product->stock }})</option>@endforeach</select></td><td><input type="number" class="form-control form-control-zaza quantity-input" value="1" min="1" required></td><td class="text-center"><button type="button" class="btn btn-sm btn-outline-danger remove-item" aria-label="Remove product"><i class="bi bi-x-lg"></i></button></td></tr></template>
<script>
    const itemsBody = document.getElementById('pr-items');
    const template = document.getElementById('pr-item-template');
    const renumberItems = () => itemsBody.querySelectorAll('tr').forEach((row, index) => {
        row.querySelector('select').name = `items[${index}][product_id]`;
        row.querySelector('input').name = `items[${index}][quantity]`;
    });
    document.getElementById('add-item').addEventListener('click', () => { itemsBody.insertAdjacentHTML('beforeend', template.innerHTML); renumberItems(); });
    itemsBody.addEventListener('click', (event) => { if (event.target.closest('.remove-item') && itemsBody.querySelectorAll('tr').length > 1) { event.target.closest('tr').remove(); renumberItems(); } });
</script>
@endsection
