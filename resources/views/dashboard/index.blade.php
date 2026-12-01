<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Dashboard - Electronics Shop</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
    <script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.3/dist/chart.umd.min.js"></script>
    <style>
        :root {
            --rail-bg: #ea580c;
            --rail-deep: #c2410c;
            --accent-orange: #ea580c;
            --accent-orange-dark: #c2410c;
            --accent-amber: #d97706;
            --card-bg: #ffffff;
            --text-main: #0f172a;
            --text-body: #334155;
            --text-muted: #64748b;
            --line-soft: #fed7aa;
        }
        body {
            background: linear-gradient(135deg, #fff7ed 0%, #ffffff 55%, #ffedd5 100%);
            min-height: 100vh;
            color: var(--text-main);
            font-family: system-ui, -apple-system, "Segoe UI", Roboto, sans-serif;
            font-size: 15px;
            padding: 18px;
        }
        .dashboard-frame {
            max-width: 1400px;
            margin: 0 auto;
            background: #ffffff;
            border-radius: 24px;
            border: 1px solid #ffedd5;
            box-shadow: 0 20px 50px rgba(234, 88, 12, 0.08);
            overflow: hidden;
            display: flex;
            min-height: calc(100vh - 36px);
        }

        /* Left Sidebar */
        .left-rail {
            width: 82px;
            background: linear-gradient(180deg, var(--rail-bg) 0%, var(--rail-deep) 100%);
            padding: 22px 12px;
            display: flex;
            flex-direction: column;
            align-items: center;
            gap: 14px;
            flex-shrink: 0;
            box-shadow: inset -1px 0 0 rgba(255, 255, 255, 0.12);
        }
        .profile-badge {
            width: 50px;
            height: 50px;
            border-radius: 50%;
            background: #ffffff;
            color: var(--accent-orange-dark);
            border: 2.5px solid #fed7aa;
            font-weight: 800;
            font-size: 1.05rem;
            letter-spacing: 0.5px;
            display: flex;
            align-items: center;
            justify-content: center;
            margin-bottom: 8px;
            box-shadow: 0 8px 18px rgba(15, 23, 42, 0.18);
        }
        .rail-link {
            position: relative;
            width: 46px;
            height: 46px;
            border-radius: 14px;
            color: #ffffff !important;
            opacity: 0.85;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            text-decoration: none;
            font-size: 1.28rem;
            border: 1px solid transparent;
            background: transparent;
            transition: all 0.18s ease;
        }
        .rail-link i {
            color: #ffffff !important;
            line-height: 1;
        }
        .rail-link:hover {
            opacity: 1;
            background: rgba(255, 255, 255, 0.18);
            border-color: rgba(255, 255, 255, 0.28);
            transform: translateY(-2px);
        }
        .rail-link.active {
            opacity: 1;
            background: #ffffff;
            color: var(--accent-orange-dark) !important;
            border-color: #ffffff;
            box-shadow: 0 8px 18px rgba(15, 23, 42, 0.16);
        }
        .rail-link.active i {
            color: var(--accent-orange-dark) !important;
        }
        .rail-link.active::before {
            content: "";
            position: absolute;
            left: -12px;
            top: 50%;
            transform: translateY(-50%);
            width: 4px;
            height: 22px;
            border-radius: 0 6px 6px 0;
            background: #ffffff;
        }
        .rail-divider {
            width: 28px;
            height: 1px;
            background: rgba(255, 255, 255, 0.24);
            margin: 2px 0;
        }
        .rail-bottom {
            margin-top: auto;
        }
        .rail-logout:hover {
            background: rgba(255, 255, 255, 0.28) !important;
            border-color: #ffffff !important;
        }

        /* Content Area */
        .content-pane {
            flex: 1;
            padding: 28px 30px 34px;
            display: flex;
            flex-direction: column;
            gap: 24px;
            background: #fffdfb;
        }
        .panel-card {
            background: var(--card-bg);
            border: 1px solid #ffedd5;
            border-radius: 18px;
            padding: 22px;
            box-shadow: 0 6px 20px rgba(234, 88, 12, 0.04);
            height: 100%;
        }
        .card-heading {
            font-size: 1.02rem;
            font-weight: 700;
            color: var(--text-main);
            margin-bottom: 3px;
        }
        .card-note {
            font-size: 0.86rem;
            color: var(--text-muted);
        }
        .chip-tag {
            font-size: 0.78rem;
            font-weight: 700;
            padding: 4px 12px;
            border-radius: 999px;
            background: #ffedd5;
            color: var(--accent-orange-dark);
        }
        .chip-tag-soft {
            background: #fff7ed;
            color: var(--accent-orange);
            border: 1px solid #fed7aa;
        }

        /* Search Box */
        .search-box {
            background: #ffffff;
            border: 1px solid #fed7aa;
            border-radius: 999px;
            padding: 4px 6px 4px 16px;
            display: flex;
            align-items: center;
            width: 260px;
        }
        .search-box:focus-within {
            border-color: var(--accent-orange);
            box-shadow: 0 0 0 3px rgba(234, 88, 12, 0.12);
        }
        .search-box input {
            border: 0;
            outline: none;
            background: transparent;
            font-size: 0.9rem;
            width: 100%;
            color: var(--text-main);
        }
        .search-btn {
            width: 34px;
            height: 34px;
            border-radius: 50%;
            border: 0;
            background: var(--accent-orange);
            color: #ffffff;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            flex-shrink: 0;
        }
        .search-btn:hover {
            background: var(--accent-orange-dark);
        }

        /* Calendar */
        .mini-cal {
            display: grid;
            grid-template-columns: repeat(7, 1fr);
            gap: 6px;
            text-align: center;
            font-size: 0.86rem;
        }
        .cal-head {
            color: var(--accent-orange-dark);
            font-weight: 700;
            font-size: 0.8rem;
            padding-bottom: 4px;
        }
        .cal-cell {
            padding: 7px 0;
            border-radius: 9px;
            color: var(--text-body);
            font-weight: 500;
        }
        .cal-cell.is-today {
            background: var(--accent-orange);
            color: #ffffff;
            font-weight: 700;
            box-shadow: 0 4px 10px rgba(234, 88, 12, 0.28);
        }

        /* Progress Bars */
        .progress-track {
            height: 9px;
            border-radius: 999px;
            background: #ffedd5;
            overflow: hidden;
        }
        .progress-fill-orange {
            height: 100%;
            background: var(--accent-orange);
            border-radius: 999px;
        }
        .progress-fill-amber {
            height: 100%;
            background: var(--accent-amber);
            border-radius: 999px;
        }

        /* Module Cards */
        .module-tile {
            display: flex;
            align-items: center;
            gap: 14px;
            background: #ffffff;
            border: 1px solid #ffedd5;
            border-radius: 16px;
            padding: 16px 18px;
            text-decoration: none;
            color: var(--text-main);
            box-shadow: 0 4px 12px rgba(234, 88, 12, 0.03);
            transition: transform 0.15s ease, box-shadow 0.15s ease, border-color 0.15s ease;
            height: 100%;
        }
        .module-tile:hover {
            transform: translateY(-2px);
            border-color: var(--accent-orange);
            box-shadow: 0 10px 22px rgba(234, 88, 12, 0.12);
            color: var(--accent-orange-dark);
        }
        .module-icon-wrap {
            width: 46px;
            height: 46px;
            border-radius: 12px;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            font-size: 1.25rem;
            flex-shrink: 0;
            background: #ffedd5;
            color: var(--accent-orange-dark);
        }
        .module-title {
            font-size: 0.98rem;
            font-weight: 700;
            line-height: 1.25;
        }
        .module-desc {
            font-size: 0.84rem;
            color: var(--text-muted);
            margin-top: 2px;
        }

        @media (max-width: 767.98px) {
            body { padding: 10px; }
            .dashboard-frame { flex-direction: column; border-radius: 18px; }
            .left-rail {
                width: 100%;
                flex-direction: row;
                justify-content: space-between;
                padding: 12px 16px;
                overflow-x: auto;
            }
            .profile-badge { margin-bottom: 0; }
            .rail-bottom { margin-top: 0; }
            .rail-divider { display: none; }
            .rail-link.active::before { display: none; }
            .content-pane { padding: 18px; gap: 20px; }
            .search-box { width: 100%; }
        }
    </style>
</head>
<body>

@php
    $hasOrders = \Illuminate\Support\Facades\Schema::hasTable('orders');
    $hasPayments = \Illuminate\Support\Facades\Schema::hasTable('payments');
    $hasWarranties = \Illuminate\Support\Facades\Schema::hasTable('warranties');
    $hasRepairs = \Illuminate\Support\Facades\Schema::hasTable('repairs');
    $hasProducts = \Illuminate\Support\Facades\Schema::hasTable('products');

    $ordersCount = $hasOrders ? \App\Models\Order::count() : 0;
    $productsCount = $hasProducts ? \App\Models\Product::count() : 0;
    $repairsCount = $hasRepairs ? \App\Models\Repair::count() : 0;
    $activeWarranties = ($hasWarranties && \Illuminate\Support\Facades\Schema::hasColumn('warranties', 'status'))
        ? \App\Models\Warranty::where('status', 'active')->count()
        : 0;

    $paidRevenue = 0;
    if ($hasPayments && \Illuminate\Support\Facades\Schema::hasColumn('payments', 'amount')) {
        $pq = \App\Models\Payment::query();
        if (\Illuminate\Support\Facades\Schema::hasColumn('payments', 'status')) {
            $pq->where('status', 'paid');
        }
        $paidRevenue = (float) $pq->sum('amount');
    } elseif ($hasOrders && \Illuminate\Support\Facades\Schema::hasColumn('orders', 'total')) {
        $paidRevenue = (float) \App\Models\Order::sum('total');
    }

    $userName = auth()->user()->name ?? 'Administrator';
    $userInitials = strtoupper(substr($userName, 0, 2));
@endphp

<div class="dashboard-frame">
    <!-- Sidebar -->
    <aside class="left-rail">
        <div class="profile-badge" title="{{ $userName }}">
            {{ $userInitials }}
        </div>

        <a href="{{ route('dashboard') }}" class="rail-link {{ request()->routeIs('dashboard') ? 'active' : '' }}" title="Dashboard">
            <i class="bi {{ request()->routeIs('dashboard') ? 'bi-grid-1x2-fill' : 'bi-grid-1x2' }}"></i>
        </a>

        <a href="{{ route('admin.orders.index') }}" class="rail-link {{ request()->routeIs('admin.orders.*') ? 'active' : '' }}" title="Orders & Sales">
            <i class="bi {{ request()->routeIs('admin.orders.*') ? 'bi-receipt-cutoff' : 'bi-receipt' }}"></i>
        </a>

        <a href="{{ route('admin.products.index') }}" class="rail-link {{ request()->routeIs('admin.products.*') ? 'active' : '' }}" title="Products">
            <i class="bi {{ request()->routeIs('admin.products.*') ? 'bi-box-seam-fill' : 'bi-box-seam' }}"></i>
        </a>

        <a href="{{ route('admin.payments.index') }}" class="rail-link {{ request()->routeIs('admin.payments.*') ? 'active' : '' }}" title="Payments">
            <i class="bi {{ request()->routeIs('admin.payments.*') ? 'bi-credit-card-2-front-fill' : 'bi-credit-card-2-front' }}"></i>
        </a>

        <a href="{{ route('admin.warranties.index') }}" class="rail-link {{ request()->routeIs('admin.warranties.*') ? 'active' : '' }}" title="Warranties">
            <i class="bi {{ request()->routeIs('admin.warranties.*') ? 'bi-shield-check-fill' : 'bi-shield-check' }}"></i>
        </a>

        <a href="{{ route('admin.repairs.index') }}" class="rail-link {{ request()->routeIs('admin.repairs.*') ? 'active' : '' }}" title="Repairs">
            <i class="bi {{ request()->routeIs('admin.repairs.*') ? 'bi-wrench-adjustable-circle-fill' : 'bi-wrench-adjustable' }}"></i>
        </a>

        <a href="{{ route('admin.reports.index') }}" class="rail-link {{ request()->routeIs('admin.reports.*') ? 'active' : '' }}" title="Reports">
            <i class="bi {{ request()->routeIs('admin.reports.*') ? 'bi-bar-chart-line-fill' : 'bi-bar-chart-line' }}"></i>
        </a>

        <div class="rail-divider"></div>

        <form action="{{ route('logout') }}" method="POST" class="rail-bottom mb-0">
            @csrf
            <button type="submit" class="rail-link rail-logout" title="Logout">
                <i class="bi bi-box-arrow-right"></i>
            </button>
        </form>
    </aside>

    <!-- Main Content -->
    <main class="content-pane">
        <!-- Header -->
        <div class="d-flex flex-wrap justify-content-between align-items-center gap-3">
            <div>
                <h3 class="fw-bold mb-1" style="color: #0f172a;">Welcome, {{ $userName }}</h3>
                <div class="card-note">Electronics Shop Dashboard &bull; {{ now()->format('l, M d, Y') }}</div>
            </div>

            <div class="d-flex align-items-center gap-2 flex-wrap">
                <div class="search-box">
                    <input type="text" id="moduleFilterInput" placeholder="Search module..." onkeyup="filterModuleTiles()">
                    <button type="button" class="search-btn" onclick="filterModuleTiles()">
                        <i class="bi bi-search"></i>
                    </button>
                </div>
                @if(\Illuminate\Support\Facades\Route::has('home'))
                    <a href="{{ route('home') }}" class="btn bg-white rounded-pill px-3 py-2 fw-semibold text-decoration-none" style="font-size: 0.9rem; border: 1px solid #fed7aa; color: #c2410c;">
                        <i class="bi bi-shop me-1"></i>Shop
                    </a>
                @endif
            </div>
        </div>

        <!-- Row 1: Key Metrics + Calendar + Target -->
        <div class="row g-4">
            <!-- KPIs -->
            <div class="col-md-6 col-xl-4 d-flex flex-column gap-4">
                <div class="panel-card">
                    <div class="d-flex justify-content-between align-items-center mb-2">
                        <span class="card-heading">Total Paid Revenue</span>
                        <span class="chip-tag">Revenue</span>
                    </div>
                    <div class="fs-2 fw-bold" style="color: var(--accent-orange-dark);">
                        ${{ number_format($paidRevenue, 2) }}
                    </div>
                    <div class="card-note mt-1">Confirmed payments across store orders</div>
                </div>

                <div class="panel-card">
                    <div class="d-flex justify-content-between align-items-center mb-2">
                        <span class="card-heading">Orders &amp; Inventory</span>
                        <span class="chip-tag chip-tag-soft">Summary</span>
                    </div>
                    <div class="d-flex align-items-center justify-content-between gap-3 mt-2">
                        <div>
                            <div class="fs-3 fw-bold" style="color: var(--accent-orange);">{{ $ordersCount }}</div>
                            <div class="card-note">Orders</div>
                        </div>
                        <div class="vr"></div>
                        <div>
                            <div class="fs-3 fw-bold text-dark">{{ $productsCount }}</div>
                            <div class="card-note">Products</div>
                        </div>
                        <div class="vr"></div>
                        <div>
                            <div class="fs-3 fw-bold text-dark">{{ $repairsCount }}</div>
                            <div class="card-note">Repairs</div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Calendar -->
            <div class="col-md-6 col-xl-4">
                <div class="panel-card d-flex flex-column justify-content-between">
                    <div class="d-flex justify-content-between align-items-center mb-3">
                        <span class="card-heading">{{ now()->format('F Y') }}</span>
                        <span class="chip-tag">Calendar</span>
                    </div>

                    <div class="mini-cal">
                        <div class="cal-head">Su</div>
                        <div class="cal-head">Mo</div>
                        <div class="cal-head">Tu</div>
                        <div class="cal-head">We</div>
                        <div class="cal-head">Th</div>
                        <div class="cal-head">Fr</div>
                        <div class="cal-head">Sa</div>

                        @php
                            $daysInMonth = now()->daysInMonth;
                            $firstDayOfWeek = now()->copy()->startOfMonth()->dayOfWeek;
                            $todayDay = (int) now()->format('j');
                        @endphp

                        @for($blank = 0; $blank < $firstDayOfWeek; $blank++)
                            <div class="cal-cell"></div>
                        @endfor

                        @for($d = 1; $d <= $daysInMonth; $d++)
                            <div class="cal-cell {{ $d === $todayDay ? 'is-today' : '' }}">{{ $d }}</div>
                        @endfor
                    </div>
                </div>
            </div>

            <!-- Target & Status -->
            <div class="col-md-12 col-xl-4">
                <div class="panel-card d-flex flex-column justify-content-between">
                    <div class="d-flex justify-content-between align-items-center mb-2">
                        <span class="card-heading">Target &amp; Warranty</span>
                        <a href="{{ route('admin.reports.index') }}" class="fw-semibold text-decoration-none" style="color: var(--accent-orange-dark); font-size: 0.9rem;">
                            Full Report &rarr;
                        </a>
                    </div>

                    <div class="d-flex align-items-center gap-3 my-2">
                        <div style="width: 86px; height: 86px; position: relative; flex-shrink: 0;">
                            <canvas id="targetDonut"></canvas>
                            <div class="position-absolute top-50 start-50 translate-middle fw-bold" style="color: var(--accent-orange-dark); font-size: 0.95rem;">
                                75%
                            </div>
                        </div>
                        <div class="flex-grow-1">
                            <div class="mb-3">
                                <div class="d-flex justify-content-between mb-1" style="font-size: 0.88rem;">
                                    <span class="text-secondary fw-medium">Active Warranties</span>
                                    <span class="fw-bold text-dark">{{ $activeWarranties }}</span>
                                </div>
                                <div class="progress-track">
                                    <div class="progress-fill-orange" style="width: {{ min(100, max(20, $activeWarranties * 15)) }}%;"></div>
                                </div>
                            </div>
                            <div>
                                <div class="d-flex justify-content-between mb-1" style="font-size: 0.88rem;">
                                    <span class="text-secondary fw-medium">Total Orders</span>
                                    <span class="fw-bold text-dark">{{ $ordersCount }}</span>
                                </div>
                                <div class="progress-track">
                                    <div class="progress-fill-amber" style="width: {{ min(100, max(20, $ordersCount * 5)) }}%;"></div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="card-note pt-2 border-top" style="border-color: #ffedd5 !important;">
                        Quick summary of sales, payments, warranty &amp; repairs.
                    </div>
                </div>
            </div>
        </div>

        <!-- Row 2: Charts -->
        <div class="row g-4">
            <div class="col-lg-7">
                <div class="panel-card">
                    <div class="d-flex justify-content-between align-items-center mb-3">
                        <div>
                            <div class="card-heading">Sales &amp; Orders Trend</div>
                            <div class="card-note">Recent 6-period performance overview</div>
                        </div>
                        <span class="chip-tag">Activity</span>
                    </div>
                    <div style="height: 210px;">
                        <canvas id="trendLineChart"></canvas>
                    </div>
                </div>
            </div>

            <div class="col-lg-5">
                <div class="panel-card">
                    <div class="d-flex justify-content-between align-items-center mb-3">
                        <div>
                            <div class="card-heading">Weekly Distribution</div>
                            <div class="card-note">Orders vs activity by day</div>
                        </div>
                        <span class="chip-tag chip-tag-soft">Weekly</span>
                    </div>
                    <div style="height: 210px;">
                        <canvas id="weeklyBarChart"></canvas>
                    </div>
                </div>
            </div>
        </div>

        <!-- Row 3: Modules -->
        <div>
            <div class="d-flex justify-content-between align-items-center mb-3">
                <span class="card-heading">System Modules</span>
                <span class="card-note fw-semibold">9 Modules</span>
            </div>

            <div class="row g-3" id="moduleTilesGrid">
                <div class="col-sm-6 col-md-4 col-lg-3 module-tile-col" data-search="categories">
                    <a href="{{ route('admin.categories.index') }}" class="module-tile">
                        <div class="module-icon-wrap"><i class="bi bi-tags"></i></div>
                        <div>
                            <div class="module-title">Categories</div>
                            <div class="module-desc">Categories &amp; images</div>
                        </div>
                    </a>
                </div>

                <div class="col-sm-6 col-md-4 col-lg-3 module-tile-col" data-search="products">
                    <a href="{{ route('admin.products.index') }}" class="module-tile">
                        <div class="module-icon-wrap"><i class="bi bi-box-seam"></i></div>
                        <div>
                            <div class="module-title">Products</div>
                            <div class="module-desc">Prices &amp; stock</div>
                        </div>
                    </a>
                </div>

                <div class="col-sm-6 col-md-4 col-lg-3 module-tile-col" data-search="staff">
                    <a href="{{ route('admin.staff.index') }}" class="module-tile">
                        <div class="module-icon-wrap"><i class="bi bi-person-badge"></i></div>
                        <div>
                            <div class="module-title">Staff</div>
                            <div class="module-desc">Staff accounts</div>
                        </div>
                    </a>
                </div>

                <div class="col-sm-6 col-md-4 col-lg-3 module-tile-col" data-search="customers">
                    <a href="{{ route('admin.customers.index') }}" class="module-tile">
                        <div class="module-icon-wrap"><i class="bi bi-people"></i></div>
                        <div>
                            <div class="module-title">Customers</div>
                            <div class="module-desc">Customer profiles</div>
                        </div>
                    </a>
                </div>

                <div class="col-sm-6 col-md-4 col-lg-3 module-tile-col" data-search="orders sales">
                    <a href="{{ route('admin.orders.index') }}" class="module-tile">
                        <div class="module-icon-wrap"><i class="bi bi-receipt"></i></div>
                        <div>
                            <div class="module-title">Orders &amp; Sales</div>
                            <div class="module-desc">Orders &amp; sales</div>
                        </div>
                    </a>
                </div>

                <div class="col-sm-6 col-md-4 col-lg-3 module-tile-col" data-search="payments">
                    <a href="{{ route('admin.payments.index') }}" class="module-tile">
                        <div class="module-icon-wrap"><i class="bi bi-credit-card"></i></div>
                        <div>
                            <div class="module-title">Payments</div>
                            <div class="module-desc">Cash, Bank &amp; KHQR</div>
                        </div>
                    </a>
                </div>

                <div class="col-sm-6 col-md-4 col-lg-3 module-tile-col" data-search="warranties">
                    <a href="{{ route('admin.warranties.index') }}" class="module-tile">
                        <div class="module-icon-wrap"><i class="bi bi-shield-check"></i></div>
                        <div>
                            <div class="module-title">Warranties</div>
                            <div class="module-desc">Warranty &amp; expiry</div>
                        </div>
                    </a>
                </div>

                <div class="col-sm-6 col-md-4 col-lg-3 module-tile-col" data-search="repairs">
                    <a href="{{ route('admin.repairs.index') }}" class="module-tile">
                        <div class="module-icon-wrap"><i class="bi bi-tools"></i></div>
                        <div>
                            <div class="module-title">Repairs</div>
                            <div class="module-desc">Tickets &amp; service</div>
                        </div>
                    </a>
                </div>

                <div class="col-sm-6 col-md-4 col-lg-3 module-tile-col" data-search="reports">
                    <a href="{{ route('admin.reports.index') }}" class="module-tile">
                        <div class="module-icon-wrap"><i class="bi bi-bar-chart-line"></i></div>
                        <div>
                            <div class="module-title">Reports</div>
                            <div class="module-desc">Summary &amp; print</div>
                        </div>
                    </a>
                </div>
            </div>
        </div>
    </main>
</div>

<script>
    function filterModuleTiles() {
        const query = (document.getElementById('moduleFilterInput').value || '').toLowerCase().trim();
        document.querySelectorAll('.module-tile-col').forEach(col => {
            const label = (col.getAttribute('data-search') || '').toLowerCase();
            col.style.display = (!query || label.includes(query)) ? '' : 'none';
        });
    }

    document.addEventListener('DOMContentLoaded', () => {
        new Chart(document.getElementById('targetDonut'), {
            type: 'doughnut',
            data: {
                datasets: [{
                    data: [75, 25],
                    backgroundColor: ['#ea580c', '#ffedd5'],
                    borderWidth: 0
                }]
            },
            options: {
                cutout: '76%',
                responsive: true,
                maintainAspectRatio: false,
                plugins: { legend: { display: false }, tooltip: { enabled: false } }
            }
        });

        new Chart(document.getElementById('trendLineChart'), {
            type: 'line',
            data: {
                labels: ['P1', 'P2', 'P3', 'P4', 'P5', 'P6'],
                datasets: [
                    {
                        label: 'Sales',
                        data: [32, 45, 38, 56, 48, 64],
                        borderColor: '#ea580c',
                        backgroundColor: 'rgba(234, 88, 12, 0.10)',
                        tension: 0.4,
                        pointRadius: 3,
                        borderWidth: 2.5
                    },
                    {
                        label: 'Orders',
                        data: [22, 30, 40, 29, 37, 45],
                        borderColor: '#f59e0b',
                        backgroundColor: 'rgba(245, 158, 11, 0.10)',
                        tension: 0.4,
                        pointRadius: 3,
                        borderWidth: 2.5
                    }
                ]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                plugins: {
                    legend: {
                        display: true,
                        position: 'top',
                        align: 'end',
                        labels: { boxWidth: 10, usePointStyle: true, color: '#334155', font: { size: 12, weight: '600' } }
                    }
                },
                scales: {
                    x: { grid: { display: false }, ticks: { color: '#64748b', font: { size: 12 } } },
                    y: { grid: { color: '#ffedd5' }, ticks: { color: '#64748b', font: { size: 12 } } }
                }
            }
        });

        new Chart(document.getElementById('weeklyBarChart'), {
            type: 'bar',
            data: {
                labels: ['Sun', 'Mon', 'Tue', 'Wed', 'Thu', 'Fri', 'Sat'],
                datasets: [
                    {
                        label: 'Orders',
                        data: [18, 28, 24, 35, 26, 32, 21],
                        backgroundColor: '#ea580c',
                        borderRadius: 6,
                        barPercentage: 0.45
                    },
                    {
                        label: 'Activity',
                        data: [12, 20, 17, 25, 19, 24, 15],
                        backgroundColor: '#fdba74',
                        borderRadius: 6,
                        barPercentage: 0.45
                    }
                ]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                plugins: {
                    legend: {
                        display: true,
                        position: 'top',
                        align: 'end',
                        labels: { boxWidth: 10, usePointStyle: true, color: '#334155', font: { size: 12, weight: '600' } }
                    }
                },
                scales: {
                    x: { grid: { display: false }, ticks: { color: '#64748b', font: { size: 12 } } },
                    y: { grid: { color: '#ffedd5' }, ticks: { color: '#64748b', font: { size: 12 } } }
                }
            }
        });
    });
</script>
</body>
</html>