<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Repairs - Electronics Shop</title>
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
            <a href="{{ route('admin.warranties.index') }}" class="btn btn-outline-secondary btn-sm rounded-3">
                <i class="bi bi-shield-check me-1"></i>Warranties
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
                    <p class="text-muted small mb-1">Service Center & Support</p>
                    <h3 class="fw-semibold mb-0">Repair Management</h3>
                </div>

                <a href="{{ route('admin.repairs.create') }}" class="btn btn-primary px-3 py-2">
                    <i class="bi bi-wrench-adjustable me-1"></i>New Repair Ticket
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

            <form action="{{ route('admin.repairs.index') }}" method="GET" class="row g-2 mb-4">
                <div class="col-md-6">
                    <div class="input-group">
                        <span class="input-group-text bg-white border-end-0 rounded-start-3">
                            <i class="bi bi-search text-muted"></i>
                        </span>
                        <input type="text"
                               name="search"
                               value="{{ $search ?? '' }}"
                               class="form-control border-start-0 rounded-end-3"
                               placeholder="Search repair code, device, serial #, customer...">
                    </div>
                </div>

                <div class="col-md-3">
                    <select name="status" class="form-select rounded-3">
                        <option value="">All Statuses</option>
                        @foreach(['pending', 'diagnosing', 'repairing', 'completed', 'delivered', 'cancelled'] as $st)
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
                        <a href="{{ route('admin.repairs.index') }}" class="btn btn-outline-secondary rounded-3 px-3">Reset</a>
                    </div>
                @endif
            </form>

            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0">
                    <thead class="table-light">
                        <tr>
                            <th style="width: 60px;">#</th>
                            <th>Repair Code</th>
                            <th>Device & Issue</th>
                            <th>Customer</th>
                            <th class="text-end">Final Cost</th>
                            <th class="text-center">Status</th>
                            <th style="width: 150px;" class="text-end">Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($repairs as $index => $repair)
                            @php
                                $statusBadge = match($repair->status) {
                                    'completed', 'delivered' => 'bg-success-subtle text-success border-success-subtle',
                                    'repairing', 'diagnosing' => 'bg-info-subtle text-info-emphasis border-info-subtle',
                                    'cancelled' => 'bg-danger-subtle text-danger border-danger-subtle',
                                    default => 'bg-warning-subtle text-warning-emphasis border-warning-subtle',
                                };
                            @endphp
                            <tr>
                                <td>{{ $repairs->firstItem() + $index }}</td>
                                <td>
                                    <div class="fw-semibold">{{ $repair->repair_code }}</div>
                                    @if($repair->is_under_warranty)
                                        <span class="badge bg-success-subtle text-success border border-success-subtle rounded-pill">
                                            Under Warranty
                                        </span>
                                    @endif
                                </td>
                                <td>
                                    <div class="fw-medium">{{ $repair->device_name }}</div>
                                    <div class="small text-muted text-truncate" style="max-width: 260px;">
                                        {{ $repair->issue_description }}
                                    </div>
                                </td>
                                <td>
                                    <div class="fw-medium">{{ $repair->user->name ?? 'Customer' }}</div>
                                    <div class="small text-muted">{{ $repair->user->email ?? '' }}</div>
                                </td>
                                <td class="text-end fw-semibold text-primary">
                                    ${{ number_format((float)$repair->final_cost, 2) }}
                                </td>
                                <td class="text-center">
                                    <span class="badge border rounded-pill px-2 py-1 {{ $statusBadge }}">
                                        {{ ucfirst($repair->status) }}
                                    </span>
                                </td>
                                <td class="text-end">
                                    <a href="{{ route('admin.repairs.show', $repair) }}" class="btn btn-sm btn-outline-primary rounded-3">
                                        <i class="bi bi-eye"></i>
                                    </a>
                                    <form action="{{ route('admin.repairs.destroy', $repair) }}"
                                          method="POST"
                                          class="d-inline"
                                          onsubmit="return confirm('Delete this repair ticket?');">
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
                                    No repair tickets found.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            @if($repairs->hasPages())
                <div class="mt-4">
                    {{ $repairs->links() }}
                </div>
            @endif
        </div>
    </div>
</div>

</body>
</html>