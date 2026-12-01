<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Register - Electronics Shop</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
    <style>
        :root {
            --accent-orange: #ea580c;
            --accent-orange-dark: #c2410c;
            --accent-orange-soft: #ffedd5;
        }
        body {
            background: linear-gradient(135deg, #fff7ed 0%, #ffffff 55%, #ffedd5 100%);
            color: #0f172a;
            min-height: 100vh;
        }
        .register-card {
            border-radius: 18px;
            background: #ffffff;
            border: 1px solid #ffedd5 !important;
            box-shadow: 0 16px 36px rgba(234, 88, 12, 0.10);
        }
        .brand-badge {
            width: 56px;
            height: 56px;
            border-radius: 16px;
            background-color: var(--accent-orange-soft);
            color: var(--accent-orange-dark);
            display: inline-flex;
            align-items: center;
            justify-content: center;
            font-size: 1.55rem;
            border: 1px solid #fed7aa;
        }
        .form-control {
            padding: 0.68rem 0.95rem;
            border-radius: 10px;
            border-color: #fed7aa;
            background-color: #ffffff;
            color: #0f172a;
        }
        .form-control:focus {
            border-color: var(--accent-orange);
            box-shadow: 0 0 0 0.22rem rgba(234, 88, 12, 0.15);
        }
        .btn-orange {
            padding: 0.68rem 1rem;
            border-radius: 10px;
            background-color: var(--accent-orange);
            border-color: var(--accent-orange);
            color: #ffffff;
            font-weight: 600;
            letter-spacing: 0.2px;
            transition: background-color 0.15s ease, transform 0.15s ease;
        }
        .btn-orange:hover,
        .btn-orange:focus {
            background-color: var(--accent-orange-dark);
            border-color: var(--accent-orange-dark);
            color: #ffffff;
            transform: translateY(-1px);
        }
        a.orange-link {
            color: var(--accent-orange-dark);
            font-weight: 600;
        }
        a.orange-link:hover {
            color: var(--accent-orange);
        }
    </style>
</head>
<body>

<div class="container">
    <div class="row justify-content-center align-items-center min-vh-100 py-4">
        <div class="col-md-5 col-lg-4">
            <div class="card register-card">
                <div class="card-body p-4 p-sm-5">
                    <div class="text-center mb-4">
                        <div class="brand-badge mb-3">
                            <i class="bi bi-person-plus"></i>
                        </div>
                        <h4 class="fw-bold mb-1" style="color: #0f172a;">Electronics Shop</h4>
                        <p class="text-muted small mb-0">Create your customer account</p>
                    </div>

                    @if($errors->any())
                        <div class="alert py-2 px-3 small rounded-3" style="background-color: #fff7ed; color: #c2410c; border: 1px solid #fdba74;">
                            <ul class="mb-0 ps-3">
                                @foreach($errors->all() as $error)
                                    <li>{{ $error }}</li>
                                @endforeach
                            </ul>
                        </div>
                    @endif

                    <form action="{{ route('register.post') }}" method="POST">
                        @csrf

                        <div class="mb-3">
                            <label class="form-label small fw-semibold text-secondary">Full Name</label>
                            <input type="text" name="name"
                                class="form-control"
                                placeholder="Sokha Chan"
                                value="{{ old('name') }}" required>
                        </div>

                        <div class="mb-3">
                            <label class="form-label small fw-semibold text-secondary">Email Address</label>
                            <input type="email" name="email"
                                class="form-control"
                                placeholder="name@example.com"
                                value="{{ old('email') }}" required>
                        </div>

                        <div class="mb-3">
                            <label class="form-label small fw-semibold text-secondary">Password</label>
                            <input type="password" name="password"
                                class="form-control"
                                placeholder="Create a password" required>
                        </div>

                        <div class="mb-4">
                            <label class="form-label small fw-semibold text-secondary">Confirm Password</label>
                            <input type="password" name="password_confirmation"
                                class="form-control"
                                placeholder="Repeat your password" required>
                        </div>

                        <button type="submit" class="btn btn-orange w-100">
                            Register
                        </button>
                    </form>

                    <hr class="my-4" style="border-color: #ffedd5;">

                    <p class="text-center small text-muted mb-0">
                        Already have an account?
                        <a href="{{ route('login') }}" class="text-decoration-none orange-link">Login</a>
                    </p>
                </div>
            </div>
        </div>
    </div>
</div>

</body>
</html>