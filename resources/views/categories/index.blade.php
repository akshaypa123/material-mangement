@extends('layouts.app')

@section('content')
<h3>Category Master</h3>
<p class="text-muted">Manage category values used when adding materials (e.g. Raw material, Finish goods, Spares, Machines, others).</p>

{{-- ADD CATEGORY FORM --}}
<div class="card mb-4">
    <div class="card-header">Add New Category</div>
    <div class="card-body">
        <form method="POST" action="{{ route('categories.store') }}" class="row g-2">
            @csrf
            <div class="col-md-8">
                <input type="text" name="name" class="form-control" placeholder="Category name *" required>
            </div>
            <div class="col-md-4">
                <button type="submit" class="btn btn-primary w-100">Save</button>
            </div>
        </form>
    </div>
</div>

{{-- DISPLAY LIST --}}
<table class="table table-bordered bg-white">
    <thead class="table-dark">
        <tr>
            <th>#</th>
            <th>Category Name</th>
            <th>Status</th>
            <th style="width: 260px;">Actions</th>
        </tr>
    </thead>
    <tbody>
        @forelse($categories as $category)
        <tr>
            <td>{{ $category->id }}</td>

            {{-- Inline edit form: allows updating name/status in place --}}
            <td>
                <form method="POST" action="{{ route('categories.update', $category->id) }}" class="d-flex gap-2">
                    @csrf
                    @method('PUT')
                    <input type="text" name="name" value="{{ $category->name }}" class="form-control form-control-sm" required>
            </td>
            <td>
                    <select name="status" class="form-select form-select-sm">
                        <option value="1" {{ $category->status ? 'selected' : '' }}>Active</option>
                        <option value="0" {{ !$category->status ? 'selected' : '' }}>Inactive</option>
                    </select>
            </td>
            <td>
                    <button type="submit" class="btn btn-sm btn-warning">Update</button>
                </form>

                {{-- Delete form (separate form since it needs its own DELETE verb) --}}
                <form method="POST" action="{{ route('categories.destroy', $category->id) }}" class="d-inline"
                      onsubmit="return confirm('Delete this category?');">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="btn btn-sm btn-danger mt-1">Delete</button>
                </form>
            </td>
        </tr>
        @empty
        <tr><td colspan="4" class="text-center">No categories found.</td></tr>
        @endforelse
    </tbody>
</table>
@endsection
