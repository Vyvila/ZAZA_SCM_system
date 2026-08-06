@extends('layouts.app')
@section('title', 'Suppliers · ZAZA SCM')
@section('page_title', 'Suppliers')
@section('content')
@php($isAdmin = (Auth::user()->role->role_name ?? '') === 'Admin')
<div class="toolbar"><div><div class="section-title">Suppliers</div><div class="section-sub">Each supplier profile is linked to a Supplier login account.</div></div>@if($isAdmin)<a class="btn btn-zaza" href="{{ route('suppliers.create') }}"><i class="bi bi-plus-lg"></i> Add Supplier</a>@endif</div>
@if(session('success'))<div class="alert alert-success">{{ session('success') }}</div>@endif @if($errors->has('supplier'))<div class="alert alert-danger">{{ $errors->first('supplier') }}</div>@endif
<div class="card-clean overflow-hidden"><div class="table-responsive"><table class="table table-hover align-middle mb-0"><thead class="table-light"><tr><th class="ps-3">Company</th><th>Phone</th><th>Login Email</th><th>Products</th><th></th></tr></thead><tbody>@forelse($suppliers as $supplier)<tr><td class="ps-3 fw-semibold">{{ $supplier->company_name }}</td><td>{{ $supplier->phone }}</td><td>{{ $supplier->email }}</td><td>{{ $supplier->products_count }}</td><td class="text-nowrap"><a class="btn btn-sm btn-outline-secondary" href="{{ route('suppliers.show', $supplier) }}">View</a>@if($isAdmin) <a class="btn btn-sm btn-outline-secondary" href="{{ route('suppliers.edit', $supplier) }}">Edit</a><form class="d-inline" method="POST" action="{{ route('suppliers.destroy', $supplier) }}">@csrf @method('DELETE')<button class="btn btn-sm btn-outline-danger" onclick="return confirm('Delete this supplier profile?')">Delete</button></form>@endif</td></tr>@empty<tr><td colspan="5" class="text-center text-muted py-4">No suppliers found.</td></tr>@endforelse</tbody></table></div></div>
@endsection
