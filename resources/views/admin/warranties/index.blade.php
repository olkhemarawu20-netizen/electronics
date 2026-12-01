<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Warranties - Electronics Shop</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
    <style>
        body {
            background: linear-gradient(135deg, #f4f6f9 0%, #e9edf3 100%);
            color: #1e293b;
        }
        .topbar {
            background-color: #ffffff;
            border-bottom: 1px solid #e2e8f0;
            box-shadow: 0 2px 10px rgba(15, 23, 42, 0.04);
        }
        .brand-badge {
            width: 38px;
            height: 38px;
            border-radius: 10px;
            background-color: #eef2ff;
            color: #1d4ed8;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            font-size: 1.15rem;
        }
        .main-card {
            border-radius: 16px;
            background: #ffffff;
            box-shadow: 0 12px 32px rgba(15, 23, 42, 0.07);
        }
        .btn-primary {
            border-radius: 10px;
            background-color: #1d4ed8;
            border-color: #1d4ed8;
            font-weight: 500;
        }
        .btn-primary:hover {
            background-color: #1e40af;
            border-color: #1e40af;
        }
    </style>
</head>
<body>

<nav class="navbar topbar py-3">
    <div class="container">
        <a class="navbar-brand d-flex align-items-center gap-2 fw-semibold text-dark" href="{{ route('dashboard') }}">
            <span class="brand-badge">
                <i class="bi bi-cpu"></i>
            </span>
            <span>Electronics Shop</span>
        </a>

        <div class="d-flex flex-wrap align-items-center gap-2">
            <a href="{{ route('dashboard') }}" class="btn btn-outline-secondary btn-sm rounded-3">
                <i class="bi bi-speedometer2 me-1"></i>Dashboard
            </a>
            <a href="{{ route('admin.products.index') }}" class="btn btn-outline-secondary btn-sm rounded-3">
                <i class="bi bi-box-seam me-1"></i>Products
            </a>
            <form action="{{ route('logout') }}" method="POST" class="mb-0">
                @csrf
                <button type="submit" class="btn btn-outline-danger btn-sm rounded-3">
                    <i class="bi bi-box-arrow-right me-1"></i>Logout
                </button>
            </form>
        </div>
    </div>
</nav>

<div class="container py-5">
    <div class="card main-card border-0">
        <div class="card-body p-4 p-sm-5">
            <div class="d-flex flex-wrap justify-content-between align-items-center gap-3 mb-4">
                <div>
                    <p class="text-muted small mb-1">After-Sales & Support</p>
                    <h3 class="fw-semibold mb-0">Warranty Management</h3>
                </div>

                <a href="{{ route('admin.warranties.create') }}" class="btn btn-primary px-3 py-2">
                    <i class="bi bi-shield-plus me-1"></i>Register Warranty
                </a>
            </div>

            @if(session('success'))
                <div class="alert alert-success border-0 rounded-3 d-flex align-items-center gap-2" style="background-color: #ecfdf5; color: #065f46;">
                    <i class="bi bi-check-circle-fill"></i>
                    <span>{{ session('success') }}</span>
                </div>
            @endif

            @if(session('error'))
                <div class="alert alert-danger border-0 rounded-3 d-flex align-items-center gap-2">
                    <i class="bi bi-exclamation-triangle-fill"></i>
                    <span>{{ session('error') }}</span>
                </div>
            @endif

            <form action="{{ route('admin.warranties.index') }}" method="GET" class="row g-2 mb-4">
                <div class="col-md-6">
                    <div class="input-group">
                        <span class="input-group-text bg-white border-end-0 rounded-start-3">
                            <i class="bi bi-search text-muted"></i>
                        </span>
                        <input type="text"
                               name="search"
                               value="{{ $search ?? '' }}"
                               class="form-control border-start-0 rounded-end-3"
                               placeholder="Search code, serial #, product, or customer...">
                    </div>
                </div>

                <div class="col-md-3">
                    <select name="status" class="form-select rounded-3">
                        <option value="">All Statuses</option>
                        @foreach(['active', 'expired', 'claimed', 'void'] as $st)
                            <option value="{{ $st }}" {{ ($status ?? '') === $st ? 'selected' : '' }}>
                                {{ ucfirst($st) }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <div class="col-auto">
                    <button type="submit" class="btn btn-outline-primary rounded-3 px-3">Filter</button>
                </div>

                @if(!empty($search) || !empty($status))
                    <div class="col-auto">
                        <a href="{{ route('admin.warranties.index') }}" class="btn btn-outline-secondary rounded-3 px-3">Reset</a>
                    </div>
                @endif
            </form>

            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0">
                    <thead class="table-light">
                        <tr>
                            <th style="width: 60px;">#</th>
                            <th>Warranty Code</th>
                            <th>Product & Serial</th>
                            <th>Customer</th>
                            <th>Expiry Date</th>
                            <th class="text-center">Status</th>
                            <th style="width: 150px;" class="text-end">Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($warranties as $index => $warranty)
                            @php
                                $statusBadge = match($warranty->status) {
                                    'active' => 'bg-success-subtle text-success border-success-subtle',
                                    'claimed' => 'bg-info-subtle text-info-emphasis border-info-subtle',
                                    'expired' => 'bg-warning-subtle text-warning-emphasis border-warning-subtle',
                                    'void' => 'bg-danger-subtle text-danger border-danger-subtle',
                                    default => 'bg-secondary-subtle text-secondary border-secondary-subtle',
                                };
                            @endphp
                            <tr>
                                <td>{{ $warranties->firstItem() + $index }}</td>
                                <td class="fw-semibold">{{ $warranty->warranty_code }}</td>
                                <td>
                                    <div class="fw-medium">{{ $warranty->product->name ?? ('Product #' . $warranty->product_id) }}</div>
                                    <div class="small text-muted">S/N: {{ $warranty->serial_number }}</div>
                                </td>
                                <td>
                                    <div class="fw-medium">{{ $warranty->user->name ?? 'Customer' }}</div>
                                    <div class="small text-muted">{{ $warranty->user->email ?? '' }}</div>
                                </td>
                                <td class="small">
                                    {{ $warranty->expiry_date ? $warranty->expiry_date->format('Y-m-d') : '-' }}
                                </td>
                                <td class="text-center">
                                    <span class="badge border rounded-pill px-2 py-1 {{ $statusBadge }}">
                                        {{ ucfirst($warranty->status) }}
                                    </span>
                                </td>
                                <td class="text-end">
                                    <a href="{{ route('admin.warranties.show', $warranty) }}" class="btn btn-sm btn-outline-primary rounded-3">
                                        <i class="bi bi-eye"></i>
                                    </a>
                                    <form action="{{ route('admin.warranties.destroy', $warranty) }}"
                                          method="POST"
                                          class="d-inline"
                                          onsubmit="return confirm('Delete this warranty record?');">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn btn-sm btn-outline-danger rounded-3">
                                            <i class="bi bi-trash"></i>
                                        </button>
                                    </form>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="7" class="text-center text-muted py-4">
                                    No warranties registered yet.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            @if($warranties->hasPages())
                <div class="mt-4">
                    {{ $warranties->links() }}
                </div>
            @endif
        </div>
    </div>
</div>

</body>
</html>