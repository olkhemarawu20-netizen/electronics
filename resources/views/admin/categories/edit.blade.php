<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Edit Category - Electronics Shop</title>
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
        .form-control {
            padding: 0.65rem 0.9rem;
            border-radius: 10px;
            border-color: #fed7aa;
            color: #0f172a;
        }
        .form-control:focus {
            border-color: var(--accent-orange);
            box-shadow: 0 0 0 0.2rem rgba(234, 88, 12, 0.14);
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
            <a href="{{ route('admin.categories.index') }}" class="btn btn-outline-orange btn-sm px-3">
                <i class="bi bi-arrow-left me-1"></i>Back to Categories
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
    <div class="row justify-content-center">
        <div class="col-lg-7">
            <div class="card main-card">
                <div class="card-body p-4 p-sm-5">
                    <div class="mb-4">
                        <p class="small fw-semibold mb-1" style="color: var(--accent-orange-dark);">Catalog Management</p>
                        <h3 class="fw-bold mb-0" style="color: #0f172a;">Edit Category</h3>
                    </div>

                    @if($errors->any())
                        <div class="alert py-2 px-3 small rounded-3" style="background-color: #fff7ed; color: #c2410c; border: 1px solid #fdba74;">
                            <ul class="mb-0 ps-3">
                                @foreach($errors->all() as $error)
                                    <li>{{ $error }}</li>
                                @endforeach
                            </ul>
                        </div>
                    @endif

                    <form action="{{ route('admin.categories.update', $category) }}" method="POST" enctype="multipart/form-data">
                        @csrf
                        @method('PUT')

                        <div class="mb-3">
                            <label for="name" class="form-label small fw-semibold text-secondary">
                                Category Name <span style="color: var(--accent-orange);">*</span>
                            </label>
                            <input type="text"
                                   id="name"
                                   name="name"
                                   value="{{ old('name', $category->name) }}"
                                   class="form-control"
                                   required>
                        </div>

                        <div class="mb-3">
                            <label for="image" class="form-label small fw-semibold text-secondary">
                                Category Image
                            </label>
                            @if($category->image)
                                <div class="mb-2">
                                    <img src="{{ asset('storage/' . $category->image) }}" alt="{{ $category->name }}" width="80" height="80" style="object-fit: cover; border-color: #fed7aa !important;" class="rounded-3 border">
                                </div>
                            @endif
                            <input type="file"
                                   id="image"
                                   name="image"
                                   accept="image/jpg,image/jpeg,image/png,image/webp"
                                   class="form-control">
                            <div class="form-text text-muted">Leave empty to keep the current image.</div>
                        </div>

                        <div class="mb-4">
                            <label for="description" class="form-label small fw-semibold text-secondary">
                                Description
                            </label>
                            <textarea id="description"
                                      name="description"
                                      rows="4"
                                      class="form-control">{{ old('description', $category->description) }}</textarea>
                        </div>

                        <div class="d-flex justify-content-end gap-2">
                            <a href="{{ route('admin.categories.index') }}" class="btn btn-outline-orange px-4">
                                Cancel
                            </a>
                            <button type="submit" class="btn btn-orange px-4">
                                <i class="bi bi-check-circle me-1"></i>Update Category
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>

</body>
</html>