<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Payment Details - {{ $payment->payment_reference }}</title>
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
        .qr-box {
            background: #f8fafc;
            border: 1px dashed #cbd5e1;
            border-radius: 14px;
            padding: 1.25rem;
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
            <a href="{{ route('admin.payments.index') }}" class="btn btn-outline-secondary btn-sm rounded-3">
                <i class="bi bi-arrow-left me-1"></i>Payment History
            </a>
            @if($payment->order)
                <a href="{{ route('admin.orders.show', $payment->order) }}" class="btn btn-outline-primary btn-sm rounded-3">
                    <i class="bi bi-receipt me-1"></i>View Order
                </a>
            @endif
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
                $methodLabel = match($payment->payment_method) {
                    'cash' => 'Cash',
                    'bank_transfer' => 'Bank Transfer',
                    'khqr' => 'KHQR / QR Code',
                    default => ucfirst((string)$payment->payment_method),
                };
                $statusBadge = match($payment->status) {
                    'paid' => 'bg-success-subtle text-success border-success-subtle',
                    'failed' => 'bg-danger-subtle text-danger border-danger-subtle',
                    'refunded' => 'bg-secondary-subtle text-secondary border-secondary-subtle',
                    default => 'bg-warning-subtle text-warning-emphasis border-warning-subtle',
                };
            @endphp

            <div class="d-flex flex-wrap justify-content-between align-items-start gap-3 mb-4">
                <div>
                    <p class="text-muted small mb-1">Billing & Transactions</p>
                    <div class="d-flex align-items-center gap-2">
                        <h3 class="fw-semibold mb-0">{{ $payment->payment_reference }}</h3>
                        <span class="badge border rounded-pill px-3 py-1 {{ $statusBadge }}">
                            {{ ucfirst($payment->status) }}
                        </span>
                    </div>
                    <div class="text-muted small mt-1">
                        Created: {{ $payment->created_at ? $payment->created_at->format('Y-m-d H:i') : '-' }}
                        @if($payment->paid_at)
                            | Paid At: {{ $payment->paid_at->format('Y-m-d H:i') }}
                        @endif
                    </div>
                </div>

                <form action="{{ route('admin.payments.update-status', $payment) }}" method="POST" class="d-flex flex-wrap align-items-center gap-2">
                    @csrf
                    @method('PATCH')
                    <input type="text"
                           name="transaction_id"
                           value="{{ old('transaction_id', $payment->transaction_id) }}"
                           class="form-control form-control-sm"
                           style="width: 180px;"
                           placeholder="Transaction ID">
                    <select name="status" class="form-select form-select-sm" style="width: 140px;" aria-label="Payment Status">
                        @foreach(['pending', 'paid', 'failed', 'refunded'] as $st)
                            <option value="{{ $st }}" {{ $payment->status === $st ? 'selected' : '' }}>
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

            <div class="row g-4">
                <div class="col-lg-7">
                    <div class="p-4 rounded-3 bg-light mb-4">
                        <h6 class="fw-semibold mb-3">Payment & Order Summary</h6>
                        <div class="row g-2 small">
                            <div class="col-sm-6 text-muted">Order Number:</div>
                            <div class="col-sm-6 fw-semibold text-sm-end">
                                {{ $payment->order->order_number ?? ('#' . $payment->order_id) }}
                            </div>

                            <div class="col-sm-6 text-muted">Customer:</div>
                            <div class="col-sm-6 fw-medium text-sm-end">
                                {{ $payment->order->user->name ?? 'Customer' }}
                            </div>

                            <div class="col-sm-6 text-muted">Payment Method:</div>
                            <div class="col-sm-6 fw-semibold text-sm-end">{{ $methodLabel }}</div>

                            <div class="col-sm-6 text-muted">Transaction ID:</div>
                            <div class="col-sm-6 fw-medium text-sm-end">{{ $payment->transaction_id ?: '-' }}</div>

                            <div class="col-sm-6 text-muted pt-2 border-top">Amount Paid / Due:</div>
                            <div class="col-sm-6 fw-bold fs-6 text-primary text-sm-end pt-2 border-top">
                                ${{ number_format((float)$payment->amount, 2) }}
                            </div>
                        </div>
                    </div>

                    @if($payment->notes)
                        <div class="p-3 rounded-3 bg-light mb-4">
                            <div class="small text-muted mb-1">Notes</div>
                            <div>{{ $payment->notes }}</div>
                        </div>
                    @endif

                    @if($payment->proof_image)
                        <div class="p-3 rounded-3 bg-light">
                            <div class="small text-muted mb-2">Uploaded Payment Proof</div>
                            <img src="{{ asset('storage/' . $payment->proof_image) }}"
                                 alt="Payment Proof"
                                 class="img-fluid rounded-3 border"
                                 style="max-height: 300px;">
                        </div>
                    @endif
                </div>

                <div class="col-lg-5">
                    <div class="qr-box text-center">
                        <div class="fw-semibold mb-1">{{ $methodLabel }} QR Scan</div>
                        <div class="small text-muted mb-3">
                            Scan QR payload for reference <strong>{{ $payment->payment_reference }}</strong>
                        </div>

                        <img src="https://api.qrserver.com/v1/create-qr-code/?size=200x200&data={{ urlencode($qrPayload) }}"
                             alt="Payment QR Code"
                             class="img-thumbnail rounded-3 mb-3">

                        <div class="small text-muted text-break bg-white p-2 rounded-3 border">
                            {{ $qrPayload }}
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

</body>
</html>