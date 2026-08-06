@extends('layouts.app')
@section('title', 'Edit Supplier · ZAZA SCM')
@section('page_title', 'Edit Supplier')
@section('content')<div class="section-title mb-3">Edit Supplier</div>@if($errors->any())<div class="alert alert-danger"><ul class="mb-0">@foreach($errors->all() as $error)<li>{{ $error }}</li>@endforeach</ul></div>@endif<div class="card-clean p-4" style="max-width:720px"><form method="POST" action="{{ route('suppliers.update', $supplier) }}">@csrf @method('PUT') @include('suppliers._form')</form></div>@endsection
