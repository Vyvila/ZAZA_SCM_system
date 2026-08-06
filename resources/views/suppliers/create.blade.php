@extends('layouts.app')
@section('title', 'Add Supplier · ZAZA SCM')
@section('page_title', 'Add Supplier')
@section('content')<div class="section-title mb-1">Add Supplier</div><div class="section-sub mb-3">A Supplier login account is created with a temporary password. No email is sent (BR09).</div>@if($errors->any())<div class="alert alert-danger"><ul class="mb-0">@foreach($errors->all() as $error)<li>{{ $error }}</li>@endforeach</ul></div>@endif<div class="card-clean p-4" style="max-width:720px"><form method="POST" action="{{ route('suppliers.store') }}">@csrf @include('suppliers._form')</form></div>@endsection
