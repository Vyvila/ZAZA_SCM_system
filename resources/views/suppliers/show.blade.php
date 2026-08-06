@extends('layouts.app')
@section('title', 'Supplier · ZAZA SCM')
@section('page_title', 'Supplier Details')
@section('content')
<div class="toolbar"><div><div class="section-title">{{ $supplier->company_name }}</div><div class="section-sub">Supplier profile and login account details.</div></div><a class="btn btn-outline-secondary" href="{{ route('suppliers.index') }}">Back to Suppliers</a></div>
@if(session('supplier_credentials'))<div class="alert alert-warning"><strong>Supplier account created — share these credentials securely now:</strong><br>Email: <code>{{ session('supplier_credentials.email') }}</code><br>Temporary password: <code>{{ session('supplier_credentials.password') }}</code><br><small>No email was sent (BR09).</small></div>@endif
<div class="card-clean p-4" style="max-width:720px"><dl class="row mb-0"><dt class="col-sm-4">Company</dt><dd class="col-sm-8">{{ $supplier->company_name }}</dd><dt class="col-sm-4">Phone</dt><dd class="col-sm-8">{{ $supplier->phone }}</dd><dt class="col-sm-4">Login Email</dt><dd class="col-sm-8">{{ $supplier->email }}</dd></dl></div>
@endsection
