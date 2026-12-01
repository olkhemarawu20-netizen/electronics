<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Payment History - Electronics Shop</title>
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

        /* Fix oversized pagination icons/SVGs and prevent page stretching */
        .pagination-wrap svg,
        .pagination svg,
        nav[role="navigation"] svg {
            width: 14px !important;
            height: 14px !important;
            max-width: 14px !important;
            max-height: 14px !important;
            display: inline-block;
            vertical-align: middle;
        }
        .pagination-wrap .page-link {
            font-size: 0.875rem;
            line-height: 1.25;
            padding: 0.375rem 0.65rem;
        }
        .pagination-wrap nav[role="navigation"] {
            max-width: 100%;
            overflow-x: auto;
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
            <a href="{{ route('admin.orders.index') }}" class="btn btn-outline-secondary btn-sm rounded-3">
                <i class="bi bi-receipt me-1"></i>Orders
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
                    <p class="text-muted small mb-1">Billing &amp; Transactions</p>
                    <h3 class="fw-semibold mb-0">Payment History</h3>
                </div>

                <div class="d-flex flex-wrap align-items-center gap-3">
                    <div class="px-3 py-2 rounded-3 bg-light border">
                        <span class="small text-muted d-block">Total Paid</span>
                        <span class="fw-bold text-success">${{ number_format((float)($totalPaid ?? 0), 2) }}</span>
                    </div>

                    <a href="{{ route('admin.payments.create') }}" class="btn btn-primary px-3 py-2">
                        <i class="bi bi-credit-card me-1"></i>Record Payment
                    </a>
                </div>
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

            <form action="{{ route('admin.payments.index') }}" method="GET" class="row g-2 mb-4">
                <div class="col-md-4">
                    <div class="input-group">
                        <span class="input-group-text bg-white border-end-0 rounded-start-3">
                            <i class="bi bi-search text-muted"></i>
                        </span>
                        <input type="text"
                               name="search"
                               value="{{ $search ?? '' }}"
                               class="form-control border-start-0 rounded-end-3"
                               placeholder="Search ref, Txn ID, order #...">
                    </div>
                </div>

                <div class="col-md-3">
                    <select name="payment_method" class="form-select rounded-3">
                        <option value="">All Methods</option>
                        <option value="cash" {{ ($method ?? '') === 'cash' ? 'selected' : '' }}>Cash</option>
                        <option value="bank_transfer" {{ ($method ?? '') === 'bank_transfer' ? 'selected' : '' }}>Bank Transfer</option>
                        <option value="khqr" {{ ($method ?? '') === 'khqr' ? 'selected' : '' }}>KHQR / QR</option>
                    </select>
                </div>

                <div class="col-md-3">
                    <select name="status" class="form-select rounded-3">
                        <option value="">All Statuses</option>
                        @foreach(['pending', 'paid', 'failed', 'refunded'] as $st)
                            <option value="{{ $st }}" {{ ($status ?? '') === $st ? 'selected' : '' }}>
                                {{ ucfirst($st) }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <div class="col-auto">
                    <button type="submit" class="btn btn-outline-primary rounded-3 px-3">Filter</button>
                </div>

                @if(!empty($search) || !empty($method) || !empty($status))
                    <div class="col-auto">
                        <a href="{{ route('admin.payments.index') }}" class="btn btn-outline-secondary rounded-3 px-3">Reset</a>
                    </div>
                @endif
            </form>

            @php
                $startIndex = (is_object($payments) && method_exists($payments, 'firstItem') && $payments->firstItem())
                    ? $payments->firstItem()
                    : 1;
            @endphp

            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0">
                    <thead class="table-light">
                        <tr>
                            <th style="width: 60px;">#</th>
                            <th>Reference</th>
                            <th>Order #</th>
                            <th>Method</th>
                            <th class="text-end">Amount</th>
                            <th class="text-center">Status</th>
                            <th>Date</th>
                            <th style="width: 150px;" class="text-end">Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($payments as $index => $payment)
                            @php
                                $methodLabel = match($payment->payment_method) {
                                    'cash' => 'Cash',
                                    'bank_transfer' => 'Bank Transfer',
                                    'khqr' => 'KHQR / QR',
                                    default => ucfirst((string)$payment->payment_method),
                                };
                                $statusBadge = match($payment->status) {
                                    'paid' => 'bg-success-subtle text-success border-success-subtle',
                                    'failed' => 'bg-danger-subtle text-danger border-danger-subtle',
                                    'refunded' => 'bg-secondary-subtle text-secondary border-secondary-subtle',
                                    default => 'bg-warning-subtle text-warning-emphasis border-warning-subtle',
                                };
                            @endphp
                            <tr>
                                <td>{{ $startIndex + $index }}</td>
                                <td>
                                    <div class="fw-semibold">{{ $payment->payment_reference }}</div>
                                    @if($payment->transaction_id)
                                        <div class="small text-muted">Txn: {{ $payment->transaction_id }}</div>
                                    @endif
                                </td>
                                <td class="fw-medium">{{ $payment->order->order_number ?? ('#' . $payment->order_id) }}</td>
                                <td>
                                    <span class="badge bg-light text-dark border rounded-pill px-2 py-1">
                                        {{ $methodLabel }}
                                    </span>
                                </td>
                                <td class="text-end fw-semibold text-primary">${{ number_format((float)$payment->amount, 2) }}</td>
                                <td class="text-center">
                                    <span class="badge border rounded-pill px-2 py-1 {{ $statusBadge }}">
                                        {{ ucfirst($payment->status) }}
                                    </span>
                                </td>
                                <td class="text-muted small">{{ $payment->created_at ? $payment->created_at->format('Y-m-d H:i') : '-' }}</td>
                                <td class="text-end">
                                    <a href="{{ route('admin.payments.show', $payment) }}" class="btn btn-sm btn-outline-primary rounded-3">
                                        <i class="bi bi-eye"></i>
                                    </a>
                                    <form action="{{ route('admin.payments.destroy', $payment) }}"
                                          method="POST"
                                          class="d-inline"
                                          onsubmit="return confirm('Delete this payment record?');">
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
                                <td colspan="8" class="text-center text-muted py-4">
                                    No payments recorded yet.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            @if(is_object($payments) && method_exists($payments, 'hasPages') && $payments->hasPages())
                <div class="mt-4 pagination-wrap">
                    {{ $payments->links() }}
                </div>
            @endif
        </div>
    </div>
</div>

</body>
</html>