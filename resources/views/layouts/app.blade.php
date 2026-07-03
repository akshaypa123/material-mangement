<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Material Inventory Management</title>
    {{-- Using Bootstrap via CDN for quick, clean styling --}}
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">
    <nav class="navbar navbar-expand-lg navbar-dark bg-dark mb-4">
        <div class="container">
            <a class="navbar-brand" href="{{ route('materials.manage') }}">Material Inventory</a>
            <div class="navbar-nav">
                <a class="nav-link" href="{{ route('categories.index') }}">Categories</a>
                <a class="nav-link" href="{{ route('materials.index') }}">Add Material</a>
                <a class="nav-link" href="{{ route('transactions.create') }}">Inward / Outward Entry</a>
                <a class="nav-link" href="{{ route('materials.manage') }}">Manage Materials</a>
            </div>
        </div>
    </nav>

    <div class="container mb-5">
        {{-- Flash messages: success/error --}}
        @if(session('success'))
            <div class="alert alert-success">{{ session('success') }}</div>
        @endif
        @if(session('error'))
            <div class="alert alert-danger">{{ session('error') }}</div>
        @endif
        {{-- Validation errors --}}
        @if($errors->any())
            <div class="alert alert-danger">
                <ul class="mb-0">
                    @foreach($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        @yield('content')
    </div>
</body>
</html>
