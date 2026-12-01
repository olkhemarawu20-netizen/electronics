<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Orders &amp; Sales - Electronics Shop</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
    <style>
        :root {
            --bg-canvas: #f1f5f9;
            --surface: #ffffff;
            --surface-soft: #f8fafc;
            --border-subtle: #e2e8f0;
            --text-main: #0f172a;
            --text-muted: #64748b;
            --accent: #2563eb;
            --accent-soft: #eff6ff;
        }
        body {
            background: radial-gradient(circle at top right, #e0e7ff 0%, var(--bg-canvas) 45%, #eef2f6 100%);
            min-height: 100vh;
            color: var(--text-main);
            font-family: system-ui, -apple-system, "Segoe UI", Roboto, sans-serif;
        }
        .topbar {
            background: rgba(255, 255, 255, 0.92);
            backdrop-filter: blur(10px);
            border-bottom: 1px solid var(--border-subtle);
            box-shadow: 0 4px 20px rgba(15, 23, 42, 0.04);
        }
        .brand-badge {
            width: 40px;
            height: 40px;
            border-radius: 12px;
            background: linear-gradient(135deg, #2563eb 0%, #4f46e5 100%);
            color: #ffffff;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            font-size: 1.2rem;
            box-shadow: 0 6px 14px rgba(37, 99, 235, 0.25);
        }
        .glass-card {
            border-radius: 18px;
            background: var(--surface);
            border: 1px solid rgba(226, 232, 240, 0.9);
            box-shadow: 0 12px 30px rgba(15, 23, 42, 0.06);
        }
        .stat-card {
            border-radius: 16px;
            background: var(--surface);
            border: 1px solid var(--border-subtle);
            box-shadow: 0 8px 24px rgba(15, 23, 42, 0.04);
            transition: transform 0.18s ease, box-shadow 0.18s ease;
        }
        .stat-card:hover {
            transform: translateY(-2px);
            box-shadow: 0 14px 28px rgba(15, 23, 42, 0.08);
        }
        .stat-icon {
            width: 46px;
            height: 46px;
            border-radius: 13px;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            font-size: 1.3rem;
            flex-shrink: 0;
        }
        .table thead th {
            background-color: var(--surface-soft);
            color: #475569;
            font-size: 0.78rem;
            text-transform: uppercase;
            letter-spacing: 0.04em;
            font-weight: 700;
            border-bottom: 1px solid var(--border-subtle);
            padding-top: 0.85rem;
            padding-bottom: 0.85rem;
        }
        .table tbody tr {
            transition: background-color 0.15s ease;
        }
        .table tbody tr:hover {
            background-color: #f8faff;
        }
        .order-pill {
            font-family: ui-monospace, SFMono-Regular, Menlo, Monaco, Consolas, monospace;
            font-size: 0.84rem;
            background-color: #f1f5f9;
            color: #1e293b;
            padding: 0.28rem 0.55rem;
            border-radius: 8px;
            border: 1px solid #e2e8f0;
            display: inline-block;
        }
        /* ការពារកុំឱ្យ icon ឬ SVG pagination រីកធំពេក */
        svg {
            max-width: 100%;
            height: auto;
        }
        nav[role="navigation"] svg,
        .pagination svg,
        svg.w-5.h-5,
        svg.w-4.h-4 {
            width: 1rem !important;
            height: 1rem !important;
            max-width: 1rem !important;
            max-height: 1rem !important;
        }
    </style>
</head>
<body>

<nav class="navbar topbar py-3 sticky-top">
    <div class="container">
        <a class="navbar-brand d-flex align-items-center gap-2 fw-bold text-dark" href="{{ route('dashboard') }}">
            <span class="brand-badge">
                <i class="bi bi-cpu"></i>
            </span>
            <span>Electronics Shop</span>
        </a>

        <div class="d-flex align-items-center gap-2">
            <a href="{{ route('dashboard') }}" class="btn btn-outline-secondary btn-sm rounded-3 px-3">
                <i class="bi bi-speedometer2 me-1"></i>Dashboard
            </a>
            @if(\Illuminate\Support\Facades\Route::has('admin.orders.create'))
                <a href="{{ route('admin.orders.create') }}" class="btn btn-primary btn-sm rounded-3 px-3 shadow-sm">
                    <i class="bi bi-plus-lg me-1"></i>New Order
                </a>
            @endif
        </div>
    </div>
</nav>

@php
    $resolveOrderTotal = function ($ord) {
        if (isset($ord->computed_total) && (float) $ord->computed_total > 0) {
            return (float) $ord->computed_total;
        }

        $amt = (float) (
            $ord->total
            ?? $ord->total_amount
            ?? $ord->grand_total
            ?? $ord->subtotal
            ?? 0
        );

        if ($amt <= 0 && \Illuminate\Support\Facades\Schema::hasTable('payments')) {
            $amt = (float) \App\Models\Payment::where('order_id', $ord->id)->sum('amount');
        }

        if ($amt <= 0 && \Illuminate\Support\Facades\Schema::hasTable('order_items')) {
            $items = \App\Models\OrderItem::where('order_id', $ord->id)->get();
            foreach ($items as $it) {
                $line = (float) ($it->total_price ?? $it->subtotal ?? 0);
                if ($line <= 0) {
                    $line = ((float) ($it->quantity ?? 1)) * ((float) ($it->unit_price ?? $it->price ?? 0));
                }
                $amt += $line;
            }
        }

        return $amt;
    };

    $ordersCollection = isset($orders)
        ? (method_exists($orders, 'getCollection') ? $orders->getCollection() : collect($orders))
        : collect();

    $computedTotalSales = isset($totalSales) && (float) $totalSales > 0
        ? (float) $totalSales
        : $ordersCollection->sum(fn ($o) => $resolveOrderTotal($o));

    $totalOrdersCount = isset($orders) && method_exists($orders, 'total')
        ? (int) $orders->total()
        : $ordersCollection->count();

    $pendingCount = $ordersCollection->where('status', 'pending')->count();
    $paidOrCompletedCount = $ordersCollection->whereIn('status', ['paid', 'completed'])->count();
@endphp

<div class="container py-4 py-md-5">
    <div class="d-flex flex-wrap justify-content-between align-items-end gap-3 mb-4">
        <div>
            <span class="badge bg-primary-subtle text-primary border border-primary-subtle rounded-pill px-3 py-1 mb-2">
                <i class="bi bi-graph-up-arrow me-1"></i>Sales &amp; Order Management
            </span>
            <h2 class="fw-bold mb-1">Orders &amp; Sales</h2>
            <p class="text-muted small mb-0">Track customer orders, item quantities, statuses, and revenue.</p>
        </div>
    </div>

    <div class="row g-3 g-md-4 mb-4">
        <div class="col-sm-6 col-xl-4">
            <div class="stat-card p-4 h-100">
                <div class="d-flex align-items-center justify-content-between gap-3">
                    <div>
                        <div class="text-muted small fw-medium">Total Sales</div>
                        <div class="fs-3 fw-bold text-primary mt-1">${{ number_format($computedTotalSales, 2) }}</div>
                    </div>
                    <div class="stat-icon bg-primary-subtle text-primary">
                        <i class="bi bi-cash-stack"></i>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-sm-6 col-xl-4">
            <div class="stat-card p-4 h-100">
                <div class="d-flex align-items-center justify-content-between gap-3">
                    <div>
                        <div class="text-muted small fw-medium">Total Orders</div>
                        <div class="fs-3 fw-bold mt-1">{{ $totalOrdersCount }}</div>
                    </div>
                    <div class="stat-icon bg-info-subtle text-info">
                        <i class="bi bi-bag-check"></i>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-sm-12 col-xl-4">
            <div class="stat-card p-4 h-100">
                <div class="d-flex align-items-center justify-content-between gap-3">
                    <div>
                        <div class="text-muted small fw-medium">Page Status Summary</div>
                        <div class="d-flex align-items-center gap-2 mt-2">
                            <span class="badge bg-warning-subtle text-warning-emphasis border border-warning-subtle px-2 py-1">
                                Pending: {{ $pendingCount }}
                            </span>
                            <span class="badge bg-success-subtle text-success border border-success-subtle px-2 py-1">
                                Paid/Done: {{ $paidOrCompletedCount }}
                            </span>
                        </div>
                    </div>
                    <div class="stat-icon bg-success-subtle text-success">
                        <i class="bi bi-check2-circle"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="glass-card border-0">
        <div class="card-body p-4 p-md-5">
            <form method="GET" action="{{ route('admin.orders.index') }}" class="row g-2 g-md-3 mb-4">
                <div class="col-md-6">
                    <div class="input-group">
                        <span class="input-group-text bg-white border-end-0 text-muted">
                            <i class="bi bi-search"></i>
                        </span>
                        <input
                            type="text"
                            name="q"
                            value="{{ $search ?? request('q', '') }}"
                            class="form-control border-start-0 ps-0 rounded-end-3"
                            placeholder="Search by order # or customer..."
                        >
                    </div>
                </div>
                <div class="col-md-4">
                    @php $currentStatus = strtolower((string) ($status ?? request('status', 'all'))); @endphp
                    <select name="status" class="form-select rounded-3">
                        <option value="all" {{ $currentStatus === 'all' || $currentStatus === '' ? 'selected' : '' }}>All Statuses</option>
                        <option value="pending" {{ $currentStatus === 'pending' ? 'selected' : '' }}>Pending</option>
                        <option value="paid" {{ $currentStatus === 'paid' ? 'selected' : '' }}>Paid</option>
                        <option value="completed" {{ $currentStatus === 'completed' ? 'selected' : '' }}>Completed</option>
                        <option value="cancelled" {{ $currentStatus === 'cancelled' ? 'selected' : '' }}>Cancelled</option>
                    </select>
                </div>
                <div class="col-md-2 d-grid">
                    <button type="submit" class="btn btn-primary rounded-3 fw-medium">
                        <i class="bi bi-funnel me-1"></i>Filter
                    </button>
                </div>
            </form>

            <div class="table-responsive">
                <table class="table align-middle mb-0">
                    <thead>
                        <tr>
                            <th style="width: 56px;">#</th>
                            <th>Order #</th>
                            <th>Customer</th>
                            <th class="text-center">Items</th>
                            <th class="text-end">Total</th>
                            <th>Status</th>
                            <th>Date</th>
                            <th class="text-end">Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($orders ?? [] as $index => $order)
                            @php
                                $rowAmount = $resolveOrderTotal($order);
                                $itemsCount = \Illuminate\Support\Facades\Schema::hasTable('order_items')
                                    ? (int) \App\Models\OrderItem::where('order_id', $order->id)->sum('quantity')
                                    : 0;
                                if ($itemsCount <= 0 && \Illuminate\Support\Facades\Schema::hasTable('order_items')) {
                                    $itemsCount = (int) \App\Models\OrderItem::where('order_id', $order->id)->count();
                                }
                                $rowNumber = (method_exists($orders, 'firstItem') && $orders->firstItem())
                                    ? ($orders->firstItem() + $index)
                                    : ($loop->iteration);

                                $st = strtolower((string) ($order->status ?? 'pending'));
                                $badgeClass = match ($st) {
                                    'paid', 'completed' => 'bg-success-subtle text-success border-success-subtle',
                                    'cancelled', 'canceled', 'failed' => 'bg-danger-subtle text-danger border-danger-subtle',
                                    default => 'bg-warning-subtle text-warning-emphasis border-warning-subtle',
                                };
                            @endphp
                            <tr>
                                <td class="text-muted fw-medium">{{ $rowNumber }}</td>
                                <td>
                                    <span class="order-pill fw-semibold">
                                        {{ $order->order_number ?? ('#' . $order->id) }}
                                    </span>
                                </td>
                                <td>
                                    <div class="fw-semibold text-dark">
                                        {{ $order->user->name ?? $order->customer_name ?? 'Walk-in Customer' }}
                                    </div>
                                    @if(!empty($order->user->email ?? $order->customer_email ?? ''))
                                        <div class="small text-muted">
                                            {{ $order->user->email ?? $order->customer_email }}
                                        </div>
                                    @endif
                                </td>
                                <td class="text-center">
                                    <span class="badge bg-light text-dark border rounded-pill px-2.5 py-1">
                                        {{ $itemsCount }}
                                    </span>
                                </td>
                                <td class="text-end fw-bold text-dark">
                                    ${{ number_format($rowAmount, 2) }}
                                </td>
                                <td>
                                    <span class="badge border rounded-pill px-3 py-1 {{ $badgeClass }}">
                                        {{ ucfirst($order->status ?? 'pending') }}
                                    </span>
                                </td>
                                <td class="small text-muted">
                                    {{ optional($order->created_at)->format('Y-m-d H:i') }}
                                </td>
                                <td class="text-end">
                                    @if(\Illuminate\Support\Facades\Route::has('admin.orders.show'))
                                        <a href="{{ route('admin.orders.show', $order->id) }}" class="btn btn-sm btn-outline-primary rounded-3 px-2.5">
                                            <i class="bi bi-eye me-1"></i>View
                                        </a>
                                    @endif
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="8" class="text-center text-muted py-5">
                                    <i class="bi bi-inbox fs-2 d-block mb-2 opacity-50"></i>
                                    No orders found.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            @if(isset($orders) && method_exists($orders, 'links'))
                <div class="d-flex justify-content-end mt-4">
                    {{ $orders->links() }}
                </div>
            @endif
        </div>
    </div>
</div>

</body>
</html>