<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Reports - Electronics Shop</title>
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
        <div class="d-flex gap-2">
            <a href="{{ route('dashboard') }}" class="btn btn-outline-secondary btn-sm rounded-3">
                <i class="bi bi-speedometer2 me-1"></i>Dashboard
            </a>
            <button type="button" onclick="window.print()" class="btn btn-primary btn-sm rounded-3">
                <i class="bi bi-printer me-1"></i>Print Report
            </button>
        </div>
    </div>
</nav>

<div class="container py-5">
    <div class="mb-4">
        <p class="text-muted small mb-1">Analytics &amp; Summary</p>
        <h3 class="fw-semibold mb-0">System Reports</h3>
    </div>

    <div class="row g-3 mb-4">
        <div class="col-md-3">
            <div class="card main-card border-0 p-3">
                <div class="small text-muted">Total Paid Revenue</div>
                <div class="fs-4 fw-bold text-primary mt-1">${{ number_format($totalRevenue ?? 0, 2) }}</div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card main-card border-0 p-3">
                <div class="small text-muted">Total Orders</div>
                <div class="fs-4 fw-bold mt-1">{{ $ordersCount ?? 0 }}</div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card main-card border-0 p-3">
                <div class="small text-muted">Warranties (Active / Expired)</div>
                <div class="fs-4 fw-bold text-success mt-1">
                    {{ $activeWarrantiesCount ?? 0 }} / <span class="text-warning">{{ $expiredWarrantiesCount ?? 0 }}</span>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card main-card border-0 p-3">
                <div class="small text-muted">Repair Tickets</div>
                <div class="fs-4 fw-bold mt-1">{{ $repairsCount ?? 0 }}</div>
            </div>
        </div>
    </div>

    <div class="card main-card border-0 mb-4">
        <div class="card-body p-4">
            <h5 class="fw-semibold mb-3">Recent Orders</h5>
            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0">
                    <thead class="table-light">
                        <tr>
                            <th>Order #</th>
                            <th>Status</th>
                            <th class="text-end">Total</th>
                            <th>Date</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($recentOrders ?? [] as $order)
                            @php
                                $orderAmount = (float) (
                                    $order->total
                                    ?? $order->total_amount
                                    ?? $order->grand_total
                                    ?? $order->subtotal
                                    ?? 0
                                );
                                if ($orderAmount <= 0 && \Illuminate\Support\Facades\Schema::hasTable('payments')) {
                                    $orderAmount = (float) \App\Models\Payment::where('order_id', $order->id)->sum('amount');
                                }
                            @endphp
                            <tr>
                                <td class="fw-medium">{{ $order->order_number ?? ('#' . $order->id) }}</td>
                                <td>
                                    <span class="badge bg-secondary-subtle text-secondary border">
                                        {{ $order->status ?? 'pending' }}
                                    </span>
                                </td>
                                <td class="text-end fw-semibold">${{ number_format($orderAmount, 2) }}</td>
                                <td class="small text-muted">{{ optional($order->created_at)->format('Y-m-d') }}</td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="4" class="text-center text-muted py-3">No orders found.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <div class="card main-card border-0">
        <div class="card-body p-4">
            <h5 class="fw-semibold mb-3">Recent Warranties</h5>
            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0">
                    <thead class="table-light">
                        <tr>
                            <th>Code</th>
                            <th>Product</th>
                            <th>Serial</th>
                            <th>Status</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($recentWarranties ?? [] as $w)
                            <tr>
                                <td class="fw-medium">{{ $w->warranty_code ?? ('#' . $w->id) }}</td>
                                <td>{{ $w->product->name ?? ('Product #' . ($w->product_id ?? '')) }}</td>
                                <td class="small text-muted">{{ $w->serial_number ?? '-' }}</td>
                                <td>
                                    <span class="badge bg-success-subtle text-success border">
                                        {{ $w->status ?? 'active' }}
                                    </span>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="4" class="text-center text-muted py-3">No warranties found.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>

</body>
</html>