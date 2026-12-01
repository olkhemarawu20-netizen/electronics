<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Repair Details - {{ $repair->repair_code }}</title>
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
    <div class="card main-card border-0">
        <div class="card-body p-4 p-sm-5">
            @php
                $statusBadge = match($repair->status) {
                    'completed', 'delivered' => 'bg-success-subtle text-success border-success-subtle',
                    'repairing', 'diagnosing' => 'bg-info-subtle text-info-emphasis border-info-subtle',
                    'cancelled' => 'bg-danger-subtle text-danger border-danger-subtle',
                    default => 'bg-warning-subtle text-warning-emphasis border-warning-subtle',
                };
            @endphp

            <div class="d-flex flex-wrap justify-content-between align-items-start gap-3 mb-4">
                <div>
                    <p class="text-muted small mb-1">Service Center & Support</p>
                    <div class="d-flex flex-wrap align-items-center gap-2">
                        <h3 class="fw-semibold mb-0">{{ $repair->repair_code }}</h3>
                        <span class="badge border rounded-pill px-3 py-1 {{ $statusBadge }}">
                            {{ ucfirst($repair->status) }}
                        </span>
                        @if($repair->is_under_warranty)
                            <span class="badge bg-success-subtle text-success border border-success-subtle rounded-pill px-3 py-1">
                                Under Warranty
                            </span>
                        @endif
                    </div>
                    <div class="text-muted small mt-1">
                        Received: {{ $repair->received_at ? $repair->received_at->format('Y-m-d H:i') : ($repair->created_at ? $repair->created_at->format('Y-m-d H:i') : '-') }}
                        @if($repair->completed_at)
                            | Completed: {{ $repair->completed_at->format('Y-m-d H:i') }}
                        @endif
                    </div>
                </div>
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

            <div class="row g-4 mb-4">
                <div class="col-lg-6">
                    <div class="p-4 rounded-3 bg-light h-100">
                        <h6 class="fw-semibold mb-3">Device & Customer Information</h6>
                        <div class="row g-2 small">
                            <div class="col-sm-5 text-muted">Customer:</div>
                            <div class="col-sm-7 fw-semibold text-sm-end">
                                {{ $repair->user->name ?? 'Customer' }}
                            </div>

                            <div class="col-sm-5 text-muted">Email:</div>
                            <div class="col-sm-7 fw-medium text-sm-end">
                                {{ $repair->user->email ?? '-' }}
                            </div>

                            <div class="col-sm-5 text-muted">Device Name:</div>
                            <div class="col-sm-7 fw-semibold text-sm-end">
                                {{ $repair->device_name }}
                            </div>

                            <div class="col-sm-5 text-muted">Serial Number:</div>
                            <div class="col-sm-7 fw-medium text-sm-end">
                                {{ $repair->serial_number ?: '-' }}
                            </div>

                            @if($repair->warranty)
                                <div class="col-sm-5 text-muted">Warranty Code:</div>
                                <div class="col-sm-7 text-sm-end">
                                    <a href="{{ route('admin.warranties.show', $repair->warranty) }}" class="fw-semibold text-decoration-none">
                                        {{ $repair->warranty->warranty_code }}
                                    </a>
                                </div>
                            @endif

                            <div class="col-sm-5 text-muted pt-2 border-top">Estimated Cost:</div>
                            <div class="col-sm-7 fw-medium text-sm-end pt-2 border-top">
                                ${{ number_format((float)$repair->estimated_cost, 2) }}
                            </div>

                            <div class="col-sm-5 text-muted">Final Cost:</div>
                            <div class="col-sm-7 fw-bold text-primary text-sm-end">
                                ${{ number_format((float)$repair->final_cost, 2) }}
                            </div>
                        </div>

                        <div class="mt-3 pt-3 border-top">
                            <div class="small text-muted mb-1">Reported Issue</div>
                            <div class="small">{{ $repair->issue_description }}</div>
                        </div>
                    </div>
                </div>

                <div class="col-lg-6">
                    <div class="p-4 rounded-3 bg-light h-100">
                        <h6 class="fw-semibold mb-3">Update Diagnosis, Cost & Status</h6>

                        <form action="{{ route('admin.repairs.update-status', $repair) }}" method="POST">
                            @csrf
                            @method('PATCH')

                            <div class="row g-3 mb-3">
                                <div class="col-sm-6">
                                    <label for="status" class="form-label small fw-medium text-secondary">Status <span class="text-danger">*</span></label>
                                    <select id="status" name="status" class="form-select" required>
                                        @foreach(['pending', 'diagnosing', 'repairing', 'completed', 'delivered', 'cancelled'] as $st)
                                            <option value="{{ $st }}" {{ $repair->status === $st ? 'selected' : '' }}>
                                                {{ ucfirst($st) }}
                                            </option>
                                        @endforeach
                                    </select>
                                </div>

                                <div class="col-sm-6">
                                    <label for="final_cost" class="form-label small fw-medium text-secondary">Final Cost ($)</label>
                                    <input type="number"
                                           step="0.01"
                                           min="0"
                                           id="final_cost"
                                           name="final_cost"
                                           class="form-control"
                                           value="{{ old('final_cost', $repair->final_cost) }}"
                                           {{ $repair->is_under_warranty ? 'readonly' : '' }}>
                                    @if($repair->is_under_warranty)
                                        <div class="form-text text-success">Covered under warranty ($0.00).</div>
                                    @endif
                                </div>
                            </div>

                            <div class="mb-3">
                                <label for="diagnosis_notes" class="form-label small fw-medium text-secondary">Technician Diagnosis Notes</label>
                                <textarea id="diagnosis_notes"
                                          name="diagnosis_notes"
                                          rows="4"
                                          class="form-control"
                                          placeholder="Enter technical findings, replaced parts, or repair notes...">{{ old('diagnosis_notes', $repair->diagnosis_notes) }}</textarea>
                            </div>

                            <button type="submit" class="btn btn-primary w-100">
                                <i class="bi bi-check-circle me-1"></i>Save Repair Update
                            </button>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

</body>
</html>