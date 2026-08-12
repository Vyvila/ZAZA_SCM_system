@extends('layouts.app')

@section('title', 'Budgets · ZAZA SCM')
@section('page_title', 'Budgets')
@section('breadcrumb', 'Budgets')

@section('content')
<div class="toolbar">
    <div>
        <div class="section-title">Budgets</div>
        <div class="section-sub">Manage monthly budget allocations and track used amounts.</div>
    </div>
    <a href="{{ route('budgets.create') }}" class="btn btn-zaza">New Budget</a>
</div>

@if(session('success'))<div class="alert alert-success">{{ session('success') }}</div>@endif
@if($errors->has('budget'))<div class="alert alert-danger">{{ $errors->first('budget') }}</div>@endif

<div class="card-clean overflow-hidden">
    <div class="table-responsive">
        <table class="table table-hover align-middle mb-0">
            <thead class="table-light">
                <tr>
                    <th class="ps-3">Period</th>
                    <th>Allocated</th>
                    <th>Used</th>
                    <th>Remaining</th>
                    <th>Status</th>
                    <th></th>
                </tr>
            </thead>
            <tbody>
                @forelse($budgets as $budget)
                    <tr>
                        <td class="ps-3">{{ $budget->period }}</td>
                        <td>{{ number_format((float) $budget->allocated_amount, 2) }}</td>
                        <td>{{ number_format((float) $budget->used_amount, 2) }}</td>
                        <td>{{ number_format((float) ($budget->allocated_amount - $budget->used_amount), 2) }}</td>
                        <td><span class="badge {{ $budget->status === 'Active' ? 'text-bg-success' : 'text-bg-secondary' }}">{{ $budget->status }}</span></td>
                        <td class="text-end">
                            <a href="{{ route('budgets.edit', $budget) }}" class="btn btn-sm btn-outline-secondary">Edit</a>
                            <form method="POST" action="{{ route('budgets.destroy', $budget) }}" class="d-inline-block" onsubmit="return confirm('Delete this budget?');">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn btn-sm btn-outline-danger">Delete</button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="6" class="text-center text-muted py-4">No budgets found.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>

@if($budgets->hasPages())<div class="mt-3">{{ $budgets->links() }}</div>@endif
@endsection
