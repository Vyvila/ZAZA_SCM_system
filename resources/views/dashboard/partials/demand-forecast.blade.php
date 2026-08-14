{{-- Demand Forecasting Widget --}}
{{-- Visible to Admin and Warehouse Staff only --}}
{{-- Data source: $forecastData (array of products with 30-day sales velocity) --}}

<div class="card shadow-sm mb-4" id="demand-forecast-widget">
    <div class="card-header d-flex justify-content-between align-items-center"
         style="background: linear-gradient(135deg, #1a1a2e 0%, #16213e 100%); color: #fff;">
        <div class="d-flex align-items-center gap-2">
            <i class="bi bi-graph-up-arrow fs-5" style="color: #a78bfa;"></i>
            <span class="fw-semibold">Demand Forecasting</span>
            <span class="badge ms-1" style="background-color: rgba(167,139,250,0.2); color: #a78bfa; font-size:0.7rem;">
                Last 30 days
            </span>
        </div>
        <a href="{{ route('reports.index') }}" class="btn btn-sm"
           style="background: rgba(167,139,250,0.15); color: #a78bfa; border: 1px solid rgba(167,139,250,0.3); font-size:0.78rem;">
            <i class="bi bi-arrow-right-circle me-1"></i>Full Report
        </a>
    </div>

    <div class="card-body p-0">
        @if(empty($forecastData))
            <div class="text-center py-5 text-muted">
                <i class="bi bi-bar-chart-line fs-2 mb-2 d-block" style="opacity:0.35"></i>
                <p class="mb-0 small">No sales data available yet. Data will appear once sales are recorded.</p>
            </div>
        @else
            {{-- Chart Section --}}
            <div class="p-3" style="background: #0f0f1a;">
                <canvas id="demandForecastChart" height="120"></canvas>
            </div>

            {{-- Table Section --}}
            <div class="table-responsive">
                <table class="table table-sm table-hover align-middle mb-0" id="forecast-table">
                    <thead style="background: #f8f9ff; font-size: 0.78rem; text-transform: uppercase; letter-spacing: 0.05em; color: #6c757d;">
                        <tr>
                            <th class="ps-3">Product</th>
                            <th>Category</th>
                            <th class="text-center">Current Stock</th>
                            <th class="text-center">Sold (30d)</th>
                            <th class="text-center">Daily Avg</th>
                            <th class="text-center">Est. Days Left</th>
                            <th class="text-center">Reorder Point</th>
                            <th class="text-center pe-3">Suggestion</th>
                        </tr>
                    </thead>
                    <tbody style="font-size: 0.85rem;">
                        @foreach($forecastData as $row)
                        <tr class="{{ $row['urgent'] ? 'table-danger' : ($row['warning'] ? 'table-warning' : '') }}">
                            <td class="ps-3 fw-medium">{{ $row['name'] }}</td>
                            <td class="text-muted">{{ $row['category'] }}</td>
                            <td class="text-center">
                                <span class="badge"
                                      style="background-color: {{ $row['stock'] <= $row['reorder_point'] ? '#dc3545' : '#198754' }}; font-size:0.8rem;">
                                    {{ $row['stock'] }}
                                </span>
                            </td>
                            <td class="text-center fw-semibold">{{ $row['sold_30d'] }}</td>
                            <td class="text-center text-muted">{{ $row['daily_avg'] }}</td>
                            <td class="text-center">
                                @if($row['days_left'] === null)
                                    <span class="text-muted small">∞</span>
                                @elseif($row['days_left'] <= 7)
                                    <span class="badge bg-danger">{{ $row['days_left'] }}d</span>
                                @elseif($row['days_left'] <= 14)
                                    <span class="badge bg-warning text-dark">{{ $row['days_left'] }}d</span>
                                @else
                                    <span class="badge bg-success">{{ $row['days_left'] }}d</span>
                                @endif
                            </td>
                            <td class="text-center text-muted">{{ $row['reorder_point'] }}</td>
                            <td class="text-center pe-3">
                                @if($row['suggestion'] === 'Reorder Now')
                                    <span class="badge" style="background:#dc354520; color:#dc3545; border:1px solid #dc354540;">
                                        <i class="bi bi-exclamation-circle me-1"></i>Reorder Now
                                    </span>
                                @elseif($row['suggestion'] === 'Reorder Soon')
                                    <span class="badge" style="background:#ffc10720; color:#d97706; border:1px solid #ffc10740;">
                                        <i class="bi bi-clock me-1"></i>Reorder Soon
                                    </span>
                                @else
                                    <span class="badge" style="background:#19875420; color:#198754; border:1px solid #19875440;">
                                        <i class="bi bi-check-circle me-1"></i>Sufficient
                                    </span>
                                @endif
                            </td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        @endif
    </div>
</div>

@if(!empty($forecastData))
@push('scripts')
<script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.2/dist/chart.umd.min.js"></script>
<script>
(function () {
    const labels = @json(collect($forecastData)->pluck('name')->map(fn($n) => strlen($n) > 18 ? substr($n, 0, 16).'…' : $n)->values());
    const soldData = @json(collect($forecastData)->pluck('sold_30d')->values());
    const stockData = @json(collect($forecastData)->pluck('stock')->values());
    const reorderData = @json(collect($forecastData)->pluck('reorder_point')->values());

    const ctx = document.getElementById('demandForecastChart');
    if (!ctx) return;

    new Chart(ctx, {
        type: 'bar',
        data: {
            labels,
            datasets: [
                {
                    label: 'Sold (30d)',
                    data: soldData,
                    backgroundColor: 'rgba(167, 139, 250, 0.75)',
                    borderColor: '#a78bfa',
                    borderWidth: 1,
                    borderRadius: 4,
                    order: 2,
                },
                {
                    label: 'Current Stock',
                    data: stockData,
                    backgroundColor: 'rgba(52, 211, 153, 0.5)',
                    borderColor: '#34d399',
                    borderWidth: 1,
                    borderRadius: 4,
                    order: 3,
                },
                {
                    label: 'Reorder Point',
                    data: reorderData,
                    type: 'line',
                    borderColor: '#f87171',
                    borderWidth: 2,
                    borderDash: [5, 3],
                    pointBackgroundColor: '#f87171',
                    pointRadius: 3,
                    fill: false,
                    tension: 0.3,
                    order: 1,
                },
            ],
        },
        options: {
            responsive: true,
            animation: { duration: 800, easing: 'easeInOutQuart' },
            plugins: {
                legend: {
                    labels: { color: '#ccc', font: { size: 11 }, boxWidth: 12 },
                },
                tooltip: {
                    backgroundColor: '#1e1e3a',
                    titleColor: '#e0e0ff',
                    bodyColor: '#ccc',
                    callbacks: {
                        label: ctx => ` ${ctx.dataset.label}: ${ctx.parsed.y}`,
                    },
                },
            },
            scales: {
                x: {
                    ticks: { color: '#aaa', font: { size: 10 } },
                    grid: { color: 'rgba(255,255,255,0.05)' },
                },
                y: {
                    beginAtZero: true,
                    ticks: { color: '#aaa', font: { size: 10 } },
                    grid: { color: 'rgba(255,255,255,0.05)' },
                },
            },
        },
    });
})();
</script>
@endpush
@endif
