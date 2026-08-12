@extends('layouts.app')

@section('title', 'Edit Budget · ZAZA SCM')
@section('page_title', 'Edit Budget')
@section('breadcrumb', 'Budgets / Edit')

@section('content')
<div class="section-title mb-1">Edit Budget</div>
<div class="section-sub mb-4">Update the budget allocation or status for the selected period.</div>

@if($errors->any())
    <div class="alert alert-danger">
        <ul class="mb-0">
            @foreach($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
    </div>
@endif

<div class="card-clean p-4 mb-4">
    <form method="POST" action="{{ route('budgets.update', $budget) }}">
        @csrf
        @method('PUT')

        <div class="row g-3 mb-3">
            <div class="col-md-4">
                <label for="period" class="form-label-zaza">Period</label>
                <input id="period" name="period" type="text" class="form-control form-control-zaza" value="{{ old('period', $budget->period) }}" placeholder="YYYY-MM" required>
            </div>
            <div class="col-md-4">
                <label for="allocated_amount" class="form-label-zaza">Allocated Amount</label>
                <input id="allocated_amount" name="allocated_amount" type="number" step="0.01" min="0" class="form-control form-control-zaza" value="{{ old('allocated_amount', $budget->allocated_amount) }}" required>
            </div>
            <div class="col-md-4">
                <label for="status" class="form-label-zaza">Status</label>
                <select id="status" name="status" class="form-select form-select-zaza" required>
                    <option value="Active" @selected(old('status', $budget->status) === 'Active')>Active</option>
                    <option value="Closed" @selected(old('status', $budget->status) === 'Closed')>Closed</option>
                </select>
            </div>
        </div>

        <div class="row g-3 mb-3">
            <div class="col-md-3"><div class="card-clean p-3"><div class="text-muted small">Used Amount</div><div class="fw-semibold">{{ number_format((float) $budget->used_amount, 2) }}</div></div></div>
            <div class="col-md-3"><div class="card-clean p-3"><div class="text-muted small">Remaining</div><div class="fw-semibold">{{ number_format((float) ($budget->allocated_amount - $budget->used_amount), 2) }}</div></div></div>
        </div>

        <div class="d-flex gap-2">
            <button type="submit" class="btn btn-zaza">Save Budget</button>
            <a href="{{ route('budgets.index') }}" class="btn btn-outline-secondary">Back to Budgets</a>
        </div>
    </form>
</div>
@endsection
