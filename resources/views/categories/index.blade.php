@extends('layouts.app')
@section('title','Categories · ZAZA SCM') @section('page_title','Categories')
@section('content')
@php($admin=(Auth::user()->role->role_name??'')==='Admin')
<div class="toolbar"><div><div class="section-title">Categories</div><div class="section-sub">Product category catalog.</div></div>@if($admin)<a class="btn btn-zaza" href="{{route('categories.create')}}">Add Category</a>@endif</div>
@if(session('success'))<div class="alert alert-success">{{session('success')}}</div>@endif @if($errors->has('category'))<div class="alert alert-danger">{{$errors->first('category')}}</div>@endif
<div class="card-clean"><table class="table table-hover mb-0"><thead class="table-light"><tr><th class="ps-3">Category Name</th><th>Products</th>@if($admin)<th></th>@endif</tr></thead><tbody>@forelse($categories as $category)<tr><td class="ps-3 fw-semibold">{{$category->category_name}}</td><td>{{$category->products_count}}</td>@if($admin)<td><a class="btn btn-sm btn-outline-secondary" href="{{route('categories.edit',$category)}}">Edit</a><form class="d-inline" method="POST" action="{{route('categories.destroy',$category)}}">@csrf @method('DELETE')<button class="btn btn-sm btn-outline-danger" onclick="return confirm('Delete this category?')">Delete</button></form></td>@endif</tr>@empty<tr><td colspan="3" class="text-center py-4 text-muted">No categories found.</td></tr>@endforelse</tbody></table></div>
@endsection
