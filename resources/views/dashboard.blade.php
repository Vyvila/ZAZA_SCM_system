@extends('layouts.app')

@section('page_title', 'Dashboard')

@section('content')
{{-- ── Profile / Member Card ─────────────────────────────────────────── --}}
@php
    $user     = Auth::user();
    $roleName = $user->role->role_name ?? 'N/A';
    $initials = strtoupper(substr($user->name, 0, 1) . (str_contains($user->name, ' ') ? substr(strrchr($user->name, ' '), 1, 1) : ''));

    $roleColor = match($roleName) {
        'Admin'                        => ['bg' => '#6366f1', 'light' => '#eef2ff', 'text' => '#4338ca'],
        'Warehouse Staff'              => ['bg' => '#0ea5e9', 'light' => '#e0f2fe', 'text' => '#0369a1'],
        'Procurement & Finance Officer'=> ['bg' => '#f59e0b', 'light' => '#fef3c7', 'text' => '#92400e'],
        'Supplier'                     => ['bg' => '#10b981', 'light' => '#d1fae5', 'text' => '#065f46'],
        default                        => ['bg' => '#6b7280', 'light' => '#f3f4f6', 'text' => '#374151'],
    };

    $moduleMap = [
        'Admin' => [
            ['icon' => 'bi-people-fill',           'label' => 'User Management'],
            ['icon' => 'bi-box-seam',               'label' => 'Products & Categories'],
            ['icon' => 'bi-truck',                  'label' => 'Suppliers'],
            ['icon' => 'bi-file-earmark-text',      'label' => 'Purchase Orders'],
            ['icon' => 'bi-wallet2',                'label' => 'Budgets'],
            ['icon' => 'bi-box-arrow-in-down',      'label' => 'Goods Receipts'],
            ['icon' => 'bi-box-arrow-up-right',     'label' => 'Shipments'],
            ['icon' => 'bi-file-earmark-bar-graph', 'label' => 'Reports'],
        ],
        'Warehouse Staff' => [
            ['icon' => 'bi-box-seam',               'label' => 'Inventory View'],
            ['icon' => 'bi-file-earmark-plus',      'label' => 'Purchase Requests'],
            ['icon' => 'bi-box-arrow-in-down',      'label' => 'Goods Receipts'],
            ['icon' => 'bi-box-arrow-up-right',     'label' => 'Shipments'],
            ['icon' => 'bi-file-earmark-bar-graph', 'label' => 'Reports'],
        ],
        'Procurement & Finance Officer' => [
            ['icon' => 'bi-file-earmark-plus',      'label' => 'Purchase Requests'],
            ['icon' => 'bi-file-earmark-text',      'label' => 'Purchase Orders'],
            ['icon' => 'bi-wallet2',                'label' => 'Budget Control'],
            ['icon' => 'bi-file-earmark-bar-graph', 'label' => 'Reports'],
        ],
        'Supplier' => [
            ['icon' => 'bi-file-earmark-check',    'label' => 'Confirm / Reject POs'],
        ],
    ];
    $modules = $moduleMap[$roleName] ?? [];
@endphp

<div class="row mb-4 g-3">
    {{-- Left: Avatar + Name --}}
    <div class="col-md-3">
        <div class="card h-100 border-0 shadow-sm text-center"
             style="background: linear-gradient(145deg, {{ $roleColor['bg'] }}, {{ $roleColor['bg'] }}cc);">
            <div class="card-body d-flex flex-column align-items-center justify-content-center py-4">
                <div style="width:80px; height:80px; border-radius:50%; background:rgba(255,255,255,0.25);
                            display:flex; align-items:center; justify-content:center;
                            font-size:2rem; font-weight:700; color:#fff; letter-spacing:1px;
                            border: 3px solid rgba(255,255,255,0.5); margin-bottom:1rem;">
                    {{ $initials }}
                </div>
                <h5 class="fw-bold mb-1 text-white">{{ $user->name }}</h5>
                <span class="badge" style="background:rgba(255,255,255,0.25); color:#fff; font-size:0.75rem; letter-spacing:0.05em;">
                    {{ $roleName }}
                </span>
            </div>
        </div>
    </div>

    {{-- Right: Info Fields --}}
    <div class="col-md-9">
        <div class="card h-100 border-0 shadow-sm">
            <div class="card-body">
                <div class="d-flex justify-content-between align-items-center mb-3">
                    <h6 class="fw-semibold mb-0" style="color:#374151;">
                        <i class="bi bi-person-circle me-2" style="color:{{ $roleColor['bg'] }};"></i>Member Profile
                    </h6>
                    <span class="badge"
                          style="background:{{ $roleColor['light'] }}; color:{{ $roleColor['text'] }}; border:1px solid {{ $roleColor['bg'] }}33; font-size:0.72rem;">
                        <i class="bi bi-circle-fill me-1" style="font-size:0.45rem;"></i>
                        {{ $user->status ?? 'Active' }}
                    </span>
                </div>

                {{-- Fields grid --}}
                <div class="row g-3 mb-3">
                    <div class="col-sm-6">
                        <div class="p-3 rounded-3" style="background:#f8faff; border:1px solid #e8ecff;">
                            <div class="text-muted" style="font-size:0.7rem; text-transform:uppercase; letter-spacing:0.07em; margin-bottom:3px;">Full Name</div>
                            <div class="fw-semibold" style="font-size:0.92rem; color:#1e293b;">
                                <i class="bi bi-person me-1" style="color:{{ $roleColor['bg'] }};"></i>{{ $user->name }}
                            </div>
                        </div>
                    </div>
                    <div class="col-sm-6">
                        <div class="p-3 rounded-3" style="background:#f8faff; border:1px solid #e8ecff;">
                            <div class="text-muted" style="font-size:0.7rem; text-transform:uppercase; letter-spacing:0.07em; margin-bottom:3px;">Email</div>
                            <div class="fw-semibold" style="font-size:0.92rem; color:#1e293b;">
                                <i class="bi bi-envelope me-1" style="color:{{ $roleColor['bg'] }};"></i>{{ $user->email }}
                            </div>
                        </div>
                    </div>
                    <div class="col-sm-6">
                        <div class="p-3 rounded-3" style="background:#f8faff; border:1px solid #e8ecff;">
                            <div class="text-muted" style="font-size:0.7rem; text-transform:uppercase; letter-spacing:0.07em; margin-bottom:3px;">Role</div>
                            <div class="fw-semibold" style="font-size:0.92rem; color:#1e293b;">
                                <i class="bi bi-shield-check me-1" style="color:{{ $roleColor['bg'] }};"></i>{{ $roleName }}
                            </div>
                        </div>
                    </div>
                    <div class="col-sm-6">
                        <div class="p-3 rounded-3" style="background:#f8faff; border:1px solid #e8ecff;">
                            <div class="text-muted" style="font-size:0.7rem; text-transform:uppercase; letter-spacing:0.07em; margin-bottom:3px;">Member Since</div>
                            <div class="fw-semibold" style="font-size:0.92rem; color:#1e293b;">
                                <i class="bi bi-calendar3 me-1" style="color:{{ $roleColor['bg'] }};"></i>{{ $user->created_at?->format('d M Y') ?? '—' }}
                            </div>
                        </div>
                    </div>
                </div>

                {{-- Module Access --}}
                <div>
                    <div class="text-muted mb-2" style="font-size:0.72rem; text-transform:uppercase; letter-spacing:0.07em;">
                        <i class="bi bi-grid-3x3-gap me-1"></i>Module Access
                    </div>
                    <div class="d-flex flex-wrap gap-2">
                        @foreach($modules as $mod)
                            <span class="badge d-flex align-items-center gap-1 px-2 py-2"
                                  style="background:{{ $roleColor['light'] }}; color:{{ $roleColor['text'] }};
                                         border:1px solid {{ $roleColor['bg'] }}33; font-size:0.75rem; font-weight:500;">
                                <i class="bi {{ $mod['icon'] }}"></i>{{ $mod['label'] }}
                            </span>
                        @endforeach
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

{{-- Demand Forecasting Widget (Admin + Warehouse Staff only) --}}
@if(!empty($canViewForecast))
    @include('dashboard.partials.demand-forecast')
@endif

{{-- Low / Overstock Alerts --}}
@if($lowStockProducts->isNotEmpty() || $overstockProducts->isNotEmpty())
    <div class="row g-3 mb-4">
        @if($lowStockProducts->isNotEmpty())
            <div class="col-md-6">
                <div class="card border-0 shadow-sm h-100">
                    <div class="card-header d-flex justify-content-between align-items-center"
                         style="background:#fff7f7; border-bottom:1px solid #fecaca;">
                        <h6 class="mb-0 fw-semibold" style="color:#dc2626;">
                            <i class="bi bi-exclamation-triangle-fill me-2"></i>Low Stock Alert
                        </h6>
                        <a href="{{ route('inventory.index') }}" class="btn btn-sm"
                           style="font-size:0.75rem; background:#fef2f2; color:#dc2626; border:1px solid #fecaca;">View All</a>
                    </div>
                    <div class="table-responsive">
                        <table class="table table-sm align-middle mb-0">
                            <thead style="background:#fef2f2; font-size:0.75rem; color:#6b7280; text-transform:uppercase;">
                                <tr><th class="ps-3">Product</th><th class="text-center">Stock</th><th class="text-center">Reorder Point</th></tr>
                            </thead>
                            <tbody>
                                @foreach($lowStockProducts as $product)
                                <tr>
                                    <td class="ps-3 fw-medium" style="font-size:0.85rem;">{{ $product->name }}</td>
                                    <td class="text-center"><span class="badge bg-danger">{{ $product->stock }}</span></td>
                                    <td class="text-center text-muted" style="font-size:0.85rem;">{{ $product->reorder_point }}</td>
                                </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        @endif
        @if($overstockProducts->isNotEmpty())
            <div class="col-md-6">
                <div class="card border-0 shadow-sm h-100">
                    <div class="card-header d-flex justify-content-between align-items-center"
                         style="background:#fffbeb; border-bottom:1px solid #fde68a;">
                        <h6 class="mb-0 fw-semibold" style="color:#d97706;">
                            <i class="bi bi-archive-fill me-2"></i>Overstock Alert
                        </h6>
                        <a href="{{ route('inventory.index') }}" class="btn btn-sm"
                           style="font-size:0.75rem; background:#fef3c7; color:#d97706; border:1px solid #fde68a;">View All</a>
                    </div>
                    <div class="table-responsive">
                        <table class="table table-sm align-middle mb-0">
                            <thead style="background:#fffbeb; font-size:0.75rem; color:#6b7280; text-transform:uppercase;">
                                <tr><th class="ps-3">Product</th><th class="text-center">Stock</th><th class="text-center">Max Capacity</th></tr>
                            </thead>
                            <tbody>
                                @foreach($overstockProducts as $product)
                                <tr>
                                    <td class="ps-3 fw-medium" style="font-size:0.85rem;">{{ $product->name }}</td>
                                    <td class="text-center"><span class="badge bg-warning text-dark">{{ $product->stock }}</span></td>
                                    <td class="text-center text-muted" style="font-size:0.85rem;">{{ $product->max_stock_capacity }}</td>
                                </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        @endif
    </div>
@endif
@endsection
