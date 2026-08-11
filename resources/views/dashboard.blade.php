@extends('layouts.app')

@section('page_title', 'Dashboard')

@section('content')
<div class="row">
    <div class="col-md-12">
        <div class="card shadow-sm">
            <div class="card-header bg-success text-white">
                <h4 class="mb-0">Dashboard</h4>
            </div>
            <div class="card-body">
                <h5 class="card-title">Welcome, {{ Auth::user()->name }}!</h5>
                <p class="card-text">You are logged in as: <strong>{{ Auth::user()->role->role_name ?? 'N/A' }}</strong></p>
                <hr>
                
                <h6>Available Modules based on your role:</h6>
                <ul>
                    @if(Auth::user()->role->role_name === 'Admin')
                        <li>Admin Module: Full Access to Users and Roles</li>
                        <li><a href="{{ url('/admin/test') }}">Test Admin Route</a></li>
                    @endif
                    
                    @if(Auth::user()->role->role_name === 'Warehouse Staff')
                        <li>Inventory View, Create Purchase Requests, Receive Goods, Shipments</li>
                        <li><a href="{{ url('/warehouse/test') }}">Test Warehouse Route</a></li>
                    @endif
                    
                    @if(Auth::user()->role->role_name === 'Procurement & Finance Officer')
                        <li>Approve Purchase Orders, Budget Control</li>
                    @endif
                    
                    @if(Auth::user()->role->role_name === 'Supplier')
                        <li>Confirm/Reject Purchase Orders</li>
                    @endif
                </ul>

                @if($lowStockProducts->isNotEmpty() || $overstockProducts->isNotEmpty())
                    <hr>
                    <div class="row g-3">
                        @if($lowStockProducts->isNotEmpty())
                            <div class="col-md-6">
                                <div class="d-flex justify-content-between align-items-center mb-2">
                                    <h6 class="mb-0">Low Stock Alert</h6>
                                    <a href="{{ route('inventory.index') }}">View inventory</a>
                                </div>
                                <div class="table-responsive"><table class="table table-sm align-middle mb-0"><thead><tr><th>Product</th><th>Current Stock</th><th>Reorder Point</th></tr></thead><tbody>@foreach($lowStockProducts as $product)<tr class="table-warning"><td>{{ $product->name }}</td><td><span class="badge text-bg-danger">{{ $product->stock }}</span></td><td>{{ $product->reorder_point }}</td></tr>@endforeach</tbody></table></div>
                            </div>
                        @endif
                        @if($overstockProducts->isNotEmpty())
                            <div class="col-md-6">
                                <div class="d-flex justify-content-between align-items-center mb-2">
                                    <h6 class="mb-0">Overstock Alert</h6>
                                    <a href="{{ route('inventory.index') }}">View inventory</a>
                                </div>
                                <div class="table-responsive"><table class="table table-sm align-middle mb-0"><thead><tr><th>Product</th><th>Current Stock</th><th>Max Capacity</th></tr></thead><tbody>@foreach($overstockProducts as $product)<tr class="table-warning"><td>{{ $product->name }}</td><td><span class="badge text-bg-warning">{{ $product->stock }}</span></td><td>{{ $product->max_stock_capacity }}</td></tr>@endforeach</tbody></table></div>
                            </div>
                        @endif
                    </div>
                @endif
            </div>
        </div>
    </div>
</div>
@endsection
