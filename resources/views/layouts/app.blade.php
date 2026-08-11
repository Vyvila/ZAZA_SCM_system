<!doctype html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title', 'ZAZA SCM')</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css">
    <link rel="stylesheet" href="{{ asset('assets/css/app.css') }}">
</head>
<body>
@auth
    @php($role = Auth::user()->role->role_name ?? '')
    <div class="zaza-shell">
        <aside class="zaza-sidebar">
            <div class="brand">
                <div class="mark">Z</div>
                <div>
                    <div class="name">ZAZA SCM</div>
                    <div class="sub">Supply Chain Management</div>
                </div>
            </div>

            <nav class="zaza-nav">
                <div class="grp-label">Overview</div>
                <a href="{{ route('dashboard') }}" class="nav-link {{ request()->routeIs('dashboard') ? 'active' : '' }}">
                    <span class="ic"><i class="bi bi-speedometer2"></i></span><span>Dashboard</span>
                </a>

                @if(in_array($role, ['Admin', 'Warehouse Staff', 'Procurement & Finance Officer']))
                    <div class="grp-label">Catalog</div>
                    <a href="{{ route('products.index') }}" class="{{ request()->routeIs('products.*') || request()->routeIs('inventory.*') ? 'active' : '' }}"><span class="ic"><i class="bi bi-box-seam"></i></span><span>Products</span></a>
                    @if($role === 'Admin')
                        <a href="{{ route('categories.index') }}" class="{{ request()->routeIs('categories.*') ? 'active' : '' }}"><span class="ic"><i class="bi bi-tags"></i></span><span>Product Categories</span></a>
                    @endif
                    <a href="{{ route('suppliers.index') }}" class="{{ request()->routeIs('suppliers.*') ? 'active' : '' }}"><span class="ic"><i class="bi bi-truck"></i></span><span>Suppliers</span></a>
                @endif

                @if(in_array($role, ['Admin', 'Warehouse Staff', 'Procurement & Finance Officer']))
                    <div class="grp-label">Purchasing</div>
                    <a href="{{ route('purchase-requests.index') }}" class="{{ request()->routeIs('purchase-requests.*') ? 'active' : '' }}"><span class="ic"><i class="bi bi-file-earmark-plus"></i></span><span>Purchase Requests</span></a>
                    @if(in_array($role, ['Admin', 'Procurement & Finance Officer']))
                        <a href="{{ route('purchase-orders.index') }}" class="{{ request()->routeIs('purchase-orders.*') ? 'active' : '' }}"><span class="ic"><i class="bi bi-file-earmark-text"></i></span><span>Purchase Orders (PO)</span></a>
                        <a href="{{ route('budgets.index') }}" class="{{ request()->routeIs('budgets.*') ? 'active' : '' }}"><span class="ic"><i class="bi bi-wallet2"></i></span><span>Budgets</span></a>
                    @endif
                @endif

                @if(in_array($role, ['Admin', 'Warehouse Staff']))
                    <div class="grp-label">Warehouse</div>
                    <a href="{{ route('goods-receipts.index') }}" class="{{ request()->routeIs('goods-receipts.*') ? 'active' : '' }}"><span class="ic"><i class="bi bi-box-arrow-in-down"></i></span><span>Goods Receipts</span></a>
                    <a href="{{ route('shipments.index') }}" class="{{ request()->routeIs('shipments.*') ? 'active' : '' }}"><span class="ic"><i class="bi bi-box-arrow-up-right"></i></span><span>Shipments</span></a>
                @endif

                @if(in_array($role, ['Admin', 'Warehouse Staff', 'Procurement & Finance Officer']))
                    <div class="grp-label">Reports</div>
                    <a href="{{ route('reports.index') }}" class="{{ request()->routeIs('reports.*') ? 'active' : '' }}"><span class="ic"><i class="bi bi-file-earmark-bar-graph"></i></span><span>Reports</span></a>
                @endif
            </nav>
            <div class="foot">v1.0 · ZAZA Retail</div>
        </aside>

        <div class="zaza-main">
            <header class="zaza-topbar">
                <div>
                    <div class="page-title">@yield('page_title', 'Dashboard')</div>
                    @hasSection('breadcrumb')
                        <div class="breadcrumb-lite">@yield('breadcrumb')</div>
                    @endif
                </div>
                <div class="zaza-user">
                    <span class="role-badge">{{ $role ?: 'No Role' }}</span>
                    <div class="avatar" title="{{ Auth::user()->name }}">{{ strtoupper(substr(Auth::user()->name, 0, 2)) }}</div>
                    <form action="{{ route('logout') }}" method="POST">
                        @csrf
                        <button class="btn btn-sm btn-outline-secondary" type="submit" aria-label="Log out"><i class="bi bi-box-arrow-right"></i></button>
                    </form>
                </div>
            </header>
            <main class="zaza-content">
                @yield('content')
            </main>
        </div>
    </div>
@else
    @yield('content')
@endauth
</body>
</html>
