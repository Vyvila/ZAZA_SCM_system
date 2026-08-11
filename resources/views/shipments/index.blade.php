@extends('layouts.app')

@section('title', 'Shipments · ZAZA SCM')
@section('page_title', 'Shipments')
@section('breadcrumb', 'Shipments')

@section('content')
<div class="toolbar">
    <div>
        <div class="section-title">Shipments</div>
        <div class="section-sub">Completed shipments reduce stock automatically. Insufficient stock causes the shipment to be rejected.</div>
    </div>
    <a href="{{ route('shipments.create') }}" class="btn btn-zaza"><i class="bi bi-plus-lg"></i> Create Shipment</a>
</div>

@if(session('success'))<div class="alert alert-success">{{ session('success') }}</div>@endif
@if(session('warning'))<div class="alert alert-warning">{{ session('warning') }}</div>@endif

<div class="card-clean overflow-hidden">
    <div class="table-responsive">
        <table class="table table-hover align-middle mb-0">
            <thead class="table-light">
                <tr>
                    <th class="ps-3">Shipment ID</th>
                    <th>Created By</th>
                    <th>Items</th>
                    <th>Status</th>
                    <th></th>
                </tr>
            </thead>
            <tbody>
                @forelse($shipments as $shipment)
                    <tr>
                        <td class="ps-3">#SH-{{ str_pad($shipment->shipment_id, 4, '0', STR_PAD_LEFT) }}</td>
                        <td>{{ $shipment->creator->name ?? '—' }}</td>
                        <td>{{ $shipment->items->count() }}</td>
                        <td>
                            @if($shipment->status === 'Completed')
                                <span class="badge bg-success">Completed</span>
                            @elseif($shipment->status === 'Rejected')
                                <span class="badge bg-danger">Rejected</span>
                            @else
                                <span class="badge bg-warning text-dark">Pending</span>
                            @endif
                        </td>
                        <td><a href="#" class="btn btn-sm btn-outline-secondary">View</a></td>
                    </tr>
                @empty
                    <tr><td colspan="5" class="text-center text-muted py-4">No shipments found.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>

@if($shipments->hasPages())<div class="mt-3">{{ $shipments->links() }}</div>@endif
@endsection
