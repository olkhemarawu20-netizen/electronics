<?php

namespace App\Http\Controllers;

use App\Models\Order;
use App\Models\OrderItem;
use App\Models\Product;
use App\Models\User;
use App\Models\Warranty;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;

class OrderController extends Controller
{
    public function index(Request $request)
    {
        $search = $request->input('search');
        $status = $request->input('status');

        $orders = Order::with(['user', 'items.product'])
            ->when($search, function ($query, $search) {
                $query->where('order_number', 'like', '%' . $search . '%')
                    ->orWhereHas('user', function ($q) use ($search) {
                        $q->where('name', 'like', '%' . $search . '%')
                          ->orWhere('email', 'like', '%' . $search . '%');
                    });
            })
            ->when($status, function ($query, $status) {
                $query->where('status', $status);
            })
            ->latest()
            ->paginate(10)
            ->withQueryString();

        $totalSales = Order::where('status', '!=', 'cancelled')->sum('total');

        return view('admin.orders.index', compact('orders', 'search', 'status', 'totalSales'));
    }

    public function create(Request $request)
    {
        $customers = User::where('role', 'customer')
            ->where('is_active', true)
            ->orderBy('name')
            ->get();

        $products = Product::with('category')
            ->where('stock_quantity', '>', 0)
            ->orderBy('name')
            ->get();

        $cart = session()->get('pos_cart', []);
        $cartItems = [];
        $subtotal = 0;

        foreach ($cart as $productId => $qty) {
            $product = $products->firstWhere('id', (int) $productId) ?? Product::find($productId);
            if ($product) {
                $validQty = min((int) $qty, max(0, (int) $product->stock_quantity));
                $lineTotal = $validQty * (float) $product->price;
                $subtotal += $lineTotal;
                $cartItems[] = [
                    'product' => $product,
                    'quantity' => $validQty,
                    'line_total' => $lineTotal,
                ];
            }
        }

        return view('admin.orders.create', compact('customers', 'products', 'cartItems', 'subtotal'));
    }

    public function addToCart(Request $request)
    {
        $validated = $request->validate([
            'product_id' => ['required', 'exists:products,id'],
            'quantity' => ['required', 'integer', 'min:1'],
        ]);

        $product = Product::findOrFail($validated['product_id']);
        $cart = session()->get('pos_cart', []);
        $currentQty = (int) ($cart[$product->id] ?? 0);
        $newQty = $currentQty + (int) $validated['quantity'];

        if ($newQty > (int) $product->stock_quantity) {
            return back()->with('error', "Insufficient stock for {$product->name}. Available: {$product->stock_quantity}");
        }

        $cart[$product->id] = $newQty;
        session()->put('pos_cart', $cart);

        return back()->with('success', "{$product->name} added to cart.");
    }

    public function removeFromCart(Product $product)
    {
        $cart = session()->get('pos_cart', []);
        unset($cart[$product->id]);
        session()->put('pos_cart', $cart);

        return back()->with('success', "{$product->name} removed from cart.");
    }

    public function clearCart()
    {
        session()->forget('pos_cart');

        return back()->with('success', 'Cart cleared.');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'user_id' => ['required', 'exists:users,id'],
            'discount' => ['nullable', 'numeric', 'min:0'],
            'status' => ['nullable', Rule::in(['pending', 'processing', 'completed', 'cancelled'])],
            'notes' => ['nullable', 'string', 'max:1000'],
        ]);

        $cart = session()->get('pos_cart', []);

        if (empty($cart)) {
            return back()->with('error', 'Please add at least one product to the cart before creating an order.');
        }

        try {
            $order = DB::transaction(function () use ($validated, $cart) {
                $subtotal = 0;
                $itemsToInsert = [];

                foreach ($cart as $productId => $qty) {
                    $product = Product::lockForUpdate()->findOrFail($productId);
                    $quantity = (int) $qty;

                    if ($quantity <= 0) {
                        continue;
                    }

                    if ($product->stock_quantity < $quantity) {
                        throw new \RuntimeException("Insufficient stock for {$product->name}. Available: {$product->stock_quantity}");
                    }

                    $unitPrice = (float) $product->price;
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
                    throw new \RuntimeException('Cart has no valid items.');
                }

                $discount = min((float) ($validated['discount'] ?? 0), $subtotal);
                $totalAmount = max(0, $subtotal - $discount);
                $status = $validated['status'] ?? 'completed';

                $order = Order::create([
                    'user_id' => $validated['user_id'],
                    'order_number' => 'ORD-' . now()->format('Ymd') . '-' . strtoupper(Str::random(5)),
                    'subtotal' => $subtotal,
                    'discount' => $discount,
                    'total' => $totalAmount,
                    'status' => $status,
                    'notes' => $validated['notes'] ?? null,
                ]);

                foreach ($itemsToInsert as $item) {
                    $orderItem = OrderItem::create([
                        'order_id' => $order->id,
                        'product_id' => $item['product']->id,
                        'product_name' => $item['product']->name,
                        'quantity' => $item['quantity'],
                        'price' => $item['unit_price'],
                        'unit_price' => $item['unit_price'],
                        'subtotal' => $item['total_price'],
                        'total_price' => $item['total_price'],
                    ]);

                    if ($status !== 'cancelled') {
                        $item['product']->decrement('stock_quantity', $item['quantity']);
                        $this->createWarrantiesForOrderItem(
                            $order,
                            $orderItem,
                            $item['product'],
                            $item['quantity']
                        );
                    }
                }

                return $order;
            });

            session()->forget('pos_cart');

            return redirect()
                ->route('admin.orders.show', $order)
                ->with('success', 'Order created and stock updated successfully.');
        } catch (\RuntimeException $e) {
            return back()->with('error', $e->getMessage());
        }
    }

    public function show(Order $order)
    {
        $order->load(['user', 'items.product']);

        return view('admin.orders.show', compact('order'));
    }

    public function updateStatus(Request $request, Order $order)
    {
        $validated = $request->validate([
            'status' => ['required', Rule::in(['pending', 'processing', 'completed', 'cancelled'])],
        ]);

        $order->load('items.product');
        $oldStatus = $order->status;
        $newStatus = $validated['status'];

        if ($oldStatus === $newStatus) {
            return back()->with('success', 'Order status remains unchanged.');
        }

        DB::transaction(function () use ($order, $oldStatus, $newStatus) {
            // បើប្តូរពី status ផ្សេងមក cancelled -> សងស្តុកត្រឡប់វិញ
            if ($oldStatus !== 'cancelled' && $newStatus === 'cancelled') {
                foreach ($order->items as $item) {
                    if ($item->product) {
                        $item->product->increment('stock_quantity', $item->quantity);
                    }
                }
            }

            // បើប្តូរពី cancelled ទៅ status ធម្មតាវិញ -> កាត់ស្តុកម្តងទៀត
            if ($oldStatus === 'cancelled' && $newStatus !== 'cancelled') {
                foreach ($order->items as $item) {
                    if ($item->product) {
                        if ($item->product->stock_quantity < $item->quantity) {
                            throw new \RuntimeException("Insufficient stock to restore {$item->product->name}.");
                        }
                        $item->product->decrement('stock_quantity', $item->quantity);
                    }
                }
            }

            $order->update(['status' => $newStatus]);
        });

        return back()->with('success', 'Order status updated successfully.');
    }

    private function createWarrantiesForOrderItem(
        Order $order,
        OrderItem $orderItem,
        Product $product,
        int $quantity
    ): void {
        $months = isset($product->warranty_months) ? (int) $product->warranty_months : 12;

        if ($months <= 0) {
            return;
        }

        $userId = $this->resolveWarrantyUserId($order);
        if (!$userId) {
            return;
        }

        $startDate = now()->startOfDay();
        $expiryDate = $startDate->copy()->addMonths($months);
        $status = $expiryDate->isPast() ? 'expired' : 'active';
        $units = max(1, $quantity);

        $baseSerial = strtoupper(
            preg_replace('/[^A-Za-z0-9]/', '', (string) ($product->sku ?? ('PRD' . $product->id)))
        );

        $orderRef = $order->order_number ?? $order->id ?? 'NEW';
        $noteText = 'Auto warranty (' . $months . ' months) from Order #' . $orderRef;

        for ($i = 1; $i <= $units; $i++) {
            $warrantyCode = 'WRN-' . now()->format('Ymd') . '-' . strtoupper(Str::random(6));

            while (Warranty::where('warranty_code', $warrantyCode)->exists()) {
                $warrantyCode = 'WRN-' . now()->format('Ymd') . '-' . strtoupper(Str::random(6));
            }

            $serialNumber = $baseSerial . '-' . now()->format('ymd') . '-' . strtoupper(Str::random(4))
                . ($units > 1 ? ('-' . $i) : '');

            Warranty::create([
                'warranty_code' => $warrantyCode,
                'product_id' => $product->id,
                'user_id' => $userId,
                'order_item_id' => $orderItem->id,
                'serial_number' => $serialNumber,
                'warranty_months' => $months,
                'start_date' => $startDate->toDateString(),
                'expiry_date' => $expiryDate->toDateString(),
                'status' => $status,
                'notes' => $noteText,
            ]);
        }
    }

    private function resolveWarrantyUserId(Order $order): ?int
    {
        if (!empty($order->user_id)) {
            return (int) $order->user_id;
        }

        $customerId = User::where('role', 'customer')->value('id');
        if ($customerId) {
            return (int) $customerId;
        }

        $adminId = User::where('email', 'Olkhemarawu20@gmail.com')->value('id');
        return $adminId ? (int) $adminId : null;
    }
}