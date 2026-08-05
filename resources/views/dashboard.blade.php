@extends('layouts.app')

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
            </div>
        </div>
    </div>
</div>
@endsection
