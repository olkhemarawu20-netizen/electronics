<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>New Repair Ticket - Electronics Shop</title>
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
            <a href="{{ route('admin.repairs.index') }}" class="btn btn-outline-secondary btn-sm rounded-3">
                <i class="bi bi-arrow-left me-1"></i>Back to Repairs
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
                        <p class="text-muted small mb-1">Service Center & Support</p>
                        <h3 class="fw-semibold mb-0">New Repair Ticket</h3>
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

                    <form action="{{ route('admin.repairs.store') }}" method="POST">
                        @csrf

                        <div class="mb-3">
                            <label for="user_id" class="form-label small fw-medium text-secondary">Customer <span class="text-danger">*</span></label>
                            <select id="user_id" name="user_id" class="form-select" required>
                                <option value="">-- Select Customer --</option>
                                @foreach($customers as $customer)
                                    <option value="{{ $customer->id }}" {{ (string)old('user_id') === (string)$customer->id ? 'selected' : '' }}>
                                        {{ $customer->name }} ({{ $customer->email }})
                                    </option>
                                @endforeach
                            </select>
                        </div>

                        <div class="row g-3 mb-3">
                            <div class="col-md-6">
                                <label for="product_id" class="form-label small fw-medium text-secondary">Shop Product (Optional)</label>
                                <select id="product_id" name="product_id" class="form-select">
                                    <option value="">-- None / External Device --</option>
                                    @foreach($products as $product)
                                        <option value="{{ $product->id }}" {{ (string)old('product_id') === (string)$product->id ? 'selected' : '' }}>
                                            {{ $product->name }} ({{ $product->sku }})
                                        </option>
                                    @endforeach
                                </select>
                            </div>

                            <div class="col-md-6">
                                <label for="warranty_id" class="form-label small fw-medium text-secondary">Warranty Record (Optional)</label>
                                <select id="warranty_id" name="warranty_id" class="form-select">
                                    <option value="">-- None --</option>
                                    @foreach($warranties as $warranty)
                                        <option value="{{ $warranty->id }}" {{ (string)old('warranty_id') === (string)$warranty->id ? 'selected' : '' }}>
                                            {{ $warranty->warranty_code }} ({{ $warranty->serial_number }})
                                        </option>
                                    @endforeach
                                </select>
                            </div>
                        </div>

                        <div class="row g-3 mb-3">
                            <div class="col-md-7">
                                <label for="device_name" class="form-label small fw-medium text-secondary">Device Name <span class="text-danger">*</span></label>
                                <input type="text"
                                       id="device_name"
                                       name="device_name"
                                       class="form-control"
                                       value="{{ old('device_name') }}"
                                       placeholder="e.g. ASUS ROG Laptop / Samsung Monitor"
                                       required>
                            </div>

                            <div class="col-md-5">
                                <label for="serial_number" class="form-label small fw-medium text-secondary">Serial Number</label>
                                <input type="text"
                                       id="serial_number"
                                       name="serial_number"
                                       class="form-control"
                                       value="{{ old('serial_number') }}"
                                       placeholder="Optional serial #">
                            </div>
                        </div>

                        <div class="mb-3">
                            <label for="issue_description" class="form-label small fw-medium text-secondary">Issue Description <span class="text-danger">*</span></label>
                            <textarea id="issue_description"
                                      name="issue_description"
                                      rows="3"
                                      class="form-control"
                                      placeholder="Describe the problem reported by customer..."
                                      required>{{ old('issue_description') }}</textarea>
                        </div>

                        <div class="row g-3 mb-3">
                            <div class="col-md-6">
                                <label for="estimated_cost" class="form-label small fw-medium text-secondary">Estimated Cost ($)</label>
                                <input type="number"
                                       step="0.01"
                                       min="0"
                                       id="estimated_cost"
                                       name="estimated_cost"
                                       class="form-control"
                                       value="{{ old('estimated_cost', 0) }}">
                            </div>

                            <div class="col-md-6">
                                <label for="status" class="form-label small fw-medium text-secondary">Initial Status <span class="text-danger">*</span></label>
                                <select id="status" name="status" class="form-select" required>
                                    <option value="pending" {{ old('status', 'pending') === 'pending' ? 'selected' : '' }}>Pending</option>
                                    <option value="diagnosing" {{ old('status') === 'diagnosing' ? 'selected' : '' }}>Diagnosing</option>
                                    <option value="repairing" {{ old('status') === 'repairing' ? 'selected' : '' }}>Repairing</option>
                                    <option value="completed" {{ old('status') === 'completed' ? 'selected' : '' }}>Completed</option>
                                    <option value="delivered" {{ old('status') === 'delivered' ? 'selected' : '' }}>Delivered</option>
                                    <option value="cancelled" {{ old('status') === 'cancelled' ? 'selected' : '' }}>Cancelled</option>
                                </select>
                            </div>
                        </div>

                        <div class="mb-4">
                            <div class="form-check">
                                <input class="form-check-input"
                                       type="checkbox"
                                       value="1"
                                       id="is_under_warranty"
                                       name="is_under_warranty"
                                       {{ old('is_under_warranty') ? 'checked' : '' }}>
                                <label class="form-check-label small fw-medium" for="is_under_warranty">
                                    Device is covered under warranty (Final cost set to $0.00)
                                </label>
                            </div>
                        </div>

                        <div class="d-flex justify-content-end gap-2">
                            <a href="{{ route('admin.repairs.index') }}" class="btn btn-outline-secondary rounded-3 px-4">Cancel</a>
                            <button type="submit" class="btn btn-primary">
                                <i class="bi bi-check-circle me-1"></i>Create Repair Ticket
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>

</body>
</html>