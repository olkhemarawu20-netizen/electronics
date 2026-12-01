<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Record Payment - Electronics Shop</title>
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
            padding: 0.65rem 0.9rem;
            border-radius: 10px;
            border-color: #cbd5e1;
        }
        .form-control:focus, .form-select:focus {
            border-color: #1d4ed8;
            box-shadow: 0 0 0 0.2rem rgba(29, 78, 216, 0.12);
        }
        .btn-primary {
            padding: 0.65rem 1.2rem;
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
            <a href="{{ route('admin.payments.index') }}" class="btn btn-outline-secondary btn-sm rounded-3">
                <i class="bi bi-arrow-left me-1"></i>Payment History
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
        <div class="col-lg-8">
            <div class="card main-card border-0">
                <div class="card-body p-4 p-sm-5">
                    <div class="mb-4">
                        <p class="text-muted small mb-1">Billing & Transactions</p>
                        <h3 class="fw-semibold mb-0">Record Payment</h3>
                    </div>

                    @if($errors->any())
                        <div class="alert alert-danger py-2 px-3 small rounded-3">
                            <ul class="mb-0 ps-3">
                                @foreach($errors->all() as $error)
                                    <li>{{ $error }}</li>
                                @endforeach
                            </ul>
                        </div>
                    @endif

                    <form action="{{ route('admin.payments.store') }}" method="POST" enctype="multipart/form-data">
                        @csrf

                        <div class="mb-3">
                            <label for="order_id" class="form-label small fw-medium text-secondary">Order <span class="text-danger">*</span></label>
                            <select id="order_id" name="order_id" class="form-select" required>
                                <option value="">-- Select Order --</option>
                                @foreach($orders as $order)
                                    <option value="{{ $order->id }}"
                                            data-total="{{ $order->total_amount }}"
                                            {{ (string)old('order_id', $selectedOrderId ?? '') === (string)$order->id ? 'selected' : '' }}>
                                        {{ $order->order_number }} — {{ $order->user->name ?? 'Customer' }} (Total: ${{ number_format((float)$order->total_amount, 2) }})
                                    </option>
                                @endforeach
                            </select>
                        </div>

                        <div class="row g-3 mb-3">
                            <div class="col-md-6">
                                <label for="payment_method" class="form-label small fw-medium text-secondary">Payment Method <span class="text-danger">*</span></label>
                                <select id="payment_method" name="payment_method" class="form-select" required>
                                    <option value="cash" {{ old('payment_method', 'cash') === 'cash' ? 'selected' : '' }}>Cash</option>
                                    <option value="bank_transfer" {{ old('payment_method') === 'bank_transfer' ? 'selected' : '' }}>Bank Transfer</option>
                                    <option value="khqr" {{ old('payment_method') === 'khqr' ? 'selected' : '' }}>KHQR / QR Code</option>
                                </select>
                            </div>

                            <div class="col-md-6">
                                <label for="status" class="form-label small fw-medium text-secondary">Payment Status <span class="text-danger">*</span></label>
                                <select id="status" name="status" class="form-select" required>
                                    <option value="paid" {{ old('status', 'paid') === 'paid' ? 'selected' : '' }}>Paid</option>
                                    <option value="pending" {{ old('status') === 'pending' ? 'selected' : '' }}>Pending</option>
                                    <option value="failed" {{ old('status') === 'failed' ? 'selected' : '' }}>Failed</option>
                                    <option value="refunded" {{ old('status') === 'refunded' ? 'selected' : '' }}>Refunded</option>
                                </select>
                            </div>
                        </div>

                        <div class="row g-3 mb-3">
                            <div class="col-md-6">
                                <label for="amount" class="form-label small fw-medium text-secondary">Amount ($) <span class="text-danger">*</span></label>
                                <input type="number"
                                       step="0.01"
                                       min="0.01"
                                       id="amount"
                                       name="amount"
                                       class="form-control"
                                       value="{{ old('amount', $selectedOrder->total_amount ?? '') }}"
                                       placeholder="0.00"
                                       required>
                            </div>

                            <div class="col-md-6">
                                <label for="transaction_id" class="form-label small fw-medium text-secondary">Transaction ID (Bank / KHQR Ref)</label>
                                <input type="text"
                                       id="transaction_id"
                                       name="transaction_id"
                                       class="form-control"
                                       value="{{ old('transaction_id') }}"
                                       placeholder="Optional bank/KHQR transaction ID">
                            </div>
                        </div>

                        <div class="mb-3" id="proofWrapper">
                            <label for="proof_image" class="form-label small fw-medium text-secondary">Payment Proof / Receipt Image (Bank Transfer / KHQR)</label>
                            <input type="file" id="proof_image" name="proof_image" class="form-control" accept=".jpg,.jpeg,.png,.webp">
                            <div class="form-text small text-muted">Accepted formats: JPG, JPEG, PNG, WEBP.</div>
                        </div>

                        <div class="mb-4">
                            <label for="notes" class="form-label small fw-medium text-secondary">Notes</label>
                            <textarea id="notes" name="notes" rows="3" class="form-control" placeholder="Optional payment notes...">{{ old('notes') }}</textarea>
                        </div>

                        <div class="d-flex justify-content-end gap-2">
                            <a href="{{ route('admin.payments.index') }}" class="btn btn-outline-secondary rounded-3 px-4">Cancel</a>
                            <button type="submit" class="btn btn-primary px-4">
                                <i class="bi bi-check-circle me-1"></i>Save Payment
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<script>
document.addEventListener('DOMContentLoaded', function () {
    const orderSelect = document.getElementById('order_id');
    const amountInput = document.getElementById('amount');

    if (orderSelect && amountInput) {
        orderSelect.addEventListener('change', function () {
            const selectedOption = this.options[this.selectedIndex];
            const total = selectedOption ? selectedOption.getAttribute('data-total') : '';
            if (total && !amountInput.value) {
                amountInput.value = parseFloat(total).toFixed(2);
            }
        });
    }
});
</script>
</body>
</html>