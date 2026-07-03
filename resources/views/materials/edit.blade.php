@extends('layouts.app')

@section('content')
<h3>Edit Material</h3>
<p class="text-muted">This only edits basic material details, not inward/outward transaction history.</p>

<div class="card">
    <div class="card-body">
        <form method="POST" action="{{ route('materials.update', $material->id) }}" class="row g-3">
            @csrf
            @method('PUT')
            <div class="col-md-4">
                <label class="form-label">Category *</label>
                <select name="category_id" class="form-select" required>
                    @foreach($categories as $cat)
                        <option value="{{ $cat->id }}" {{ $material->category_id == $cat->id ? 'selected' : '' }}>
                            {{ $cat->name }}
                        </option>
                    @endforeach
                </select>
            </div>
            <div class="col-md-4">
                <label class="form-label">Material Name *</label>
                <input type="text" name="name" class="form-control" value="{{ $material->name }}"
                       pattern="[a-zA-Z0-9 ]+" required>
            </div>
            <div class="col-md-4">
                <label class="form-label">Opening Balance *</label>
                <input type="number" name="opening_balance" class="form-control" step="0.01" min="0"
                       value="{{ $material->opening_balance }}" required>
            </div>
            <div class="col-12">
                <button type="submit" class="btn btn-warning">Update Material</button>
                <a href="{{ route('materials.manage') }}" class="btn btn-secondary">Cancel</a>
            </div>
        </form>
    </div>
</div>
@endsection
