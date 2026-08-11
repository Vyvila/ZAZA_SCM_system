@extends('layouts.app')

@section('title', 'Inventory · ZAZA SCM')
@section('page_title', 'Inventory')

@section('content')
<div class="toolbar">
    <div>
        <div class="section-title">Inventory</div>
        <div class="section-sub">Current product stock. Low stock is automatically flagged when stock is at or below the reorder point (BR08).</div>
    </div>
</div>

<div class="card-clean p-3 mb-3">
    <form class="row g-2 align-items-end" method="GET" action="{{ route('inventory.index') }}">
        <div class="col-md-4">
            <label for="search" class="form-label-zaza">Search by name</label>
            <input id="search" type="search" name="search" value="{{ request('search') }}" class="form-control form-control-zaza" placeholder="e.g. T-shirt">
        </div>
        <div class="col-md-3">
            <label for="category_id" class="form-label-zaza">Category</label>
            <select id="category_id" name="category_id" class="form-select form-select-zaza">
                <option value="">All categories</option>
                @foreach($categories as $category)
                    <option value="{{ $category->category_id }}" @selected((string) request('category_id') === (string) $category->category_id)>{{ $category->category_name }}</option>
                @endforeach
            </select>
        </div>
        <div class="col-md-3">
            <label for="supplier_id" class="form-label-zaza">Supplier</label>
            <select id="supplier_id" name="supplier_id" class="form-select form-select-zaza">
                <option value="">All suppliers</option>
                @foreach($suppliers as $supplier)
                    <option value="{{ $supplier->supplier_id }}" @selected((string) request('supplier_id') === (string) $supplier->supplier_id)>{{ $supplier->company_name }}</option>
                @endforeach
            </select>
        </div>
        <div class="col-md-2"><button class="btn btn-outline-secondary w-100" type="submit">Filter</button></div>
    </form>
</div>

<div class="card-clean overflow-hidden">
    <div class="table-responsive">
        <table class="table table-hover align-middle mb-0">
            <thead class="table-light"><tr><th class="ps-3">Product</th><th>Category</th><th>Default Supplier</th><th>Current Stock</th><th>Max Capacity</th><th>Reorder Point</th><th>Unit Price</th><th>Status</th></tr></thead>
            <tbody>
                @forelse($products as $product)
                    @php($isLowStock = $product->stock <= $product->reorder_point)
                    @php($isOverstock = $product->max_stock_capacity !== null && $product->stock > $product->max_stock_capacity)
                    <tr class="{{ $isLowStock || $isOverstock ? 'table-warning' : '' }}">
                        <td class="ps-3 fw-semibold">{{ $product->name }}</td>
                        <td>{{ $product->category->category_name ?? '—' }}</td>
                        <td>{{ $product->supplier->company_name ?? '—' }}</td>
                        <td><span class="badge {{ $isOverstock ? 'text-bg-warning' : ($isLowStock ? 'text-bg-danger' : 'text-bg-success') }}">{{ $product->stock }}</span>@if($isOverstock) <span class="small text-warning ms-1">Overstock</span>@elseif($isLowStock) <span class="small text-danger ms-1">Low stock</span>@endif</td>
                        <td>{{ $product->max_stock_capacity ?? '—' }}</td>
                        <td>{{ $product->reorder_point }}</td>
                        <td>{{ number_format((float) $product->unit_price, 2) }}</td>
                        <td><span class="badge {{ $product->status === 'Active' ? 'text-bg-success' : 'text-bg-secondary' }}">{{ $product->status }}</span></td>
                    </tr>
                @empty
                    <tr><td colspan="8" class="text-center text-muted py-4">No products found.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>

@if($products->hasPages())<div class="mt-3">{{ $products->links() }}</div>@endif
@endsection
