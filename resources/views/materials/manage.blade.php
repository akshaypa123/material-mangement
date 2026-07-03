@extends('layouts.app')

@section('content')
<h3>Manage Materials</h3>

<table class="table table-bordered bg-white">
    <thead class="table-dark">
        <tr>
            <th>Internal ID</th>
            <th>Category</th>
            <th>Material Name</th>
            <th>Opening Balance</th>
            <th>Current Balance</th>
            <th style="width: 160px;">Actions</th>
        </tr>
    </thead>
    <tbody>
        @forelse($materials as $material)
        <tr>
            <td>{{ $material->id }}</td>
            <td>{{ $material->category->name ?? '-' }}</td>
            <td>{{ $material->name }}</td>
            <td>{{ number_format($material->opening_balance, 2) }}</td>
            {{--
                current_balance is an accessor defined on the Material model:
                opening_balance + SUM of all inward/outward quantities for this material
            --}}
            <td>{{ number_format($material->current_balance, 2) }}</td>
            <td>
                <a href="{{ route('materials.edit', $material->id) }}" class="btn btn-sm btn-warning">Edit</a>
                <form method="POST" action="{{ route('materials.destroy', $material->id) }}" class="d-inline"
                      onsubmit="return confirm('Delete this material? This is a soft delete.');">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="btn btn-sm btn-danger">Delete</button>
                </form>
            </td>
        </tr>
        @empty
        <tr><td colspan="6" class="text-center">No materials found.</td></tr>
        @endforelse
    </tbody>
</table>
@endsection
