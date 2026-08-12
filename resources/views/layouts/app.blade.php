<!doctype html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title', 'ZAZA SCM')</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css">
    <link rel="stylesheet" href="{{ asset('assets/css/app.css') }}">
    <style>
        .barcode-match {
            background-color: rgba(13, 110, 253, 0.08);
            border-left: 4px solid #0d6efd;
        }
        .qr-feedback-error {
            color: #842029;
        }
        .qr-feedback-success {
            color: #0f5132;
        }
    </style>
    <script>
        window.ZazaBarcodeHelpers = {
            generateBarcodeValue(productId) {
                const prefix = 'ZAZA';
                const idPart = productId ? productId : 'NEW';
                return `${prefix}-${idPart}-${Date.now()}`;
            },

            startScanner(scanButtonId, readerId, feedbackId, scanAreaId, stopButtonId) {
                const scanButton = document.getElementById(scanButtonId);
                const feedback = document.getElementById(feedbackId);
                const scanArea = document.getElementById(scanAreaId);
                const stopButton = document.getElementById(stopButtonId);
                if (!scanButton || !feedback || !scanArea || !stopButton) {
                    return;
                }

                let html5QrcodeScanner = null;
                let isRunning = false;

                const stopScan = () => {
                    if (!isRunning || !html5QrcodeScanner) {
                        scanArea.style.display = 'none';
                        return;
                    }
                    html5QrcodeScanner.stop().then(() => {
                        html5QrcodeScanner.clear().catch(() => {});
                        scanArea.style.display = 'none';
                        isRunning = false;
                    }).catch(() => {
                        scanArea.style.display = 'none';
                        isRunning = false;
                    });
                };

                const handleResult = (decodedText) => {
                    const normalized = decodedText.trim();
                    const rows = Array.from(document.querySelectorAll('tr[data-barcode]'));
                    const match = rows.find((row) => row.dataset.barcode && row.dataset.barcode.trim() === normalized);
                    document.querySelectorAll('tr.barcode-match').forEach((row) => row.classList.remove('barcode-match'));

                    if (!match) {
                        feedback.innerHTML = `<span class="qr-feedback-error">Barcode <strong>${normalized}</strong> not found in current items.</span>`;
                        return;
                    }

                    match.classList.add('barcode-match');
                    const quantityInput = match.querySelector('input[type="number"]');
                    if (quantityInput) {
                        quantityInput.focus();
                    }
                    feedback.innerHTML = `<span class="qr-feedback-success">Found matching product: <strong>${match.querySelector('td:first-child')?.textContent || 'Matched item'}</strong>.</span>`;
                    stopScan();
                };

                scanButton.addEventListener('click', () => {
                    if (isRunning) {
                        return;
                    }

                    if (typeof Html5Qrcode === 'undefined') {
                        feedback.innerHTML = '<span class="qr-feedback-error">Scanner library failed to load.</span>';
                        return;
                    }

                    scanArea.style.display = 'block';
                    feedback.innerHTML = '<span>Point your camera at a barcode to identify the product row.</span>';
                    html5QrcodeScanner = new Html5Qrcode(readerId);
                    isRunning = true;

                    html5QrcodeScanner.start(
                        { facingMode: 'environment' },
                        { fps: 10, qrbox: 250 },
                        (decodedText) => {
                            handleResult(decodedText);
                        },
                        () => {}
                    ).catch((error) => {
                        feedback.innerHTML = `<span class="qr-feedback-error">Could not start camera: ${error}</span>`;
                        scanArea.style.display = 'none';
                        isRunning = false;
                    });
                });

                stopButton.addEventListener('click', stopScan);
            },
        };
    </script>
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
                <div class="zaza-user d-flex align-items-center">
                    <div class="dropdown me-3">
                        <a href="#" class="text-decoration-none position-relative text-dark" id="notificationDropdown" data-bs-toggle="dropdown" aria-expanded="false">
                            <i class="bi bi-bell fs-5"></i>
                            @if(Auth::user()->unreadNotifications->count() > 0)
                                <span class="position-absolute top-0 start-100 translate-middle badge rounded-pill bg-danger" style="font-size: 0.6rem;">
                                    {{ Auth::user()->unreadNotifications->count() }}
                                </span>
                            @endif
                        </a>
                        <ul class="dropdown-menu dropdown-menu-end shadow" aria-labelledby="notificationDropdown" style="width: 320px; max-height: 400px; overflow-y: auto;">
                            <li><h6 class="dropdown-header">Notifications</h6></li>
                            @forelse(Auth::user()->notifications as $notification)
                                <li>
                                    <a class="dropdown-item d-flex flex-column {{ $notification->unread() ? 'bg-light fw-bold' : '' }}" href="{{ route('notifications.read', $notification->id) }}" style="white-space: normal;">
                                        <span class="text-wrap" style="font-size: 0.85rem;">{{ $notification->data['message'] ?? 'New notification' }}</span>
                                        <small class="text-muted" style="font-size: 0.75rem;">{{ $notification->created_at->diffForHumans() }}</small>
                                    </a>
                                </li>
                            @empty
                                <li><span class="dropdown-item text-muted text-center py-3">No notifications</span></li>
                            @endforelse
                        </ul>
                    </div>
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
    <script src="https://cdnjs.cloudflare.com/ajax/libs/qrcodejs/1.0.0/qrcode.min.js" integrity="sha512-jr9n2UtYWSz1GYdQ2kTvz48hMKQ2V0qwc4s65a/ZdZ1s80KwhIDUq3Hz96cz8ipg2xS3GtgQtaXHFTG4zA3Q1Q==" crossorigin="anonymous" referrerpolicy="no-referrer"></script>
    <script src="https://unpkg.com/html5-qrcode@2.3.10/minified/html5-qrcode.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    @stack('scripts')
</body>
</html>