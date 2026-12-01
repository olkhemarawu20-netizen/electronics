<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Customer Details - Electronics Shop</title>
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
            <a href="{{ route('admin.customers.index') }}" class="btn btn-outline-secondary btn-sm rounded-3">
                <i class="bi bi-arrow-left me-1"></i>Back to Customers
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
    <div class="row justify-content-center">
        <div class="col-lg-7">
            <div class="card main-card border-0">
                <div class="card-body p-4 p-sm-5">
                    <div class="d-flex flex-wrap justify-content-between align-items-center gap-3 mb-4">
                        <div>
                            <p class="text-muted small mb-1">User Management</p>
                            <h3 class="fw-semibold mb-0">Customer Details</h3>
                        </div>

                        <form action="{{ route('admin.users.toggle-status', $customer) }}" method="POST" class="mb-0">
                            @csrf
                            @method('PATCH')
                            <button type="submit"
                                    class="btn btn-sm {{ $customer->is_active ? 'btn-outline-warning' : 'btn-outline-success' }} rounded-3 px-3">
                                {{ $customer->is_active ? 'Deactivate Account' : 'Activate Account' }}
                            </button>
                        </form>
                    </div>

                    @if(session('success'))
                        <div class="alert alert-success border-0 rounded-3 d-flex align-items-center gap-2" style="background-color: #ecfdf5; color: #065f46;">
                            <i class="bi bi-check-circle-fill"></i>
                            <span>{{ session('success') }}</span>
                        </div>
                    @endif

                    <div class="row g-3">
                        <div class="col-sm-6">
                            <div class="p-3 rounded-3 bg-light">
                                <div class="small text-muted mb-1">Full Name</div>
                                <div class="fw-semibold">{{ $customer->name }}</div>
                            </div>
                        </div>

                        <div class="col-sm-6">
                            <div class="p-3 rounded-3 bg-light">
                                <div class="small text-muted mb-1">Email Address</div>
                                <div class="fw-semibold">{{ $customer->email }}</div>
                            </div>
                        </div>

                        <div class="col-sm-6">
                            <div class="p-3 rounded-3 bg-light">
                                <div class="small text-muted mb-1">Role</div>
                                <span class="badge bg-info-subtle text-info-emphasis border border-info-subtle rounded-pill px-2 py-1">
                                    {{ ucfirst($customer->role) }}
                                </span>
                            </div>
                        </div>

                        <div class="col-sm-6">
                            <div class="p-3 rounded-3 bg-light">
                                <div class="small text-muted mb-1">Account Status</div>
                                @if($customer->is_active)
                                    <span class="badge bg-success-subtle text-success border border-success-subtle rounded-pill px-2 py-1">
                                        Active
                                    </span>
                                @else
                                    <span class="badge bg-secondary-subtle text-secondary border border-secondary-subtle rounded-pill px-2 py-1">
                                        Inactive
                                    </span>
                                @endif
                            </div>
                        </div>

                        <div class="col-sm-6">
                            <div class="p-3 rounded-3 bg-light">
                                <div class="small text-muted mb-1">Registered At</div>
                                <div class="fw-medium">{{ $customer->created_at ? $customer->created_at->format('Y-m-d H:i') : '-' }}</div>
                            </div>
                        </div>

                        <div class="col-sm-6">
                            <div class="p-3 rounded-3 bg-light">
                                <div class="small text-muted mb-1">Last Updated</div>
                                <div class="fw-medium">{{ $customer->updated_at ? $customer->updated_at->format('Y-m-d H:i') : '-' }}</div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

</body>
</html>