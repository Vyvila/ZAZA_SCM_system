@extends('layouts.app')
@section('title', 'Products · ZAZA SCM')
@section('page_title', 'Products')
@section('content')
@php($isAdmin = (Auth::user()->role->role_name ?? '') === 'Admin')
<div class="toolbar"><div><div class="section-title">Products</div><div class="section-sub">Stock is never allowed below zero (BR01).</div></div>@if($isAdmin)<a href="{{ route('products.create') }}" class="btn btn-zaza"><i class="bi bi-plus-lg"></i> Add Product</a>@endif</div>
@if(session('success'))<div class="alert alert-success">{{ session('success') }}</div>@endif
<div class="card-clean overflow-hidden"><div class="table-responsive"><table class="table table-hover align-middle mb-0"><thead class="table-light"><tr><th class="ps-3">Product</th><th>Category</th><th>Default Supplier</th><th>Stock</th><th>Reorder Point</th><th>Unit Price</th><th>Status</th>@if($isAdmin)<th></th>@endif</tr></thead><tbody>@forelse($products as $product)<tr><td class="ps-3 fw-semibold">{{ $product->name }}</td><td>{{ $product->category->category_name ?? '—' }}</td><td>{{ $product->supplier->company_name ?? '—' }}</td><td>{{ $product->stock }}</td><td>{{ $product->reorder_point }}</td><td>{{ number_format((float) $product->unit_price, 2) }}</td><td><span class="badge {{ $product->status === 'Active' ? 'text-bg-success' : 'text-bg-secondary' }}">{{ $product->status }}</span></td>@if($isAdmin)<td class="text-nowrap"><a class="btn btn-sm btn-outline-secondary" href="{{ route('products.edit', $product) }}">Edit</a><form class="d-inline" method="POST" action="{{ route('products.destroy', $product) }}">@csrf @method('DELETE')<button class="btn btn-sm btn-outline-danger" onclick="return confirm('Delete this product?')">Delete</button></form></td>@endif</tr>@empty<tr><td colspan="{{ $isAdmin ? 8 : 7 }}" class="text-center text-muted py-4">No products found.</td></tr>@endforelse</tbody></table></div></div>
@if($products->hasPages())<div class="mt-3">{{ $products->links() }}</div>@endif
@endsection
