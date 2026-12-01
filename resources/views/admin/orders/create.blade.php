<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Create Order - Electronics Shop</title>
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
            padding: 0.6rem 0.85rem;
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
            <a href="{{ route('admin.orders.index') }}" class="btn btn-outline-secondary btn-sm rounded-3">
                <i class="bi bi-arrow-left me-1"></i>Back to Orders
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
    <div class="mb-4">
        <p class="text-muted small mb-1">Orders & Sales</p>
        <h3 class="fw-semibold mb-0">Create New Order</h3>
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
            <div class="card main-card border-0 mb-4">
                <div class="card-body p-4">
                    <h5 class="fw-semibold mb-3">1. Add Product to Cart</h5>

                    <form action="{{ route('admin.orders.cart.add') }}" method="POST" class="row g-3 align-items-end">
                        @csrf
                        <div class="col-md-7">
                            <label for="product_id" class="form-label small fw-medium text-secondary">Product</label>
                            <select id="product_id" name="product_id" class="form-select" required>
                                <option value="">-- Select Product --</option>
                                @foreach($products as $product)
                                    <option value="{{ $product->id }}">
                                        {{ $product->name }} (${{ number_format((float) $product->price, 2) }}) - Stock: {{ $product->stock_quantity }}
                                    </option>
                                @endforeach
                            </select>
                        </div>

                        <div class="col-md-2">
                            <label for="quantity" class="form-label small fw-medium text-secondary">Qty</label>
                            <input type="number" id="quantity" name="quantity" value="1" min="1" class="form-control" required>
                        </div>

                        <div class="col-md-3">
                            <button type="submit" class="btn btn-primary w-100">
                                <i class="bi bi-cart-plus me-1"></i>Add
                            </button>
                        </div>
                    </form>
                </div>
            </div>

            <div class="card main-card border-0">
                <div class="card-body p-4">
                    <div class="d-flex justify-content-between align-items-center mb-3">
                        <h5 class="fw-semibold mb-0">2. Cart Items</h5>
                        @if(!empty($cartItems))
                            <form action="{{ route('admin.orders.cart.clear') }}" method="POST" class="mb-0">
                                @csrf
                                <button type="submit" class="btn btn-sm btn-outline-danger rounded-3">
                                    Clear Cart
                                </button>
                            </form>
                        @endif
                    </div>

                    <div class="table-responsive">
                        <table class="table align-middle mb-0">
                            <thead class="table-light">
                                <tr>
                                    <th>Product</th>
                                    <th class="text-end">Price</th>
                                    <th class="text-center">Qty</th>
                                    <th class="text-end">Total</th>
                                    <th class="text-end">Action</th>
                                </tr>
                            </thead>
                            <tbody>
                                @if(!empty($cartItems))
                                    @foreach($cartItems as $item)
                                        <tr>
                                            <td class="fw-medium">{{ $item['product']->name }}</td>
                                            <td class="text-end">${{ number_format((float) $item['product']->price, 2) }}</td>
                                            <td class="text-center">{{ $item['quantity'] }}</td>
                                            <td class="text-end fw-semibold">${{ number_format((float) $item['line_total'], 2) }}</td>
                                            <td class="text-end">
                                                <form action="{{ route('admin.orders.cart.remove', $item['product']) }}" method="POST" class="d-inline">
                                                    @csrf
                                                    @method('DELETE')
                                                    <button type="submit" class="btn btn-sm btn-outline-danger rounded-3">
                                                        <i class="bi bi-x-lg"></i>
                                                    </button>
                                                </form>
                                            </td>
                                        </tr>
                                    @endforeach
                                @else
                                    <tr>
                                        <td colspan="5" class="text-center text-muted py-4">Cart is empty.</td>
                                    </tr>
                                @endif
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-lg-5">
            <div class="card main-card border-0">
                <div class="card-body p-4">
                    <h5 class="fw-semibold mb-3">3. Checkout & Order Details</h5>

                    <form action="{{ route('admin.orders.store') }}" method="POST">
                        @csrf

                        <div class="mb-3">
                            <label for="user_id" class="form-label small fw-medium text-secondary">
                                Customer <span class="text-danger">*</span>
                            </label>
                            <select id="user_id" name="user_id" class="form-select" required>
                                <option value="">-- Select Customer --</option>
                                @foreach($customers as $customer)
                                    <option value="{{ $customer->id }}" {{ old('user_id') == $customer->id ? 'selected' : '' }}>
                                        {{ $customer->name }} ({{ $customer->email }})
                                    </option>
                                @endforeach
                            </select>
                        </div>

                        <div class="row g-3 mb-3">
                            <div class="col-sm-6">
                                <label for="discount" class="form-label small fw-medium text-secondary">Discount ($)</label>
                                <input type="number" step="0.01" min="0" id="discount" name="discount" value="{{ old('discount', 0) }}" class="form-control">
                            </div>

                            <div class="col-sm-6">
                                <label for="status" class="form-label small fw-medium text-secondary">Order Status</label>
                                <select id="status" name="status" class="form-select">
                                    @foreach(['completed', 'pending', 'processing', 'cancelled'] as $st)
                                        <option value="{{ $st }}" {{ old('status', 'completed') === $st ? 'selected' : '' }}>
                                            {{ ucfirst($st) }}
                                        </option>
                                    @endforeach
                                </select>
                            </div>
                        </div>

                        <div class="mb-3">
                            <label for="notes" class="form-label small fw-medium text-secondary">Notes</label>
                            <textarea id="notes" name="notes" rows="3" class="form-control" placeholder="Optional order notes...">{{ old('notes') }}</textarea>
                        </div>

                        <div class="p-3 rounded-3 bg-light mb-4">
                            <div class="d-flex justify-content-between small mb-1">
                                <span class="text-muted">Subtotal:</span>
                                <span class="fw-semibold">${{ number_format((float) $subtotal, 2) }}</span>
                            </div>
                            <div class="d-flex justify-content-between fw-bold pt-2 border-top">
                                <span>Estimated Total:</span>
                                <span class="text-primary">${{ number_format((float) $subtotal, 2) }}</span>
                            </div>
                        </div>

                        <button type="submit" class="btn btn-primary w-100 py-2">
                            <i class="bi bi-check-circle me-1"></i>Create Order
                        </button>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>

</body>
</html>