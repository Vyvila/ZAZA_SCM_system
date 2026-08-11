@extends('layouts.app')

@section('title', 'Reports')
@section('page_title', 'Reports')

@section('content')
<div class="container-fluid">
    <div class="card shadow-sm">
        <div class="card-body">
            <div class="d-flex flex-wrap gap-2 mb-3">
                <a href="{{ route('reports.index', ['report' => 'inventory']) }}" class="btn btn-sm {{ $report === 'inventory' ? 'btn-primary' : 'btn-outline-secondary' }}">Inventory Report</a>
                <a href="{{ route('reports.index', ['report' => 'po']) }}" class="btn btn-sm {{ $report === 'po' ? 'btn-primary' : 'btn-outline-secondary' }}">Purchase Order Report</a>
                <a href="{{ route('reports.index', ['report' => 'goods_receipt']) }}" class="btn btn-sm {{ $report === 'goods_receipt' ? 'btn-primary' : 'btn-outline-secondary' }}">Goods Receipt Report</a>
                <a href="{{ route('reports.index', ['report' => 'shipment']) }}" class="btn btn-sm {{ $report === 'shipment' ? 'btn-primary' : 'btn-outline-secondary' }}">Shipment Report</a>
            </div>

            <form method="GET" action="{{ route('reports.index') }}" class="row g-3 align-items-end mb-4">
                <input type="hidden" name="report" value="{{ $report }}">
                <div class="col-md-3">
                    <label class="form-label">From</label>
                    <input type="date" class="form-control" name="from_date" value="{{ $filters['from_date'] ?? '' }}">
                </div>
                <div class="col-md-3">
                    <label class="form-label">To</label>
                    <input type="date" class="form-control" name="to_date" value="{{ $filters['to_date'] ?? '' }}">
                </div>
                @if($report === 'inventory')
                    <div class="col-md-3">
                        <label class="form-label">Category</label>
                        <select class="form-select" name="category_id">
                            <option value="">All Categories</option>
                            @foreach($categories as $category)
                                <option value="{{ $category->category_id }}" {{ ($filters['category_id'] ?? '') == $category->category_id ? 'selected' : '' }}>{{ $category->category_name }}</option>
                            @endforeach
                        </select>
                    </div>
                @endif
                <div class="col-md-3">
                    <button class="btn btn-outline-primary" type="submit">Apply Filters</button>
                    <a href="{{ route('reports.index', ['report' => $report]) }}" class="btn btn-outline-secondary">Reset</a>
                </div>
            </form>

            <div class="d-flex gap-2 mb-3">
                <a href="{{ route('reports.export', ['report' => $report, 'type' => 'excel', 'from_date' => $filters['from_date'] ?? null, 'to_date' => $filters['to_date'] ?? null, 'category_id' => $filters['category_id'] ?? null]) }}" class="btn btn-success">Export Excel</a>
                <a href="{{ route('reports.export', ['report' => $report, 'type' => 'pdf', 'from_date' => $filters['from_date'] ?? null, 'to_date' => $filters['to_date'] ?? null, 'category_id' => $filters['category_id'] ?? null]) }}" class="btn btn-danger">Export PDF</a>
            </div>

            <h5 class="mb-3">{{ $reportData['title'] }}</h5>
            <div class="table-responsive">
                <table class="table table-striped table-sm">
                    <thead>
                        <tr>
                            @foreach($reportData['headers'] as $header)
                                <th>{{ $header }}</th>
                            @endforeach
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($reportData['rows'] as $row)
                            <tr>
                                @foreach($row as $value)
                                    <td>{{ $value }}</td>
                                @endforeach
                            </tr>
                        @empty
                            <tr>
                                <td colspan="{{ count($reportData['headers']) }}" class="text-muted">No data available</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>
@endsection
