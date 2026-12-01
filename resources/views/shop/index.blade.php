<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Electronics Shop — Pro Tech Storefront</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
    <style>
        :root {
            --bg-page: #f4f7fb;
            --surface: #ffffff;
            --ink: #0b1324;
            --muted: #64748b;
            --accent: #0284c7;
            --accent-2: #2563eb;
            --border-soft: rgba(11, 19, 36, 0.08);
        }

        body {
            background-color: var(--bg-page);
            color: var(--ink);
            font-family: 'Plus Jakarta Sans', system-ui, -apple-system, sans-serif;
            overflow-x: hidden;
        }

        .promo-bar {
            background: linear-gradient(90deg, #070d19 0%, #0f172a 50%, #070d19 100%);
            color: #cbd5e1;
            font-size: 0.78rem;
            letter-spacing: 0.015em;
            border-bottom: 1px solid rgba(255, 255, 255, 0.06);
        }

        .glass-header {
            position: sticky;
            top: 0;
            z-index: 1020;
            background: rgba(255, 255, 255, 0.9);
            backdrop-filter: blur(18px);
            -webkit-backdrop-filter: blur(18px);
            border-bottom: 1px solid var(--border-soft);
        }

        .brand-mark {
            width: 44px;
            height: 44px;
            border-radius: 14px;
            background: linear-gradient(135deg, #0ea5e9 0%, #2563eb 100%);
            color: #fff;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            font-size: 1.3rem;
            box-shadow: 0 10px 22px rgba(37, 99, 235, 0.25);
        }

        .search-pill-wrap {
            background: #f1f5f9;
            border: 1.5px solid transparent;
            border-radius: 999px;
            padding: 0.24rem 0.24rem 0.24rem 1.05rem;
            transition: all 0.2s ease;
        }

        .search-pill-wrap:focus-within {
            background: #ffffff;
            border-color: var(--accent-2);
            box-shadow: 0 0 0 4px rgba(37, 99, 235, 0.12);
        }

        .search-pill-wrap input {
            border: 0;
            background: transparent;
            box-shadow: none !important;
            font-size: 0.9rem;
        }

        .btn-grad {
            background: linear-gradient(135deg, #0ea5e9 0%, #2563eb 100%);
            border: 0;
            color: #fff;
            font-weight: 600;
            border-radius: 999px;
            box-shadow: 0 8px 18px rgba(37, 99, 235, 0.24);
            transition: transform 0.18s ease, box-shadow 0.18s ease, filter 0.18s ease;
        }

        .btn-grad:hover {
            color: #fff;
            transform: translateY(-1px);
            filter: brightness(1.04);
            box-shadow: 0 12px 24px rgba(37, 99, 235, 0.32);
        }

        .cat-strip {
            background: #ffffff;
            border-bottom: 1px solid var(--border-soft);
        }

        .cat-pill {
            display: inline-flex;
            align-items: center;
            gap: 0.45rem;
            padding: 0.45rem 0.95rem;
            border-radius: 999px;
            font-size: 0.8rem;
            font-weight: 600;
            color: #334155;
            background: #f1f5f9;
            text-decoration: none;
            white-space: nowrap;
            transition: all 0.18s ease;
        }

        .cat-pill:hover {
            background: #e0f2fe;
            color: #0369a1;
        }

        .cat-pill.active {
            background: linear-gradient(135deg, #0ea5e9 0%, #2563eb 100%);
            color: #ffffff;
            box-shadow: 0 4px 12px rgba(37, 99, 235, 0.25);
        }

        .hero-showcase {
            border-radius: 28px;
            background:
                radial-gradient(circle at 88% 18%, rgba(56, 189, 248, 0.32), transparent 45%),
                radial-gradient(circle at 12% 88%, rgba(37, 99, 235, 0.28), transparent 45%),
                linear-gradient(135deg, #070d19 0%, #0f172a 50%, #172554 100%);
            color: #ffffff;
            position: relative;
            overflow: hidden;
            border: 1px solid rgba(255, 255, 255, 0.08);
            box-shadow: 0 24px 50px rgba(11, 19, 36, 0.18);
        }

        .hero-badge {
            background: rgba(56, 189, 248, 0.14);
            border: 1px solid rgba(125, 211, 252, 0.28);
            color: #bae6fd;
            backdrop-filter: blur(8px);
        }

        .hero-display-title {
            font-size: clamp(2rem, 4.4vw, 3.25rem);
            font-weight: 800;
            letter-spacing: -0.025em;
            line-height: 1.08;
        }

        .hero-visual-card {
            background: rgba(255, 255, 255, 0.06);
            border: 1px solid rgba(255, 255, 255, 0.14);
            backdrop-filter: blur(14px);
            border-radius: 22px;
            padding: 1.5rem;
        }

        .circle-cat-item {
            background: #ffffff;
            border: 1px solid var(--border-soft);
            border-radius: 20px;
            padding: 1rem 0.75rem;
            transition: transform 0.2s ease, box-shadow 0.2s ease, border-color 0.2s ease;
        }

        .circle-cat-item:hover {
            transform: translateY(-4px);
            border-color: rgba(37, 99, 235, 0.35);
            box-shadow: 0 14px 28px rgba(11, 19, 36, 0.07);
        }

        .circle-avatar {
            width: 68px;
            height: 68px;
            border-radius: 50%;
            margin: 0 auto 0.65rem;
            background: linear-gradient(145deg, #f0f9ff, #e0f2fe);
            display: flex;
            align-items: center;
            justify-content: center;
            overflow: hidden;
            border: 2px solid #ffffff;
            box-shadow: 0 6px 16px rgba(2, 132, 199, 0.12);
        }

        .circle-avatar img {
            width: 100%;
            height: 100%;
            object-fit: cover;
        }

        .tech-card {
            background: var(--surface);
            border: 1px solid var(--border-soft);
            border-radius: 22px;
            overflow: hidden;
            transition: transform 0.22s ease, box-shadow 0.22s ease, border-color 0.22s ease;
        }

        .tech-card:hover {
            transform: translateY(-6px);
            border-color: rgba(37, 99, 235, 0.24);
            box-shadow: 0 20px 38px rgba(11, 19, 36, 0.09);
        }

        .tech-img-box {
            height: 208px;
            background: linear-gradient(180deg, #f8fafc 0%, #eef2f6 100%);
            display: flex;
            align-items: center;
            justify-content: center;
            position: relative;
            overflow: hidden;
            cursor: pointer;
        }

        .tech-img-box img {
            max-width: 100%;
            max-height: 100%;
            object-fit: cover;
            transition: transform 0.32s ease;
        }

        .tech-card:hover .tech-img-box img {
            transform: scale(1.06);
        }

        .quick-view-pill {
            position: absolute;
            bottom: 10px;
            right: 10px;
            background: rgba(11, 19, 36, 0.78);
            color: #ffffff;
            font-size: 0.72rem;
            font-weight: 600;
            padding: 0.3rem 0.7rem;
            border-radius: 999px;
            backdrop-filter: blur(6px);
        }

        .product-view-trigger {
            cursor: pointer;
            transition: color 0.15s ease;
        }

        .product-view-trigger:hover {
            color: #0284c7 !important;
        }

        .price-tag {
            font-size: 1.15rem;
            font-weight: 800;
            color: #0284c7;
        }

        .stock-chip {
            font-size: 0.72rem;
            font-weight: 600;
            padding: 0.28rem 0.65rem;
            border-radius: 999px;
        }

        /* Product Detail Modal */
        .detail-modal-content {
            border: 0;
            border-radius: 26px;
            overflow: hidden;
            box-shadow: 0 28px 65px rgba(11, 19, 36, 0.24);
        }

        .detail-img-stage {
            background: linear-gradient(180deg, #f8fafc 0%, #eef2f6 100%);
            min-height: 300px;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 1.5rem;
        }

        .detail-img-stage img {
            max-height: 290px;
            max-width: 100%;
            object-fit: contain;
            border-radius: 16px;
        }

        /* Pro Checkout & Bank Selection */
        .cart-drawer-pro {
            width: 100% !important;
            max-width: 450px !important;
            background: #f8fafc;
        }

        .checkout-section-card {
            background: #ffffff;
            border: 1px solid var(--border-soft);
            border-radius: 18px;
            padding: 0.95rem 1rem;
            box-shadow: 0 4px 14px rgba(11, 19, 36, 0.03);
        }

        .bank-tile {
            position: relative;
            display: flex;
            align-items: center;
            gap: 10px;
            padding: 0.6rem 0.7rem;
            border-radius: 14px;
            border: 1.5px solid #e2e8f0;
            background: #ffffff;
            cursor: pointer;
            transition: all 0.16s ease;
            height: 100%;
        }

        .bank-tile:hover {
            border-color: #93c5fd;
            background: #f8fafc;
        }

        .bank-radio:checked + .bank-tile {
            border-color: #2563eb;
            background: linear-gradient(145deg, rgba(14, 165, 233, 0.08), rgba(37, 99, 235, 0.11));
            box-shadow: 0 8px 18px rgba(37, 99, 235, 0.14);
        }

        .bank-radio:checked + .bank-tile .bank-check-dot {
            opacity: 1;
            transform: scale(1);
        }

        .bank-check-dot {
            position: absolute;
            top: 7px;
            right: 7px;
            width: 17px;
            height: 17px;
            border-radius: 50%;
            background: #2563eb;
            color: #fff;
            font-size: 0.65rem;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            opacity: 0;
            transform: scale(0.7);
            transition: all 0.16s ease;
        }

        .bank-logo-box {
            width: 38px;
            height: 38px;
            border-radius: 11px;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            font-weight: 800;
            font-size: 0.72rem;
            flex-shrink: 0;
        }

        .logo-khqr { background: linear-gradient(135deg, #ef4444, #b91c1c); color: #fff; font-style: italic; }
        .logo-aba  { background: linear-gradient(135deg, #1e3a5f, #0f172a); color: #fff; }
        .logo-wing { background: linear-gradient(135deg, #a3e635, #65a30d); color: #0f172a; }
        .logo-visa { background: linear-gradient(135deg, #1d4ed8, #1e3a8a); color: #fff; font-style: italic; }
        .logo-cod  { background: linear-gradient(135deg, #0f172a, #334155); color: #fff; }

        .qr-frame-card {
            background: #ffffff;
            border: 1.5px solid #e2e8f0;
            border-radius: 18px;
            padding: 1rem;
        }

        .qr-scan-box {
            display: inline-block;
            padding: 10px;
            border-radius: 16px;
            background: #ffffff;
            border: 2px dashed rgba(37, 99, 235, 0.35);
        }

        .virtual-visa-card {
            background: linear-gradient(135deg, #0f172a 0%, #1d4ed8 55%, #0284c7 100%);
            color: #ffffff;
            border-radius: 16px;
            padding: 1rem 1.15rem;
            box-shadow: 0 12px 24px rgba(29, 78, 216, 0.25);
            margin-bottom: 0.85rem;
        }

        /* Paid Receipt Modal Styling */
        .paid-modal-content {
            border: 0;
            border-radius: 26px;
            overflow: hidden;
            box-shadow: 0 28px 65px rgba(11, 19, 36, 0.24);
        }

        .paid-hero-header {
            background: linear-gradient(135deg, #059669 0%, #10b981 55%, #0284c7 100%);
            color: #ffffff;
            padding: 2rem 1.5rem 1.75rem;
            text-align: center;
        }

        .paid-check-ring {
            width: 72px;
            height: 72px;
            border-radius: 50%;
            background: rgba(255, 255, 255, 0.2);
            border: 2px solid rgba(255, 255, 255, 0.45);
            display: inline-flex;
            align-items: center;
            justify-content: center;
            font-size: 2.2rem;
            margin-bottom: 0.85rem;
            box-shadow: 0 12px 24px rgba(0, 0, 0, 0.14);
        }

        .receipt-box {
            background: #f8fafc;
            border: 1.5px dashed #cbd5e1;
            border-radius: 18px;
            padding: 1rem 1.15rem;
        }

        /* Footer Payment Badges */
        .pay-badge {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            height: 30px;
            padding: 0 10px;
            border-radius: 6px;
            font-size: 0.72rem;
            font-weight: 800;
            letter-spacing: 0.03em;
            border: 1px solid #e2e8f0;
            background: #ffffff;
            white-space: nowrap;
        }
        .pay-khqr { background: #dc2626; color: #ffffff; border-color: #dc2626; font-style: italic; }
        .pay-visa { background: #1e3a8a; color: #ffffff; border-color: #1e3a8a; font-style: italic; }
        .pay-mc { color: #0f172a; gap: 3px; }
        .pay-mc .mc-red { width: 12px; height: 12px; border-radius: 50%; background: #ef4444; display: inline-block; }
        .pay-mc .mc-yellow { width: 12px; height: 12px; border-radius: 50%; background: #f59e0b; display: inline-block; margin-left: -7px; opacity: 0.9; }
        .pay-up { background: #0f766e; color: #ffffff; border-color: #0f766e; }
        .pay-wing { background: #84cc16; color: #1e293b; border-color: #84cc16; }
        .pay-aba { background: #1e3a5f; color: #ffffff; border-color: #1e3a5f; }
        .pay-cod { background: #f8fafc; color: #334155; font-weight: 600; gap: 5px; }

        .shop-footer {
            background: #ffffff;
            border-top: 1px solid var(--border-soft);
            color: #334155;
        }

        .shop-footer a {
            color: #334155;
            text-decoration: none;
        }

        .shop-footer a:hover {
            color: #0284c7;
        }

        @media print {
            body > *:not(#paidReceiptModal) {
                display: none !important;
            }
            #paidReceiptModal .modal-footer,
            #paidReceiptModal .btn-close {
                display: none !important;
            }
        }
    </style>
</head>
<body>

@php
    $navCategories = $categories ?? collect([]);
    $shopProducts = $products ?? collect([]);
    $featuredProduct = $shopProducts->first();
    $cartItems = $cartItems ?? [];
    $cartSubtotal = $cartSubtotal ?? 0;
    $cartCount = $cartCount ?? 0;

    $cartQtyByProduct = [];
    foreach ($cartItems as $cItem) {
        $pid = (string) ($cItem['product']->id ?? '');
        if ($pid !== '') {
            $cartQtyByProduct[$pid] = ($cartQtyByProduct[$pid] ?? 0) + (int) ($cItem['quantity'] ?? 1);
        }
    }

    $flashSuccess = session('success');
    $flashError = session('error');
    $hasExplicitPaidSession = session()->has('paid')
        || session()->has('order_reference')
        || session()->has('paid_amount')
        || session()->has('payment_method_label');

    $paidOrderRef = session('order_reference') ?? ('ORD-' . strtoupper(substr(md5(now()->timestamp . rand()), 0, 8)));
    $paidAmount = session('paid_amount') ?? null;
    $paidMethodLabel = session('payment_method_label') ?? null;

    $getPrice = function ($item) {
        return (float) ($item->price ?? $item->unit_price ?? 0);
    };

    $resolveImage = function ($item) {
        if (!$item) {
            return null;
        }
        $raw = $item->image ?? $item->image_path ?? $item->photo ?? null;
        if (empty($raw)) {
            return null;
        }
        if (str_starts_with($raw, 'http://') || str_starts_with($raw, 'https://')) {
            return $raw;
        }
        $clean = ltrim($raw, '/');
        if (str_starts_with($clean, 'storage/')) {
            return asset($clean);
        }
        if (str_starts_with($clean, 'public/')) {
            return asset('storage/' . substr($clean, 7));
        }
        return asset('storage/' . $clean);
    };
@endphp

{{-- Top Bar --}}
<div class="promo-bar py-2">
    <div class="container d-flex flex-wrap justify-content-between align-items-center gap-2">
        <div class="d-flex align-items-center gap-2">
            <span class="badge bg-info text-dark rounded-pill px-2">PRO</span>
            <span>Genuine tech, instant KHQR &amp; bank transfer, official warranty</span>
        </div>
        <div class="d-flex align-items-center gap-3">
            <a href="{{ url('/') }}" class="text-decoration-none text-light opacity-75">Home</a>
            <a href="#categories-grid" class="text-decoration-none text-light opacity-75">Categories</a>
            <a href="#products-grid" class="text-decoration-none text-light opacity-75">Products</a>
            @auth
                @if(Route::has('dashboard'))
                    <a href="{{ route('dashboard') }}" class="text-decoration-none text-info fw-semibold">
                        <i class="bi bi-speedometer2 me-1"></i>Dashboard
                    </a>
                @endif
            @endauth
        </div>
    </div>
</div>

{{-- Glass Header --}}
<header class="glass-header py-3">
    <div class="container d-flex flex-wrap align-items-center justify-content-between gap-3">
        <a href="{{ url('/') }}" class="d-flex align-items-center gap-2 text-decoration-none text-dark">
            <span class="brand-mark">
                <i class="bi bi-cpu-fill"></i>
            </span>
            <div>
                <div class="fw-bold fs-5 lh-1">Electronics Shop</div>
                <small class="text-muted" style="font-size: 0.72rem;">Next-Gen Tech Store</small>
            </div>
        </a>

        <form action="{{ url('/') }}" method="GET" class="flex-grow-1" style="max-width: 460px;">
            @if(request()->filled('category'))
                <input type="hidden" name="category" value="{{ request('category') }}">
            @endif
            <div class="search-pill-wrap d-flex align-items-center">
                <i class="bi bi-search text-muted me-2"></i>
                <input type="text"
                       name="q"
                       value="{{ request('q') }}"
                       class="form-control"
                       placeholder="Search iPhone, camera, laptop, accessories...">
                @if(request()->filled('q'))
                    <a href="{{ url('/') }}" class="btn btn-sm text-muted px-2" title="Clear search">
                        <i class="bi bi-x-circle-fill"></i>
                    </a>
                @endif
                <button type="submit" class="btn btn-grad btn-sm px-4 py-2">Search</button>
            </div>
        </form>

        <div class="d-flex align-items-center gap-2">
            {{-- Cart Button --}}
            <button type="button"
                    class="btn btn-grad btn-sm px-3 py-2 d-flex align-items-center gap-2"
                    data-bs-toggle="offcanvas"
                    data-bs-target="#cartDrawer">
                <i class="bi bi-bag-check"></i>
                <span>Checkout</span>
                <span class="badge bg-white text-primary rounded-pill">{{ $cartCount }}</span>
            </button>

            @auth
                @if(Route::has('logout'))
                    <form action="{{ route('logout') }}" method="POST" class="mb-0">
                        @csrf
                        <button type="submit" class="btn btn-outline-danger btn-sm rounded-pill px-3">Logout</button>
                    </form>
                @endif
            @else
                @if(Route::has('login'))
                    <a href="{{ route('login') }}" class="btn btn-outline-primary btn-sm rounded-pill px-3 fw-medium">
                        <i class="bi bi-box-arrow-in-right me-1"></i>Sign In
                    </a>
                @endif
            @endauth
        </div>
    </div>
</header>

{{-- Category Quick Pills --}}
<nav class="cat-strip py-2">
    <div class="container d-flex align-items-center gap-2 overflow-auto">
        <a href="{{ url('/') }}" class="cat-pill {{ !request()->filled('category') ? 'active' : '' }}">
            <i class="bi bi-grid-fill"></i> All Items
        </a>
        @foreach($navCategories as $cat)
            <a href="{{ url('/?category=' . $cat->id) }}"
               class="cat-pill {{ (string) request('category') === (string) $cat->id ? 'active' : '' }}">
                {{ $cat->name }}
            </a>
        @endforeach
    </div>
</nav>

{{-- Flash Alerts --}}
<div class="container mt-3">
    @if($flashSuccess)
        <div class="alert alert-success alert-dismissible fade show border-0 rounded-4 shadow-sm d-flex flex-wrap justify-content-between align-items-center gap-2" role="alert">
            <div>
                <i class="bi bi-check-circle-fill me-2 fs-5 align-middle"></i>
                {{ $flashSuccess }}
            </div>
            <button type="button" class="btn btn-sm btn-success rounded-pill px-3" data-bs-toggle="modal" data-bs-target="#paidReceiptModal">
                <i class="bi bi-receipt me-1"></i>View Receipt
            </button>
        </div>
    @endif

    @if($flashError)
        <div class="alert alert-danger alert-dismissible fade show border-0 rounded-4 shadow-sm" role="alert">
            <i class="bi bi-exclamation-triangle-fill me-2"></i>{{ $flashError }}
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    @endif
</div>

{{-- Hero Showcase --}}
<section class="container my-4">
    <div class="hero-showcase p-4 p-md-5">
        <div class="row align-items-center g-4">
            <div class="col-lg-7">
                <span class="badge hero-badge rounded-pill px-3 py-2 mb-3">
                    <i class="bi bi-lightning-charge-fill me-1 text-info"></i> Featured Spotlight
                </span>
                <h1 class="hero-display-title mb-3">
                    {{ $featuredProduct->name ?? 'Smart Tech For Everyday Life' }}
                </h1>
                <p class="text-light opacity-75 mb-4" style="max-width: 520px; font-size: 0.98rem;">
                    {{ $featuredProduct->description ?? 'Explore genuine smartphones, cameras, laptops, and accessories with transparent pricing and warranty support.' }}
                </p>

                <div class="d-flex flex-wrap align-items-center gap-3">
                    @if($featuredProduct)
                        @php $featInCart = ($cartQtyByProduct[(string) $featuredProduct->id] ?? 0) > 0; @endphp
                        <div class="fs-3 fw-bold text-info">
                            ${{ number_format($getPrice($featuredProduct), 2) }}
                        </div>
                        @if((int) ($featuredProduct->stock_quantity ?? 0) > 0)
                            <form action="{{ route('shop.cart.add') }}" method="POST" class="d-inline js-cart-action-form">
                                @csrf
                                <input type="hidden" name="product_id" value="{{ $featuredProduct->id }}">
                                <input type="hidden" name="quantity" value="1">
                                <button type="submit" class="btn btn-grad px-4 py-2.5">
                                    <i class="bi bi-bag-check me-1"></i>Buy Now
                                </button>
                            </form>
                        @endif
                        @if($featInCart)
                            <form action="{{ route('shop.cart.remove', $featuredProduct) }}" method="POST" class="d-inline js-cart-action-form">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn btn-outline-light rounded-pill px-3 py-2">
                                    <i class="bi bi-x-circle me-1"></i>Cancel
                                </button>
                            </form>
                        @endif
                    @else
                        <a href="#products-grid" class="btn btn-grad px-4 py-2.5">
                            Explore Collection <i class="bi bi-arrow-right ms-1"></i>
                        </a>
                    @endif
                </div>
            </div>

            <div class="col-lg-5">
                @php $featuredImg = $resolveImage($featuredProduct); @endphp
                <div class="hero-visual-card text-center">
                    @if($featuredImg)
                        <img src="{{ $featuredImg }}"
                             alt="{{ $featuredProduct->name }}"
                             class="img-fluid rounded-4 shadow-lg"
                             style="max-height: 240px; object-fit: cover;">
                    @else
                        <div class="py-4">
                            <i class="bi bi-camera2 text-info" style="font-size: 5.5rem;"></i>
                            <div class="small text-light opacity-75 mt-2">High-Resolution Electronics</div>
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </div>
</section>

{{-- Category Cards Row --}}
<section id="categories-grid" class="container py-3">
    <div class="d-flex justify-content-between align-items-end mb-3">
        <div>
            <span class="text-uppercase text-primary fw-bold" style="font-size: 0.72rem; letter-spacing: 0.08em;">Browse By Type</span>
            <h5 class="fw-bold mb-0">Shop by Category</h5>
        </div>
    </div>

    <div class="row g-3">
        @forelse($navCategories as $cat)
            @php $catImg = $resolveImage($cat); @endphp
            <div class="col-6 col-sm-4 col-md-3 col-lg-2">
                <a href="{{ url('/?category=' . $cat->id) }}" class="text-decoration-none text-dark d-block h-100">
                    <div class="circle-cat-item text-center h-100">
                        <div class="circle-avatar">
                            @if($catImg)
                                <img src="{{ $catImg }}" alt="{{ $cat->name }}">
                            @else
                                <i class="bi bi-laptop fs-4 text-primary"></i>
                            @endif
                        </div>
                        <div class="fw-semibold small text-truncate">{{ $cat->name }}</div>
                    </div>
                </a>
            </div>
        @empty
            <div class="col-12">
                <div class="p-4 bg-white rounded-4 border text-center text-muted small">
                    No categories available yet.
                </div>
            </div>
        @endforelse
    </div>
</section>

{{-- Products Grid with Clickable View, Buy & Cancel --}}
<section id="products-grid" class="container py-4 pb-5">
    <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-4">
        <div>
            <span class="text-uppercase text-primary fw-bold" style="font-size: 0.72rem; letter-spacing: 0.08em;">Catalog</span>
            <h4 class="fw-bold mb-0">
                @if(request()->filled('q'))
                    Results for "{{ request('q') }}"
                @elseif(request()->filled('category'))
                    Filtered Products
                @else
                    Featured Electronics
                @endif
            </h4>
        </div>

        @if(request()->filled('q') || request()->filled('category'))
            <a href="{{ url('/') }}" class="btn btn-sm btn-outline-secondary rounded-pill px-3">
                <i class="bi bi-arrow-counterclockwise me-1"></i>Show All Products
            </a>
        @endif
    </div>

    <div class="row g-4">
        @forelse($shopProducts as $product)
            @php
                $stock = (int) ($product->stock_quantity ?? 0);
                $price = $getPrice($product);
                $prodImg = $resolveImage($product);
                $catName = $product->category->name ?? 'Electronics';
                $descText = $product->description ?? 'Quality electronics product with official warranty.';
                $inCartQty = (int) ($cartQtyByProduct[(string) $product->id] ?? 0);
            @endphp
            <div class="col-sm-6 col-md-4 col-lg-3">
                <div class="tech-card h-100 d-flex flex-column">
                    <div class="tech-img-box js-open-product"
                         data-id="{{ $product->id }}"
                         data-name="{{ $product->name }}"
                         data-category="{{ $catName }}"
                         data-price="{{ number_format($price, 2) }}"
                         data-stock="{{ $stock }}"
                         data-image="{{ $prodImg ?? '' }}"
                         data-description="{{ $descText }}"
                         data-in-cart="{{ $inCartQty > 0 ? '1' : '0' }}"
                         data-remove-url="{{ route('shop.cart.remove', $product) }}"
                         title="Click to view product details">
                        @if($prodImg)
                            <img src="{{ $prodImg }}" alt="{{ $product->name }}">
                        @else
                            <i class="bi bi-cpu text-secondary opacity-50" style="font-size: 3.5rem;"></i>
                        @endif
                        <span class="quick-view-pill"><i class="bi bi-eye me-1"></i>View</span>
                    </div>

                    <div class="p-3 d-flex flex-column flex-grow-1">
                        <div class="d-flex justify-content-between align-items-center mb-1">
                            <span class="text-primary fw-semibold" style="font-size: 0.74rem;">
                                {{ $catName }}
                            </span>
                            @if($stock > 0)
                                <span class="stock-chip bg-success bg-opacity-10 text-success">
                                    Stock: {{ $stock }}
                                </span>
                            @else
                                <span class="stock-chip bg-danger bg-opacity-10 text-danger">
                                    Out of Stock
                                </span>
                            @endif
                        </div>

                        <h6 class="fw-bold mb-1 text-truncate product-view-trigger js-open-product"
                            data-id="{{ $product->id }}"
                            data-name="{{ $product->name }}"
                            data-category="{{ $catName }}"
                            data-price="{{ number_format($price, 2) }}"
                            data-stock="{{ $stock }}"
                            data-image="{{ $prodImg ?? '' }}"
                            data-description="{{ $descText }}"
                            data-in-cart="{{ $inCartQty > 0 ? '1' : '0' }}"
                            data-remove-url="{{ route('shop.cart.remove', $product) }}"
                            title="Click to view {{ $product->name }}">
                            {{ $product->name }}
                        </h6>

                        <p class="text-muted small mb-3" style="display: -webkit-box; -webkit-line-clamp: 2; -webkit-box-orient: vertical; overflow: hidden; min-height: 2.4em;">
                            {{ $descText }}
                        </p>

                        <div class="mt-auto pt-2 border-top d-flex justify-content-between align-items-center gap-2">
                            <div class="price-tag">
                                ${{ number_format($price, 2) }}
                            </div>

                            <div class="d-flex align-items-center gap-1.5">
                                @if($inCartQty > 0)
                                    <form action="{{ route('shop.cart.remove', $product) }}" method="POST" class="d-inline mb-0 js-cart-action-form">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn btn-outline-danger btn-sm rounded-pill px-2.5 py-1.5" title="Cancel item from cart">
                                            Cancel
                                        </button>
                                    </form>
                                @endif

                                @if($stock > 0)
                                    <form action="{{ route('shop.cart.add') }}" method="POST" class="d-inline mb-0 js-cart-action-form">
                                        @csrf
                                        <input type="hidden" name="product_id" value="{{ $product->id }}">
                                        <input type="hidden" name="quantity" value="1">
                                        <button type="submit" class="btn btn-grad btn-sm px-3 py-1.5">
                                            <i class="bi bi-cart-plus me-1"></i>Buy
                                        </button>
                                    </form>
                                @else
                                    <button type="button" class="btn btn-secondary btn-sm rounded-pill px-3" disabled>
                                        Sold Out
                                    </button>
                                @endif
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        @empty
            <div class="col-12">
                <div class="bg-white border rounded-4 p-5 text-center">
                    <i class="bi bi-box-seam fs-1 text-muted d-block mb-2"></i>
                    <h6 class="fw-semibold mb-1">No products found</h6>
                    <p class="text-muted small mb-3">
                        Add products in Admin &rarr; Products so customers can see prices and buy items.
                    </p>
                    <a href="{{ url('/') }}" class="btn btn-grad btn-sm px-4 py-2">Reset Filter</a>
                </div>
            </div>
        @endforelse
    </div>
</section>

{{-- Product Detail Modal --}}
<div class="modal fade" id="productDetailModal" tabindex="-1" aria-labelledby="detailProdName" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-lg">
        <div class="modal-content detail-modal-content bg-white">
            <div class="row g-0">
                <div class="col-md-5 detail-img-stage position-relative">
                    <img id="detailProdImg" src="" alt="" class="d-none">
                    <div id="detailProdPlaceholder" class="text-center text-muted">
                        <i class="bi bi-cpu fs-1 d-block mb-2"></i>
                        <small>No Product Photo</small>
                    </div>
                </div>

                <div class="col-md-7 p-4 d-flex flex-column">
                    <div class="d-flex justify-content-between align-items-start gap-2 mb-2">
                        <div>
                            <span id="detailProdCategory" class="badge bg-primary bg-opacity-10 text-primary rounded-pill px-3 py-1 small">Category</span>
                            <span id="detailProdStockBadge" class="badge bg-success bg-opacity-10 text-success rounded-pill px-3 py-1 small ms-1">In Stock</span>
                        </div>
                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                    </div>

                    <h4 class="fw-bold mb-2" id="detailProdName">Product Name</h4>
                    <div id="detailProdPrice" class="fs-3 text-primary mb-3" style="font-weight: 800;">$0.00</div>

                    <div class="p-3 rounded-4 bg-light border mb-3" style="max-height: 150px; overflow-y: auto;">
                        <div class="small fw-bold text-uppercase text-muted mb-1" style="font-size: 0.7rem; letter-spacing: 0.05em;">Specifications &amp; Details</div>
                        <p id="detailProdDesc" class="small text-secondary mb-0" style="white-space: pre-line;"></p>
                    </div>

                    <div class="mt-auto d-flex flex-column gap-2">
                        <form id="detailBuyForm" action="{{ route('shop.cart.add') }}" method="POST" class="js-cart-action-form mb-0">
                            @csrf
                            <input type="hidden" name="product_id" id="detailProdId">
                            <div class="d-flex flex-wrap align-items-center gap-2">
                                <div class="input-group" style="width: 115px;">
                                    <span class="input-group-text bg-white rounded-start-pill small">Qty</span>
                                    <input type="number" name="quantity" id="detailProdQty" value="1" min="1" class="form-control form-control-sm rounded-end-pill text-center fw-bold">
                                </div>

                                <button type="submit" id="detailBuyBtn" class="btn btn-grad px-4 py-2 flex-grow-1">
                                    <i class="bi bi-cart-plus me-1"></i>Buy
                                </button>

                                <button type="button" class="btn btn-outline-secondary rounded-pill px-3 py-2" data-bs-dismiss="modal">
                                    Close
                                </button>
                            </div>
                        </form>

                        <form id="detailCancelForm" action="" method="POST" class="js-cart-action-form mb-0 d-none">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="btn btn-outline-danger btn-sm w-100 rounded-pill py-1.5">
                                <i class="bi bi-x-circle me-1"></i>Cancel Item From Cart
                            </button>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

{{-- Pro Shopping Cart & Payment Drawer --}}
<div class="offcanvas offcanvas-end cart-drawer-pro rounded-start-4" tabindex="-1" id="cartDrawer" aria-labelledby="cartDrawerLabel">
    <div class="offcanvas-header bg-white border-bottom py-3 px-4">
        <div>
            <h5 class="offcanvas-title fw-bold mb-0" id="cartDrawerLabel">
                <i class="bi bi-shield-check text-primary me-2"></i>Express Checkout
            </h5>
            <small class="text-muted">{{ $cartCount }} item(s) in your bag</small>
        </div>
        <button type="button" class="btn-close" data-bs-dismiss="offcanvas" aria-label="Close"></button>
    </div>

    <div class="offcanvas-body px-3 py-3 d-flex flex-column gap-3">
        @if(!empty($cartItems))
            {{-- Bag Items --}}
            <div class="checkout-section-card">
                <div class="d-flex justify-content-between align-items-center mb-2">
                    <span class="small fw-bold text-uppercase text-muted" style="letter-spacing: 0.05em;">Order Items</span>
                    <span class="badge bg-light text-dark border rounded-pill">{{ count($cartItems) }}</span>
                </div>

                <div class="list-group list-group-flush">
                    @foreach($cartItems as $item)
                        <div class="list-group-item px-0 py-2.5 d-flex justify-content-between align-items-center gap-2">
                            <div class="min-w-0">
                                <div class="fw-semibold small text-truncate">{{ $item['product']->name }}</div>
                                <div class="text-muted" style="font-size: 0.76rem;">
                                    ${{ number_format($getPrice($item['product']), 2) }} &times; {{ $item['quantity'] }}
                                </div>
                            </div>
                            <div class="d-flex align-items-center gap-2">
                                <span class="fw-bold text-primary small">
                                    ${{ number_format((float) $item['line_total'], 2) }}
                                </span>
                                <form action="{{ route('shop.cart.remove', $item['product']) }}" method="POST" class="mb-0 js-cart-action-form">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-sm btn-outline-danger rounded-pill px-2 py-0.5" style="font-size: 0.72rem;" title="Cancel item">
                                        Cancel
                                    </button>
                                </form>
                            </div>
                        </div>
                    @endforeach
                </div>

                <div class="pt-2 mt-1 border-top d-flex justify-content-between align-items-center">
                    <span class="fw-semibold small text-muted">Total Payable</span>
                    <span class="fw-bold fs-5 text-primary">${{ number_format((float) $cartSubtotal, 2) }}</span>
                </div>
            </div>

            <form id="checkoutPaymentForm" action="{{ route('shop.checkout') }}" method="POST" class="d-flex flex-column gap-3">
                @csrf

                @guest
                    <div class="checkout-section-card">
                        <div class="small fw-bold text-uppercase text-muted mb-2" style="letter-spacing: 0.05em;">Customer Info</div>
                        <div class="mb-2">
                            <label class="form-label small fw-medium mb-1">Full Name</label>
                            <input type="text" id="customerNameInput" name="customer_name" class="form-control form-control-sm rounded-3" placeholder="e.g. Sokha Chan">
                        </div>
                        <div>
                            <label class="form-label small fw-medium mb-1">Email Address</label>
                            <input type="email" name="customer_email" class="form-control form-control-sm rounded-3" placeholder="e.g. sokha@example.com">
                        </div>
                    </div>
                @endguest

                {{-- Bank & Payment Method Grid --}}
                <div class="checkout-section-card">
                    <div class="d-flex justify-content-between align-items-center mb-2">
                        <span class="small fw-bold text-uppercase text-muted" style="letter-spacing: 0.05em;">Choose Bank / Payment</span>
                        <span class="badge bg-success bg-opacity-10 text-success rounded-pill">Secured</span>
                    </div>

                    <div class="row g-2">
                        <div class="col-6">
                            <input type="radio" class="btn-check bank-radio" name="payment_method" id="bankKhqr" value="qr" data-label="KHQR / Bakong" checked>
                            <label class="bank-tile" for="bankKhqr">
                                <span class="bank-check-dot"><i class="bi bi-check"></i></span>
                                <span class="bank-logo-box logo-khqr">KHQR</span>
                                <div class="lh-sm overflow-hidden">
                                    <div class="fw-bold small text-truncate">KHQR / Bakong</div>
                                    <div class="text-muted" style="font-size: 0.68rem;">All Banks QR</div>
                                </div>
                            </label>
                        </div>

                        <div class="col-6">
                            <input type="radio" class="btn-check bank-radio" name="payment_method" id="bankAba" value="aba_bank" data-label="ABA Bank">
                            <label class="bank-tile" for="bankAba">
                                <span class="bank-check-dot"><i class="bi bi-check"></i></span>
                                <span class="bank-logo-box logo-aba">ABA'</span>
                                <div class="lh-sm overflow-hidden">
                                    <div class="fw-bold small text-truncate">ABA Bank</div>
                                    <div class="text-muted" style="font-size: 0.68rem;">ABA PAY / QR</div>
                                </div>
                            </label>
                        </div>

                        <div class="col-6">
                            <input type="radio" class="btn-check bank-radio" name="payment_method" id="bankWing" value="wing_bank" data-label="Wing Bank">
                            <label class="bank-tile" for="bankWing">
                                <span class="bank-check-dot"><i class="bi bi-check"></i></span>
                                <span class="bank-logo-box logo-wing">WING</span>
                                <div class="lh-sm overflow-hidden">
                                    <div class="fw-bold small text-truncate">Wing Bank</div>
                                    <div class="text-muted" style="font-size: 0.68rem;">WingPay / QR</div>
                                </div>
                            </label>
                        </div>

                        <div class="col-6">
                            <input type="radio" class="btn-check bank-radio" name="payment_method" id="bankVisa" value="visa_card" data-label="Visa Card">
                            <label class="bank-tile" for="bankVisa">
                                <span class="bank-check-dot"><i class="bi bi-check"></i></span>
                                <span class="bank-logo-box logo-visa">VISA</span>
                                <div class="lh-sm overflow-hidden">
                                    <div class="fw-bold small text-truncate">Visa Card</div>
                                    <div class="text-muted" style="font-size: 0.68rem;">Debit / Credit</div>
                                </div>
                            </label>
                        </div>

                        <div class="col-12">
                            <input type="radio" class="btn-check bank-radio" name="payment_method" id="bankCod" value="cod" data-label="Cash on Delivery">
                            <label class="bank-tile" for="bankCod">
                                <span class="bank-check-dot"><i class="bi bi-check"></i></span>
                                <span class="bank-logo-box logo-cod"><i class="bi bi-cash-stack"></i></span>
                                <div class="lh-sm">
                                    <div class="fw-bold small">Cash on Delivery</div>
                                    <div class="text-muted" style="font-size: 0.68rem;">Pay cash directly upon delivery</div>
                                </div>
                            </label>
                        </div>
                    </div>

                    {{-- Dynamic QR / Bank Transfer Panel --}}
                    <div id="qrPaymentBox" class="qr-frame-card mt-3 text-center">
                        <div class="d-flex justify-content-between align-items-center mb-2">
                            <span id="selectedBankTitle" class="badge bg-danger rounded-pill px-3 py-1.5">KHQR / Bakong</span>
                            <span class="fw-bold text-primary small">${{ number_format((float) $cartSubtotal, 2) }}</span>
                        </div>

                        <div class="qr-scan-box my-1">
                            <img src="{{ asset('images/qr-payment.png') }}"
                                 alt="QR Code Payment"
                                 class="img-fluid rounded-3"
                                 style="max-height: 148px;"
                                 onerror="this.style.display='none'; document.getElementById('qrFallbackIcon').classList.remove('d-none');">
                            <div id="qrFallbackIcon" class="d-none py-2 px-3">
                                <i class="bi bi-qr-code fs-1 text-danger"></i>
                            </div>
                        </div>

                        <div id="selectedBankDesc" class="text-muted mt-2" style="font-size: 0.74rem;">
                            Scan QR to pay ${{ number_format((float) $cartSubtotal, 2) }} via KHQR / Bakong
                        </div>
                    </div>

                    {{-- Dynamic Visa Card Panel with Live Card Preview --}}
                    <div id="visaPaymentBox" class="qr-frame-card mt-3 d-none">
                        <div class="virtual-visa-card">
                            <div class="d-flex justify-content-between align-items-center mb-3">
                                <span class="badge bg-white bg-opacity-20 text-white rounded-pill px-2.5 py-1" style="font-size: 0.68rem;">
                                    <i class="bi bi-wifi me-1"></i>DEBIT / CREDIT
                                </span>
                                <span class="fw-bold fst-italic fs-5">VISA</span>
                            </div>
                            <div id="previewCardNumber" class="fs-6 fw-semibold mb-2" style="letter-spacing: 0.14em;">
                                4532 •••• •••• ••••
                            </div>
                            <div class="d-flex justify-content-between align-items-end small opacity-90">
                                <div>
                                    <div style="font-size: 0.62rem; text-transform: uppercase; opacity: 0.75;">Cardholder</div>
                                    <div id="previewCardHolder" class="fw-semibold text-uppercase">CARDHOLDER NAME</div>
                                </div>
                                <div class="text-end">
                                    <div style="font-size: 0.62rem; text-transform: uppercase; opacity: 0.75;">Expires</div>
                                    <div id="previewCardExpiry" class="fw-semibold">MM/YY</div>
                                </div>
                            </div>
                        </div>

                        <div class="mb-2">
                            <label class="form-label small fw-medium mb-1">Cardholder Name</label>
                            <input type="text" id="visaHolderInput" class="form-control form-control-sm rounded-3" placeholder="e.g. SOK DARA">
                        </div>
                        <div class="mb-2">
                            <label class="form-label small fw-medium mb-1">Card Number</label>
                            <input type="text" id="visaCardInput" class="form-control form-control-sm rounded-3" maxlength="19" placeholder="4532 xxxx xxxx xxxx">
                            <input type="hidden" name="card_last4" id="cardLast4Input">
                        </div>
                        <div class="row g-2">
                            <div class="col-6">
                                <label class="form-label small fw-medium mb-1">Expiry (MM/YY)</label>
                                <input type="text" id="visaExpiryInput" class="form-control form-control-sm rounded-3" maxlength="5" placeholder="12/28">
                            </div>
                            <div class="col-6">
                                <label class="form-label small fw-medium mb-1">CVV</label>
                                <input type="password" class="form-control form-control-sm rounded-3" maxlength="4" placeholder="123">
                            </div>
                        </div>
                    </div>

                    {{-- Dynamic COD Panel --}}
                    <div id="codPaymentBox" class="qr-frame-card mt-3 d-none">
                        <div class="d-flex align-items-center gap-3 small">
                            <span class="bank-logo-box logo-cod"><i class="bi bi-cash-coin fs-6"></i></span>
                            <div>
                                <div class="fw-bold">Cash on Delivery</div>
                                <div class="text-muted" style="font-size: 0.74rem;">Pay ${{ number_format((float) $cartSubtotal, 2) }} in cash when your order arrives.</div>
                            </div>
                        </div>
                    </div>
                </div>

                {{-- Notes & Submit --}}
                <div class="checkout-section-card">
                    <label class="form-label small fw-semibold mb-1">Delivery / Order Notes</label>
                    <input type="text" name="notes" class="form-control form-control-sm rounded-3 mb-3" placeholder="Optional delivery instructions...">

                    <button type="submit" class="btn btn-grad w-100 py-2.5">
                        <i class="bi bi-check2-circle me-1"></i>Pay Now (${{ number_format((float) $cartSubtotal, 2) }})
                    </button>
                </div>
            </form>

            <form action="{{ route('shop.cart.clear') }}" method="POST" class="js-cart-action-form">
                @csrf
                <button type="submit" class="btn btn-sm btn-outline-danger w-100 rounded-pill">
                    <i class="bi bi-x-circle me-1"></i>Cancel Order &amp; Clear Cart
                </button>
            </form>
        @else
            <div class="text-center py-5 my-auto text-muted">
                <i class="bi bi-bag-x fs-1 d-block mb-2"></i>
                <div class="fw-semibold">Your bag is empty</div>
                <div class="small">Click <strong>Buy</strong> on any product to start checkout.</div>
            </div>
        @endif
    </div>
</div>

{{-- Professional Paid Confirmation Modal --}}
<div class="modal fade" id="paidReceiptModal" tabindex="-1" aria-labelledby="paidReceiptModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content paid-modal-content">
            <div class="paid-hero-header position-relative">
                <button type="button" class="btn-close btn-close-white position-absolute top-0 end-0 m-3" data-bs-dismiss="modal" aria-label="Close"></button>
                <div class="paid-check-ring">
                    <i class="bi bi-check-lg"></i>
                </div>
                <span class="badge bg-white text-success rounded-pill px-3 py-1 fw-bold mb-2">
                    <i class="bi bi-patch-check-fill me-1"></i>PAYMENT CONFIRMED • PAID
                </span>
                <h4 class="fw-bold mb-1" id="paidReceiptModalLabel">Payment Completed</h4>
                <p class="small mb-0 opacity-90">Thank you for shopping with Electronics Shop.</p>
            </div>

            <div class="modal-body p-4 bg-white">
                <div class="receipt-box mb-3">
                    <div class="d-flex justify-content-between align-items-center py-1.5 border-bottom">
                        <span class="text-muted small">Status</span>
                        <span class="badge bg-success rounded-pill px-3">PAID / COMPLETED</span>
                    </div>
                    <div class="d-flex justify-content-between align-items-center py-1.5 border-bottom">
                        <span class="text-muted small">Order Reference</span>
                        <span class="fw-bold small font-monospace" id="receiptRefText">{{ $paidOrderRef }}</span>
                    </div>
                    <div class="d-flex justify-content-between align-items-center py-1.5 border-bottom">
                        <span class="text-muted small">Payment Method</span>
                        <span class="fw-bold small text-primary" id="receiptMethodText">{{ $paidMethodLabel ?? 'KHQR / Bakong' }}</span>
                    </div>
                    <div class="d-flex justify-content-between align-items-center pt-2">
                        <span class="fw-semibold small">Total Paid</span>
                        <span class="fw-bold fs-4 text-success" id="receiptAmountText">
                            ${{ $paidAmount !== null ? number_format((float) $paidAmount, 2) : number_format((float) $cartSubtotal, 2) }}
                        </span>
                    </div>
                </div>

                @if($flashSuccess)
                    <div class="small text-muted text-center mb-2">{{ $flashSuccess }}</div>
                @endif
            </div>

            <div class="modal-footer border-0 bg-white pt-0 px-4 pb-4 d-flex gap-2">
                <button type="button" class="btn btn-outline-secondary rounded-pill px-3 flex-fill" onclick="window.print()">
                    <i class="bi bi-printer me-1"></i>Print Receipt
                </button>
                <button type="button" class="btn btn-grad rounded-pill px-4 flex-fill" data-bs-dismiss="modal">
                    Done
                </button>
            </div>
        </div>
    </div>
</div>

{{-- Footer --}}
<footer class="shop-footer pt-5 pb-4 mt-4">
    <div class="container">
        <div class="row g-4 pb-4">
            <div class="col-6 col-md-3">
                <div class="fw-bold small text-uppercase mb-3">LOYALTY</div>
                <ul class="list-unstyled small d-flex flex-column gap-2 mb-0">
                    <li><a href="#"><i class="bi bi-heart-fill text-danger me-2"></i>Membership &amp; Benefits</a></li>
                </ul>
            </div>

            <div class="col-6 col-md-3">
                <div class="fw-bold small text-uppercase mb-3">FOLLOW US</div>
                <ul class="list-unstyled small d-flex flex-column gap-2 mb-0">
                    <li><a href="#"><i class="bi bi-facebook text-primary me-2"></i>Facebook</a></li>
                    <li><a href="#"><i class="bi bi-instagram text-danger me-2"></i>Instagram</a></li>
                    <li><a href="#"><i class="bi bi-tiktok text-dark me-2"></i>TikTok</a></li>
                    <li><a href="#"><i class="bi bi-youtube text-danger me-2"></i>Youtube</a></li>
                </ul>
            </div>

            <div class="col-6 col-md-3">
                <div class="fw-bold small text-uppercase mb-3">CUSTOMER SERVICES</div>
                <ul class="list-unstyled small d-flex flex-column gap-2 mb-0">
                    <li><a href="#"><i class="bi bi-question-circle text-muted me-2"></i>Online exchange policy</a></li>
                    <li><a href="#"><i class="bi bi-shield-check text-muted me-2"></i>Privacy Policy</a></li>
                    <li><a href="#"><i class="bi bi-chat-dots text-muted me-2"></i>FAQs &amp; guides</a></li>
                    <li><a href="#"><i class="bi bi-geo-alt text-muted me-2"></i>Find a store</a></li>
                </ul>
            </div>

            <div class="col-6 col-md-3">
                <div class="fw-bold small text-uppercase mb-3">CONTACT US</div>
                <ul class="list-unstyled small d-flex flex-column gap-2 mb-0">
                    <li><a href="mailto:Olkhemarawu20@gmail.com"><i class="bi bi-envelope text-muted me-2"></i>Olkhemarawu20@gmail.com</a></li>
                    <li><a href="tel:0714971414"><i class="bi bi-telephone text-muted me-2"></i>0714971414</a></li>
                    <li>
                        <a href="https://t.me/OL_KHEMARA" target="_blank" rel="noopener noreferrer" title="Chat on Telegram (@OL_KHEMARA)">
                            <i class="bi bi-telegram text-primary me-2"></i>Telegram (@OL_KHEMARA)
                        </a>
                    </li>
                </ul>
            </div>
        </div>

        <div class="pt-3 border-top">
            <div class="fw-bold small text-uppercase mb-3">WE ACCEPT</div>
            <div class="d-flex flex-wrap align-items-center gap-2">
                <span class="pay-badge pay-khqr">KHQR</span>
                <span class="pay-badge pay-visa">VISA</span>
                <span class="pay-badge pay-mc"><span class="mc-red"></span><span class="mc-yellow"></span></span>
                <span class="pay-badge pay-up">UnionPay</span>
                <span class="pay-badge pay-wing">Wing Bank</span>
                <span class="pay-badge pay-aba">ABA'</span>
                <span class="pay-badge pay-cod"><i class="bi bi-cash-stack"></i>Cash on Delivery</span>
            </div>
        </div>

        <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 small text-muted pt-4 mt-4 border-top">
            <span>Electronics Shop Management System &copy; {{ date('Y') }}</span>
            <span>Built with Laravel &amp; Bootstrap 5</span>
        </div>
    </div>
</footer>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<script>
document.addEventListener('DOMContentLoaded', function () {
    const detailModalEl = document.getElementById('productDetailModal');
    const detailModal = (detailModalEl && typeof bootstrap !== 'undefined') ? new bootstrap.Modal(detailModalEl) : null;

    document.querySelectorAll('.js-open-product').forEach(function (el) {
        el.addEventListener('click', function (e) {
            if (e.target.closest('form')) {
                return;
            }
            const id = this.getAttribute('data-id');
            const name = this.getAttribute('data-name') || 'Product';
            const category = this.getAttribute('data-category') || 'Electronics';
            const price = this.getAttribute('data-price') || '0.00';
            const stock = parseInt(this.getAttribute('data-stock') || '0', 10);
            const image = this.getAttribute('data-image') || '';
            const desc = this.getAttribute('data-description') || '';
            const inCart = this.getAttribute('data-in-cart') === '1';
            const removeUrl = this.getAttribute('data-remove-url') || '';

            const imgEl = document.getElementById('detailProdImg');
            const phEl = document.getElementById('detailProdPlaceholder');
            if (imgEl && phEl) {
                if (image) {
                    imgEl.src = image;
                    imgEl.alt = name;
                    imgEl.classList.remove('d-none');
                    phEl.classList.add('d-none');
                } else {
                    imgEl.classList.add('d-none');
                    phEl.classList.remove('d-none');
                }
            }

            const catEl = document.getElementById('detailProdCategory');
            const stockBadge = document.getElementById('detailProdStockBadge');
            const nameEl = document.getElementById('detailProdName');
            const priceEl = document.getElementById('detailProdPrice');
            const descEl = document.getElementById('detailProdDesc');
            const idInput = document.getElementById('detailProdId');
            const qtyInput = document.getElementById('detailProdQty');
            const buyBtn = document.getElementById('detailBuyBtn');
            const cancelForm = document.getElementById('detailCancelForm');

            if (catEl) catEl.textContent = category;
            if (nameEl) nameEl.textContent = name;
            if (priceEl) priceEl.textContent = '$' + price;
            if (descEl) descEl.textContent = desc;
            if (idInput) idInput.value = id;

            if (stockBadge) {
                if (stock > 0) {
                    stockBadge.className = 'badge bg-success bg-opacity-10 text-success rounded-pill px-3 py-1 small ms-1';
                    stockBadge.textContent = 'Stock: ' + stock;
                } else {
                    stockBadge.className = 'badge bg-danger bg-opacity-10 text-danger rounded-pill px-3 py-1 small ms-1';
                    stockBadge.textContent = 'Out of Stock';
                }
            }

            if (qtyInput) {
                qtyInput.value = 1;
                qtyInput.max = stock > 0 ? stock : 1;
                qtyInput.disabled = stock <= 0;
            }

            if (buyBtn) {
                if (stock > 0) {
                    buyBtn.disabled = false;
                    buyBtn.className = 'btn btn-grad px-4 py-2 flex-grow-1';
                    buyBtn.innerHTML = '<i class="bi bi-cart-plus me-1"></i>Buy';
                } else {
                    buyBtn.disabled = true;
                    buyBtn.className = 'btn btn-secondary rounded-pill px-4 py-2 flex-grow-1';
                    buyBtn.innerHTML = 'Sold Out';
                }
            }

            if (cancelForm) {
                if (inCart && removeUrl) {
                    cancelForm.action = removeUrl;
                    cancelForm.classList.remove('d-none');
                } else {
                    cancelForm.action = '';
                    cancelForm.classList.add('d-none');
                }
            }

            if (detailModal) {
                detailModal.show();
            }
        });
    });

    const bankRadios = document.querySelectorAll('.bank-radio');
    const qrBox = document.getElementById('qrPaymentBox');
    const visaBox = document.getElementById('visaPaymentBox');
    const codBox = document.getElementById('codPaymentBox');
    const bankTitle = document.getElementById('selectedBankTitle');
    const bankDesc = document.getElementById('selectedBankDesc');

    const visaInput = document.getElementById('visaCardInput');
    const visaHolderInput = document.getElementById('visaHolderInput');
    const visaExpiryInput = document.getElementById('visaExpiryInput');
    const cardLast4Input = document.getElementById('cardLast4Input');

    const previewCardNumber = document.getElementById('previewCardNumber');
    const previewCardHolder = document.getElementById('previewCardHolder');
    const previewCardExpiry = document.getElementById('previewCardExpiry');

    const totalFormatted = "{{ number_format((float) $cartSubtotal, 2) }}";

    const bankMeta = {
        qr: {
            label: 'KHQR / Bakong',
            badgeClass: 'badge bg-danger rounded-pill px-3 py-1.5',
            bg: '',
            desc: `Scan QR to pay $${totalFormatted} via KHQR / Bakong`
        },
        aba_bank: {
            label: 'ABA Bank',
            badgeClass: 'badge rounded-pill px-3 py-1.5 text-white',
            bg: '#1e3a5f',
            desc: `Scan QR or use ABA PAY to pay $${totalFormatted}`
        },
        wing_bank: {
            label: 'Wing Bank',
            badgeClass: 'badge rounded-pill px-3 py-1.5 text-dark',
            bg: '#84cc16',
            desc: `Scan QR or use WingPay to pay $${totalFormatted}`
        }
    };

    function syncPaymentBoxes() {
        const selected = document.querySelector('.bank-radio:checked');
        const val = selected ? selected.value : 'qr';

        if (qrBox) qrBox.classList.add('d-none');
        if (visaBox) visaBox.classList.add('d-none');
        if (codBox) codBox.classList.add('d-none');

        if (val === 'visa_card') {
            if (visaBox) visaBox.classList.remove('d-none');
        } else if (val === 'cod') {
            if (codBox) codBox.classList.remove('d-none');
        } else {
            if (qrBox) qrBox.classList.remove('d-none');
            const meta = bankMeta[val] || bankMeta.qr;
            if (bankTitle) {
                bankTitle.textContent = meta.label;
                bankTitle.className = meta.badgeClass;
                bankTitle.style.backgroundColor = meta.bg || '';
            }
            if (bankDesc) {
                bankDesc.textContent = meta.desc;
            }
        }
    }

    bankRadios.forEach(function (radio) {
        radio.addEventListener('change', syncPaymentBoxes);
    });
    syncPaymentBoxes();

    if (visaInput) {
        visaInput.addEventListener('input', function () {
            const digits = this.value.replace(/\D/g, '').slice(0, 16);
            const grouped = digits.match(/.{1,4}/g);
            this.value = grouped ? grouped.join(' ') : '';
            if (cardLast4Input) {
                cardLast4Input.value = digits.slice(-4);
            }
            if (previewCardNumber) {
                previewCardNumber.textContent = this.value || '4532 •••• •••• ••••';
            }
        });
    }

    if (visaHolderInput && previewCardHolder) {
        visaHolderInput.addEventListener('input', function () {
            previewCardHolder.textContent = this.value.trim() || 'CARDHOLDER NAME';
        });
    }

    if (visaExpiryInput && previewCardExpiry) {
        visaExpiryInput.addEventListener('input', function () {
            let clean = this.value.replace(/\D/g, '').slice(0, 4);
            if (clean.length > 2) {
                clean = clean.slice(0, 2) + '/' + clean.slice(2);
            }
            this.value = clean;
            previewCardExpiry.textContent = clean || 'MM/YY';
        });
    }

    // Clear payment flag when adding/removing/clearing cart
    document.querySelectorAll('.js-cart-action-form').forEach(function (form) {
        form.addEventListener('submit', function () {
            sessionStorage.removeItem('justSubmittedPayment');
            sessionStorage.removeItem('lastPaymentMethodLabel');
            sessionStorage.removeItem('lastPaidAmount');
        });
    });

    // Flag payment submission when Pay Now is clicked
    const checkoutForm = document.getElementById('checkoutPaymentForm');
    if (checkoutForm) {
        checkoutForm.addEventListener('submit', function () {
            const selected = document.querySelector('.bank-radio:checked');
            const label = selected ? (selected.getAttribute('data-label') || selected.value) : 'KHQR / Bakong';
            sessionStorage.setItem('justSubmittedPayment', '1');
            sessionStorage.setItem('lastPaymentMethodLabel', label);
            sessionStorage.setItem('lastPaidAmount', totalFormatted);
        });
    }

    const justPaid = sessionStorage.getItem('justSubmittedPayment') === '1';
    const hasError = @json((bool) $flashError);
    const hasExplicitPaid = @json((bool) $hasExplicitPaidSession);

    if (!hasError && (justPaid || hasExplicitPaid)) {
        const methodEl = document.getElementById('receiptMethodText');
        const amountEl = document.getElementById('receiptAmountText');
        const savedMethod = sessionStorage.getItem('lastPaymentMethodLabel');
        const savedAmount = sessionStorage.getItem('lastPaidAmount');

        if (methodEl && savedMethod && !@json((bool) $paidMethodLabel)) {
            methodEl.textContent = savedMethod;
        }
        if (amountEl && savedAmount && @json($paidAmount === null)) {
            amountEl.textContent = '$' + savedAmount;
        }

        sessionStorage.removeItem('justSubmittedPayment');

        const paidModalEl = document.getElementById('paidReceiptModal');
        if (paidModalEl && typeof bootstrap !== 'undefined') {
            const paidModal = new bootstrap.Modal(paidModalEl);
            paidModal.show();
        }
    }
});
</script>
</body>
</html>