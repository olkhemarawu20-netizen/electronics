<?php

use Illuminate\Support\Facades\Route;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Str;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\CategoryController;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\UserManagementController;
use App\Http\Controllers\OrderController;
use App\Http\Controllers\PaymentController;
use App\Http\Controllers\WarrantyController;
use App\Http\Controllers\RepairController;
use App\Models\Category;
use App\Models\Product;
use App\Models\Order;
use App\Models\OrderItem;
use App\Models\Payment;
use App\Models\Repair;
use App\Models\User;
use App\Models\Warranty;

// Show Login Page first at "/"
Route::get('/', function () {
    return view('auth.login');
});

// Customer Storefront at "/shop"
Route::get('/shop', function (Request $request) {
    $categories = Category::orderBy('name')->get();

    $categoryId = trim((string) $request->query('category', ''));
    $search = trim((string) $request->query('q', ''));

    $products = Product::with('category')
        ->when($categoryId !== '', function ($query) use ($categoryId) {
            $query->where('category_id', $categoryId);
        })
        ->when($search !== '', function ($query) use ($search) {
            $query->where(function ($q) use ($search) {
                $q->where('name', 'like', '%' . $search . '%')
                  ->orWhere('description', 'like', '%' . $search . '%');
            });
        })
        ->latest()
        ->get();

    $cart = session()->get('shop_cart', []);
    $cartItems = [];
    $cartSubtotal = 0;
    $cartCount = 0;

    foreach ($cart as $productId => $qty) {
        $product = Product::find((int) $productId);
        if ($product) {
            $validQty = min((int) $qty, max(0, (int) $product->stock_quantity));
            if ($validQty > 0) {
                $unitPrice = (float) ($product->price ?? $product->unit_price ?? 0);
                $lineTotal = $validQty * $unitPrice;
                $cartSubtotal += $lineTotal;
                $cartCount += $validQty;
                $cartItems[] = [
                    'product' => $product,
                    'quantity' => $validQty,
                    'line_total' => $lineTotal,
                ];
            }
        }
    }

    return view('shop.index', compact(
        'categories',
        'products',
        'cartItems',
        'cartSubtotal',
        'cartCount'
    ));
})->name('home');

// Customer Cart & Buy / Checkout Actions
Route::post('/shop/cart/add', function (Request $request) {
    $validated = $request->validate([
        'product_id' => ['required', 'exists:products,id'],
        'quantity' => ['nullable', 'integer', 'min:1'],
    ]);

    $product = Product::findOrFail($validated['product_id']);
    $qtyToAdd = (int) ($validated['quantity'] ?? 1);

    if ((int) $product->stock_quantity < 1) {
        return back()->with('error', "{$product->name} is out of stock.");
    }

    $cart = session()->get('shop_cart', []);
    $currentQty = (int) ($cart[$product->id] ?? 0);
    $newQty = $currentQty + $qtyToAdd;

    if ($newQty > (int) $product->stock_quantity) {
        return back()->with('error', "Only {$product->stock_quantity} unit(s) available for {$product->name}.");
    }

    $cart[$product->id] = $newQty;
    session()->put('shop_cart', $cart);

    return back()->with('success', "{$product->name} added to your cart.");
})->name('shop.cart.add');

Route::delete('/shop/cart/remove/{product}', function (Product $product) {
    $cart = session()->get('shop_cart', []);
    unset($cart[$product->id]);
    session()->put('shop_cart', $cart);

    return back()->with('success', "{$product->name} removed from cart.");
})->name('shop.cart.remove');

Route::post('/shop/cart/clear', function () {
    session()->forget('shop_cart');

    return back()->with('success', 'Cart cleared.');
})->name('shop.cart.clear');

Route::post('/shop/checkout', function (Request $request) {
    $validated = $request->validate([
        'customer_name' => ['nullable', 'string', 'max:255'],
        'customer_email' => ['nullable', 'email', 'max:255'],
        'payment_method' => ['required', 'in:qr,visa_card'],
        'card_last4' => ['nullable', 'string', 'max:4'],
        'notes' => ['nullable', 'string', 'max:1000'],
    ]);

    $cart = session()->get('shop_cart', []);
    if (empty($cart)) {
        return back()->with('error', 'Your cart is empty. Please add a product first.');
    }

    try {
        $order = DB::transaction(function () use ($validated, $cart) {
            $buyer = auth()->user();

            if (!$buyer) {
                $email = $validated['customer_email'] ?? 'walkin.customer@electronics.local';
                $name = $validated['customer_name'] ?? 'Walk-in Customer';

                $buyer = User::firstOrCreate(
                    ['email' => $email],
                    [
                        'name' => $name,
                        'password' => bcrypt(Str::random(16)),
                        'role' => 'customer',
                        'is_active' => true,
                    ]
                );
            }

            $subtotal = 0;
            $itemsToInsert = [];

            foreach ($cart as $productId => $qty) {
                $product = Product::lockForUpdate()->findOrFail($productId);
                $quantity = (int) $qty;

                if ($quantity <= 0) {
                    continue;
                }

                if ((int) $product->stock_quantity < $quantity) {
                    throw new \RuntimeException("Insufficient stock for {$product->name}. Available: {$product->stock_quantity}");
                }

                $unitPrice = (float) ($product->price ?? $product->unit_price ?? 0);
                $lineTotal = $unitPrice * $quantity;
                $subtotal += $lineTotal;

                $itemsToInsert[] = [
                    'product' => $product,
                    'quantity' => $quantity,
                    'unit_price' => $unitPrice,
                    'total_price' => $lineTotal,
                ];
            }

            if (empty($itemsToInsert)) {
                throw new \RuntimeException('No valid items in cart.');
            }

            $paymentLabel = $validated['payment_method'] === 'qr'
                ? 'QR Code'
                : 'Visa Card' . (!empty($validated['card_last4']) ? ' (•••• ' . $validated['card_last4'] . ')' : '');

            $noteParts = ['Payment: ' . $paymentLabel];
            if (!auth()->check() && !empty($validated['customer_name'])) {
                $noteParts[] = 'Buyer: ' . $validated['customer_name'];
            }
            if (!empty($validated['notes'])) {
                $noteParts[] = trim((string) $validated['notes']);
            }

            $order = Order::create([
                'user_id' => $buyer->id,
                'order_number' => 'ORD-' . now()->format('Ymd') . '-' . strtoupper(Str::random(5)),
                'subtotal' => $subtotal,
                'discount' => 0,
                'total' => $subtotal,
                'status' => 'pending',
                'notes' => implode(' | ', $noteParts),
            ]);

            $startDate = now()->startOfDay();
            $customerLabel = $validated['customer_name'] ?? ($buyer->name ?? 'Customer');
            $customerEmail = $validated['customer_email'] ?? ($buyer->email ?? '');

            foreach ($itemsToInsert as $item) {
                $product = $item['product'];
                $quantity = (int) $item['quantity'];

                $orderItem = OrderItem::create([
                    'order_id' => $order->id,
                    'product_id' => $product->id,
                    'product_name' => $product->name,
                    'quantity' => $quantity,
                    'price' => $item['unit_price'],
                    'unit_price' => $item['unit_price'],
                    'subtotal' => $item['total_price'],
                    'total_price' => $item['total_price'],
                ]);

                $product->decrement('stock_quantity', $quantity);

                // បង្កើត Warranty ស្វ័យប្រវត្តិ (លំនាំដើម ១២ ខែ)
                try {
                    if (Schema::hasTable('warranties')) {
                        $months = isset($product->warranty_months) ? (int) $product->warranty_months : 12;
                        if ($months <= 0) {
                            $months = 12;
                        }

                        $expiryDate = $startDate->copy()->addMonths($months);
                        $warrantyStatus = $expiryDate->isPast() ? 'expired' : 'active';
                        $baseSerial = strtoupper(
                            preg_replace('/[^A-Za-z0-9]/', '', (string) ($product->sku ?? ('PRD' . $product->id)))
                        );

                        for ($i = 1; $i <= $quantity; $i++) {
                            $warrantyCode = 'WRN-' . now()->format('Ymd') . '-' . strtoupper(Str::random(6));
                            if (Schema::hasColumn('warranties', 'warranty_code')) {
                                while (Warranty::where('warranty_code', $warrantyCode)->exists()) {
                                    $warrantyCode = 'WRN-' . now()->format('Ymd') . '-' . strtoupper(Str::random(6));
                                }
                            }

                            $serialNumber = $baseSerial . '-' . now()->format('ymd') . '-' . strtoupper(Str::random(4))
                                . ($quantity > 1 ? ('-' . $i) : '');

                            $payload = [
                                'warranty_code'   => $warrantyCode,
                                'product_id'      => $product->id,
                                'order_id'        => $order->id,
                                'order_item_id'   => $orderItem->id,
                                'customer_name'   => $customerLabel,
                                'customer_email'  => $customerEmail,
                                'serial_number'   => $serialNumber,
                                'warranty_months' => $months,
                                'duration_months' => $months,
                                'start_date'      => $startDate->toDateString(),
                                'expiry_date'     => $expiryDate->toDateString(),
                                'end_date'        => $expiryDate->toDateString(),
                                'status'          => $warrantyStatus,
                                'notes'           => 'Auto warranty (' . $months . ' months) from Order #' . $order->order_number . ' - Customer: ' . $customerLabel . ' (' . $customerEmail . ')',
                            ];

                            $filteredPayload = [];
                            foreach ($payload as $col => $val) {
                                if (Schema::hasColumn('warranties', $col)) {
                                    $filteredPayload[$col] = $val;
                                }
                            }

                            if (!empty($filteredPayload)) {
                                Warranty::create($filteredPayload);
                            }
                        }
                    }
                } catch (\Throwable $warrantyError) {
                    Log::warning('Auto warranty skipped: ' . $warrantyError->getMessage());
                }
            }

            Payment::create([
                'order_id' => $order->id,
                'user_id' => $buyer->id,
                'reference_number' => 'PAY-' . now()->format('Ymd') . '-' . strtoupper(Str::random(6)),
                'amount' => $subtotal,
                'payment_method' => $validated['payment_method'] === 'qr' ? 'qr' : 'visa_card',
                'status' => 'paid',
                'paid_at' => now(),
                'notes' => implode(' | ', $noteParts),
            ]);

            return $order;
        });

        session()->forget('shop_cart');

        $methodText = $validated['payment_method'] === 'qr' ? 'QR Code' : 'Visa Card';

        return redirect()
            ->route('home')
            ->with('success', "Order {$order->order_number} placed via {$methodText}! Total: $" . number_format((float) $order->total, 2));
    } catch (\RuntimeException $e) {
        return back()->with('error', $e->getMessage());
    }
})->name('shop.checkout');

// Authentication Routes
Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
Route::post('/login', [AuthController::class, 'login'])->name('login.post');
Route::get('/register', [AuthController::class, 'showRegister'])->name('register');
Route::post('/register', [AuthController::class, 'register'])->name('register.post');

Route::middleware('auth')->group(function () {

    Route::get('/dashboard', function () {
        if (
            strtolower(trim((string) auth()->user()->email)) !== 'olkhemarawu20@gmail.com' ||
            strtolower(trim((string) auth()->user()->role)) !== 'admin'
        ) {
            return redirect()->route('home');
        }

        return view('dashboard.index');
    })->name('dashboard');

    Route::post('/logout', [AuthController::class, 'logout'])
        ->name('logout');

    Route::prefix('admin')->name('admin.')->group(function () {
        Route::resource('categories', CategoryController::class)->except(['show']);
        Route::resource('products', ProductController::class)->except(['show']);

        // Staff CRUD
        Route::get('/staff', [UserManagementController::class, 'staffIndex'])->name('staff.index');
        Route::get('/staff/create', [UserManagementController::class, 'staffCreate'])->name('staff.create');
        Route::post('/staff', [UserManagementController::class, 'staffStore'])->name('staff.store');
        Route::get('/staff/{staff}/edit', [UserManagementController::class, 'staffEdit'])->name('staff.edit');
        Route::put('/staff/{staff}', [UserManagementController::class, 'staffUpdate'])->name('staff.update');
        Route::delete('/staff/{staff}', [UserManagementController::class, 'staffDestroy'])->name('staff.destroy');

        // Customers List & Details
        Route::get('/customers', [UserManagementController::class, 'customersIndex'])->name('customers.index');
        Route::get('/customers/{customer}', [UserManagementController::class, 'customerShow'])->name('customers.show');

        // Activate / Deactivate User Account
        Route::patch('/users/{user}/toggle-status', [UserManagementController::class, 'toggleStatus'])->name('users.toggle-status');

        // Orders, Sales & Cart
        Route::get('/orders', [OrderController::class, 'index'])->name('orders.index');
        Route::get('/orders/create', [OrderController::class, 'create'])->name('orders.create');
        Route::post('/orders', [OrderController::class, 'store'])->name('orders.store');
        Route::get('/orders/{order}', [OrderController::class, 'show'])->name('orders.show');
        Route::patch('/orders/{order}/status', [OrderController::class, 'updateStatus'])->name('orders.update-status');

        Route::post('/orders/cart/add', [OrderController::class, 'addToCart'])->name('orders.cart.add');
        Route::delete('/orders/cart/remove/{product}', [OrderController::class, 'removeFromCart'])->name('orders.cart.remove');
        Route::post('/orders/cart/clear', [OrderController::class, 'clearCart'])->name('orders.cart.clear');

        // Payments
        Route::get('/payments', [PaymentController::class, 'index'])->name('payments.index');
        Route::get('/payments/create', [PaymentController::class, 'create'])->name('payments.create');
        Route::post('/payments', [PaymentController::class, 'store'])->name('payments.store');
        Route::get('/payments/{payment}', [PaymentController::class, 'show'])->name('payments.show');
        Route::patch('/payments/{payment}/status', [PaymentController::class, 'updateStatus'])->name('payments.update-status');
        Route::delete('/payments/{payment}', [PaymentController::class, 'destroy'])->name('payments.destroy');

        // Warranties
        Route::get('/warranties', [WarrantyController::class, 'index'])->name('warranties.index');
        Route::get('/warranties/create', [WarrantyController::class, 'create'])->name('warranties.create');
        Route::post('/warranties', [WarrantyController::class, 'store'])->name('warranties.store');
        Route::get('/warranties/{warranty}', [WarrantyController::class, 'show'])->name('warranties.show');
        Route::patch('/warranties/{warranty}/status', [WarrantyController::class, 'updateStatus'])->name('warranties.update-status');
        Route::delete('/warranties/{warranty}', [WarrantyController::class, 'destroy'])->name('warranties.destroy');

        // Repairs
        Route::get('/repairs', [RepairController::class, 'index'])->name('repairs.index');
        Route::get('/repairs/create', [RepairController::class, 'create'])->name('repairs.create');
        Route::post('/repairs', [RepairController::class, 'store'])->name('repairs.store');
        Route::get('/repairs/{repair}', [RepairController::class, 'show'])->name('repairs.show');
        Route::patch('/repairs/{repair}/status', [RepairController::class, 'updateStatus'])->name('repairs.update-status');
        Route::delete('/repairs/{repair}', [RepairController::class, 'destroy'])->name('repairs.destroy');

        // Reports
        Route::get('/reports', function () {
            $hasOrders = Schema::hasTable('orders');
            $hasPayments = Schema::hasTable('payments');
            $hasWarranties = Schema::hasTable('warranties');
            $hasRepairs = Schema::hasTable('repairs');

            $totalRevenue = 0;
            if ($hasPayments && Schema::hasColumn('payments', 'amount')) {
                $query = Payment::query();
                if (Schema::hasColumn('payments', 'status')) {
                    $query->where('status', 'paid');
                }
                $totalRevenue = (float) $query->sum('amount');
            } elseif ($hasOrders && Schema::hasColumn('orders', 'total')) {
                $totalRevenue = (float) Order::sum('total');
            }

            $ordersCount = $hasOrders ? Order::count() : 0;
            $recentOrders = $hasOrders ? Order::latest()->limit(10)->get() : collect();

            $activeWarrantiesCount = 0;
            $expiredWarrantiesCount = 0;
            $recentWarranties = collect();
            if ($hasWarranties) {
                if (Schema::hasColumn('warranties', 'status')) {
                    $activeWarrantiesCount = Warranty::where('status', 'active')->count();
                    $expiredWarrantiesCount = Warranty::where('status', 'expired')->count();
                }
                $recentWarranties = Warranty::with('product')->latest()->limit(10)->get();
            }

            $repairsCount = $hasRepairs ? Repair::count() : 0;

            return view('admin.reports.index', compact(
                'totalRevenue',
                'ordersCount',
                'recentOrders',
                'activeWarrantiesCount',
                'expiredWarrantiesCount',
                'recentWarranties',
                'repairsCount'
            ));
        })->name('reports.index');
    });
});