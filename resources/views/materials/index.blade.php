@extends('layouts.app')

@section('content')
<h3>Add Material</h3>

{{-- ADD MATERIAL FORM (Step 1) --}}
<div class="card mb-4">
    <div class="card-header">New Material</div>
    <div class="card-body">
        <form method="POST" action="{{ route('materials.store') }}" class="row g-3">
            @csrf
            <div class="col-md-4">
                <label class="form-label">Category *</label>
                <select name="category_id" class="form-select" required>
                    <option value="">-- Select Category --</option>
                    @foreach($categories as $cat)
                        <option value="{{ $cat->id }}">{{ $cat->name }}</option>
                    @endforeach
                </select>
            </div>
            <div class="col-md-4">
                <label class="form-label">Material Name *</label>
                {{-- alpha-numeric only, enforced client-side and server-side --}}
                <input type="text" name="name" class="form-control" pattern="[a-zA-Z0-9 ]+"
                       title="Alpha-numeric characters only" required>
            </div>
            <div class="col-md-4">
                <label class="form-label">Opening Balance *</label>
                {{-- step=0.01 limits browser increment to 2 decimal places --}}
                <input type="number" name="opening_balance" class="form-control" step="0.01" min="0" required>
            </div>
            <div class="col-12">
                <button type="submit" class="btn btn-primary">Save Material</button>
            </div>
        </form>
    </div>
</div>

<h4>All Materials</h4>
<table class="table table-bordered bg-white">
    <thead class="table-dark">
        <tr>
            <th>Internal ID</th>
            <th>Category</th>
            <th>Material Name</th>
            <th>Opening Balance</th>
        </tr>
    </thead>
    <tbody>
        @forelse($materials as $material)
        <tr>
            <td>{{ $material->id }}</td>
            <td>{{ $material->category->name ?? '-' }}</td>
            <td>{{ $material->name }}</td>
            <td>{{ number_format($material->opening_balance, 2) }}</td>
        </tr>
        @empty
        <tr><td colspan="4" class="text-center">No materials found.</td></tr>
        @endforelse
    </tbody>
</table>
@endsection
