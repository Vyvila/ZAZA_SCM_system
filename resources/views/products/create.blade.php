@extends('layouts.app')
@section('title', 'Add Product · ZAZA SCM')
@section('page_title', 'Add Product')
@section('content')<div class="section-title mb-3">Add Product</div>@if($errors->any())<div class="alert alert-danger"><ul class="mb-0">@foreach($errors->all() as $error)<li>{{ $error }}</li>@endforeach</ul></div>@endif<div class="card-clean p-4" style="max-width:720px"><form method="POST" action="{{ route('products.store') }}" enctype="multipart/form-data">@csrf @include('products._form')</form></div>@endsection
