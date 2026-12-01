<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Categories - Electronics Shop</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
    <style>
        :root {
            --accent-orange: #ea580c;
            --accent-orange-dark: #c2410c;
            --accent-orange-soft: #ffedd5;
        }
        body {
            background: linear-gradient(135deg, #fff7ed 0%, #ffffff 55%, #ffedd5 100%);
            color: #0f172a;
            min-height: 100vh;
        }
        .topbar {
            background-color: #ffffff;
            border-bottom: 1px solid #ffedd5;
            box-shadow: 0 2px 12px rgba(234, 88, 12, 0.05);
        }
        .brand-badge {
            width: 38px;
            height: 38px;
            border-radius: 10px;
            background-color: var(--accent-orange-soft);
            color: var(--accent-orange-dark);
            border: 1px solid #fed7aa;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            font-size: 1.15rem;
        }
        .main-card {
            border-radius: 18px;
            background: #ffffff;
            border: 1px solid #ffedd5 !important;
            box-shadow: 0 16px 36px rgba(234, 88, 12, 0.08);
        }
        .cat-thumb {
            width: 48px;
            height: 48px;
            object-fit: cover;
            border-radius: 10px;
            border: 1px solid #fed7aa;
        }
        .cat-placeholder {
            width: 48px;
            height: 48px;
            border-radius: 10px;
            background-color: #fff7ed;
            color: var(--accent-orange-dark);
            display: inline-flex;
            align-items: center;
            justify-content: center;
            border: 1px solid #fed7aa;
        }
        .btn-orange {
            border-radius: 10px;
            background-color: var(--accent-orange);
            border-color: var(--accent-orange);
            color: #ffffff;
            font-weight: 600;
        }
        .btn-orange:hover,
        .btn-orange:focus {
            background-color: var(--accent-orange-dark);
            border-color: var(--accent-orange-dark);
            color: #ffffff;
        }
        .btn-outline-orange {
            border-radius: 10px;
            border-color: #fdba74;
            color: var(--accent-orange-dark);
            background-color: #ffffff;
            font-weight: 500;
        }
        .btn-outline-orange:hover {
            background-color: #fff7ed;
            border-color: var(--accent-orange);
            color: var(--accent-orange-dark);
        }
        .table thead th {
            background-color: #fff7ed !important;
            color: #c2410c;
            border-bottom-color: #fed7aa !important;
            font-weight: 600;
        }
        .table tbody tr:hover {
            background-color: #fffaf5 !important;
        }
        .table td, .table th {
            border-color: #ffedd5;
        }
    </style>
</head>
<body>

<nav class="navbar topbar py-3">
    <div class="container">
        <a class="navbar-brand d-flex align-items-center gap-2 fw-bold text-dark" href="{{ route('dashboard') }}">
            <span class="brand-badge">
                <i class="bi bi-cpu"></i>
            </span>
            <span>Electronics Shop</span>
        </a>

        <div class="d-flex flex-wrap align-items-center gap-2">
            <a href="{{ route('dashboard') }}" class="btn btn-outline-orange btn-sm px-3">
                <i class="bi bi-speedometer2 me-1"></i>Dashboard
            </a>
            <form action="{{ route('logout') }}" method="POST" class="mb-0">
                @csrf
                <button type="submit" class="btn btn-outline-orange btn-sm px-3">
                    <i class="bi bi-box-arrow-right me-1"></i>Logout
                </button>
            </form>
        </div>
    </div>
</nav>

<div class="container py-5">
    <div class="card main-card">
        <div class="card-body p-4 p-sm-5">
            <div class="d-flex flex-wrap justify-content-between align-items-center gap-3 mb-4">
                <div>
                    <p class="small fw-semibold mb-1" style="color: var(--accent-orange-dark);">Catalog Management</p>
                    <h3 class="fw-bold mb-0" style="color: #0f172a;">Categories</h3>
                </div>
                <a href="{{ route('admin.categories.create') }}" class="btn btn-orange px-3">
                    <i class="bi bi-plus-lg me-1"></i>Add Category
                </a>
            </div>

            @if(session('success'))
                <div class="alert border-0 rounded-3 d-flex align-items-center gap-2" style="background-color: #fff7ed; color: #c2410c; border: 1px solid #fdba74 !important;">
                    <i class="bi bi-check-circle-fill"></i>
                    <span>{{ session('success') }}</span>
                </div>
            @endif

            <div class="table-responsive">
                <table class="table align-middle table-hover mb-0">
                    <thead>
                        <tr>
                            <th style="width: 70px;">Image</th>
                            <th>Name</th>
                            <th>Description</th>
                            <th class="text-end" style="width: 170px;">Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        @if($categories->count() > 0)
                            @foreach($categories as $category)
                                <tr>
                                    <td>
                                        @if($category->image)
                                            <img src="{{ asset('storage/' . $category->image) }}" alt="{{ $category->name }}" class="cat-thumb">
                                        @else
                                            <span class="cat-placeholder">
                                                <i class="bi bi-image"></i>
                                            </span>
                                        @endif
                                    </td>
                                    <td class="fw-semibold" style="color: #0f172a;">{{ $category->name }}</td>
                                    <td class="text-muted small">{{ $category->description ?: '-' }}</td>
                                    <td class="text-end">
                                        <a href="{{ route('admin.categories.edit', $category) }}" class="btn btn-sm btn-outline-orange rounded-3 me-1" title="Edit">
                                            <i class="bi bi-pencil"></i>
                                        </a>
                                        <form action="{{ route('admin.categories.destroy', $category) }}" method="POST" class="d-inline" onsubmit="return confirm('Delete this category?');">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="btn btn-sm btn-outline-orange rounded-3" title="Delete">
                                                <i class="bi bi-trash"></i>
                                            </button>
                                        </form>
                                    </td>
                                </tr>
                            @endforeach
                        @else
                            <tr>
                                <td colspan="4" class="text-center text-muted py-4">No categories found.</td>
                            </tr>
                        @endif
                    </tbody>
                </table>
            </div>

            @if($categories->hasPages())
                <div class="mt-4">
                    {{ $categories->links() }}
                </div>
            @endif
        </div>
    </div>
</div>

</body>
</html>