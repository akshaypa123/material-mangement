@extends('layouts.app')

@section('content')
<h3>Add Inward / Outward Quantity</h3>

<div class="card">
    <div class="card-body">
        <form method="POST" action="{{ route('transactions.store') }}" class="row g-3">
            @csrf
            <div class="col-md-3">
                <label class="form-label">Material Category *</label>
                <select name="category_id" id="category_id" class="form-select" required>
                    <option value="">-- Select Category --</option>
                    @foreach($categories as $cat)
                        <option value="{{ $cat->id }}">{{ $cat->name }}</option>
                    @endforeach
                </select>
            </div>

            <div class="col-md-3">
                <label class="form-label">Material Name *</label>
                {{-- Populated dynamically via AJAX once a category is chosen --}}
                <select name="material_id" id="material_id" class="form-select" required>
                    <option value="">-- Select Category First --</option>
                </select>
            </div>

            <div class="col-md-3">
                <label class="form-label">Date *</label>
                {{-- native HTML5 date input acts as the calendar picker --}}
                <input type="date" name="transaction_date" class="form-control" required>
            </div>

            <div class="col-md-3">
                <label class="form-label">Inward(+) / Outward(-) Quantity *</label>
                {{-- allows negative numbers and up to 2 decimal digits --}}
                <input type="number" name="quantity" class="form-control" step="0.01" required>
            </div>

            <div class="col-12">
                <button type="submit" class="btn btn-primary">Save Entry</button>
            </div>
        </form>
    </div>
</div>

{{-- JavaScript: when category changes, fetch its materials via AJAX and fill the material dropdown --}}
<script>
document.getElementById('category_id').addEventListener('change', function () {
    const categoryId = this.value;
    const materialSelect = document.getElementById('material_id');

    // reset the material dropdown while loading
    materialSelect.innerHTML = '<option value="">Loading...</option>';

    if (!categoryId) {
        materialSelect.innerHTML = '<option value="">-- Select Category First --</option>';
        return;
    }

    fetch('/materials/by-category/' + categoryId)
        .then(response => response.json())
        .then(materials => {
            materialSelect.innerHTML = '<option value="">-- Select Material --</option>';
            materials.forEach(function (material) {
                const option = document.createElement('option');
                option.value = material.id;
                option.textContent = material.name;
                materialSelect.appendChild(option);
            });
        })
        .catch(() => {
            materialSelect.innerHTML = '<option value="">Failed to load materials</option>';
        });
});
</script>
@endsection
