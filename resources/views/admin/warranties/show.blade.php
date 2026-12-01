<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Warranty Details - {{ $warranty->warranty_code }}</title>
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
        .form-control, .form-select {
            padding: 0.55rem 0.85rem;
            border-radius: 10px;
            border-color: #cbd5e1;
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
            <a href="{{ route('admin.warranties.index') }}" class="btn btn-outline-secondary btn-sm rounded-3">
                <i class="bi bi-arrow-left me-1"></i>Back to Warranties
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
            @php
                $statusBadge = match($warranty->status) {
                    'active' => 'bg-success-subtle text-success border-success-subtle',
                    'claimed' => 'bg-info-subtle text-info-emphasis border-info-subtle',
                    'expired' => 'bg-warning-subtle text-warning-emphasis border-warning-subtle',
                    'void' => 'bg-danger-subtle text-danger border-danger-subtle',
                    default => 'bg-secondary-subtle text-secondary border-secondary-subtle',
                };
            @endphp

            <div class="d-flex flex-wrap justify-content-between align-items-start gap-3 mb-4">
                <div>
                    <p class="text-muted small mb-1">After-Sales & Support</p>
                    <div class="d-flex align-items-center gap-2">
                        <h3 class="fw-semibold mb-0">{{ $warranty->warranty_code }}</h3>
                        <span class="badge border rounded-pill px-3 py-1 {{ $statusBadge }}">
                            {{ ucfirst($warranty->status) }}
                        </span>
                    </div>
                    <div class="text-muted small mt-1">
                        Created: {{ $warranty->created_at ? $warranty->created_at->format('Y-m-d H:i') : '-' }}
                    </div>
                </div>

                <form action="{{ route('admin.warranties.update-status', $warranty) }}" method="POST" class="d-flex align-items-center gap-2">
                    @csrf
                    @method('PATCH')
                    <select name="status" class="form-select form-select-sm" style="width: 150px;" aria-label="Warranty Status">
                        @foreach(['active', 'expired', 'claimed', 'void'] as $st)
                            <option value="{{ $st }}" {{ $warranty->status === $st ? 'selected' : '' }}>
                                {{ ucfirst($st) }}
                            </option>
                        @endforeach
                    </select>
                    <button type="submit" class="btn btn-primary btn-sm px-3">
                        Update Status
                    </button>
                </form>
            </div>

            @if(session('success'))
                <div class="alert alert-success border-0 rounded-3 d-flex align-items-center gap-2" style="background-color: #ecfdf5; color: #065f46;">
                    <i class="bi bi-check-circle-fill"></i>
                    <span>{{ session('success') }}</span>
                </div>
            @endif

            @if($errors->any())
                <div class="alert alert-danger py-2 px-3 small rounded-3">
                    <ul class="mb-0 ps-3">
                        @foreach($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <div class="row g-3 mb-4">
                <div class="col-md-6">
                    <div class="p-4 rounded-3 bg-light h-100">
                        <h6 class="fw-semibold mb-3">Product & Serial Information</h6>
                        <div class="row g-2 small">
                            <div class="col-sm-5 text-muted">Product:</div>
                            <div class="col-sm-7 fw-semibold text-sm-end">
                                {{ $warranty->product->name ?? ('Product #' . $warranty->product_id) }}
                            </div>

                            <div class="col-sm-5 text-muted">SKU:</div>
                            <div class="col-sm-7 fw-medium text-sm-end">
                                {{ $warranty->product->sku ?? '-' }}
                            </div>

                            <div class="col-sm-5 text-muted">Serial Number:</div>
                            <div class="col-sm-7 fw-semibold text-sm-end">
                                {{ $warranty->serial_number }}
                            </div>

                            @if($warranty->orderItem && $warranty->orderItem->order)
                                <div class="col-sm-5 text-muted">Order #:</div>
                                <div class="col-sm-7 fw-medium text-sm-end">
                                    {{ $warranty->orderItem->order->order_number }}
                                </div>
                            @endif
                        </div>
                    </div>
                </div>

                <div class="col-md-6">
                    <div class="p-4 rounded-3 bg-light h-100">
                        <h6 class="fw-semibold mb-3">Customer & Coverage Period</h6>
                        <div class="row g-2 small">
                            <div class="col-sm-5 text-muted">Customer:</div>
                            <div class="col-sm-7 fw-semibold text-sm-end">
                                {{ $warranty->user->name ?? 'Customer' }}
                            </div>

                            <div class="col-sm-5 text-muted">Email:</div>
                            <div class="col-sm-7 fw-medium text-sm-end">
                                {{ $warranty->user->email ?? '-' }}
                            </div>

                            <div class="col-sm-5 text-muted">Duration:</div>
                            <div class="col-sm-7 fw-medium text-sm-end">
                                {{ $warranty->warranty_months }} Months
                            </div>

                            <div class="col-sm-5 text-muted">Start Date:</div>
                            <div class="col-sm-7 fw-medium text-sm-end">
                                {{ $warranty->start_date ? $warranty->start_date->format('Y-m-d') : '-' }}
                            </div>

                            <div class="col-sm-5 text-muted pt-1 border-top">Expiry Date:</div>
                            <div class="col-sm-7 fw-bold text-primary text-sm-end pt-1 border-top">
                                {{ $warranty->expiry_date ? $warranty->expiry_date->format('Y-m-d') : '-' }}
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            @if($warranty->notes)
                <div class="p-3 rounded-3 bg-light">
                    <div class="small text-muted mb-1">Notes</div>
                    <div>{{ $warranty->notes }}</div>
                </div>
            @endif
        </div>
    </div>
</div>

</body>
</html>
