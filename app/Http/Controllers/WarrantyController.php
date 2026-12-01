<?php

namespace App\Http\Controllers;

use App\Models\OrderItem;
use App\Models\Product;
use App\Models\User;
use App\Models\Warranty;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;

class WarrantyController extends Controller
{
    public function index(Request $request)
    {
        $search = $request->input('search');
        $status = $request->input('status');

        $hasWarrantiesTable = Schema::hasTable('warranties');
        $hasUserId = $hasWarrantiesTable && Schema::hasColumn('warranties', 'user_id');
        $hasOrderItemId = $hasWarrantiesTable && Schema::hasColumn('warranties', 'order_item_id');

        $relations = ['product'];
        if ($hasUserId && method_exists(Warranty::class, 'user')) {
            $relations[] = 'user';
        }
        if ($hasOrderItemId && method_exists(Warranty::class, 'orderItem')) {
            $relations[] = 'orderItem.order';
        }

        $warranties = Warranty::with($relations)
            ->when($search, function ($query, $search) use ($hasUserId) {
                $query->where(function ($q) use ($search, $hasUserId) {
                    if (Schema::hasColumn('warranties', 'warranty_code')) {
                        $q->where('warranty_code', 'like', '%' . $search . '%');
                    }
                    if (Schema::hasColumn('warranties', 'serial_number')) {
                        $q->orWhere('serial_number', 'like', '%' . $search . '%');
                    }
                    if (Schema::hasColumn('warranties', 'notes')) {
                        $q->orWhere('notes', 'like', '%' . $search . '%');
                    }
                    $q->orWhereHas('product', function ($pq) use ($search) {
                        $pq->where('name', 'like', '%' . $search . '%')
                            ->orWhere('sku', 'like', '%' . $search . '%');
                    });
                    if ($hasUserId && method_exists(Warranty::class, 'user')) {
                        $q->orWhereHas('user', function ($uq) use ($search) {
                            $uq->where('name', 'like', '%' . $search . '%')
                                ->orWhere('email', 'like', '%' . $search . '%');
                        });
                    }
                });
            })
            ->when($status, function ($query, $status) {
                if (Schema::hasColumn('warranties', 'status')) {
                    $query->where('status', $status);
                }
            })
            ->latest()
            ->paginate(10)
            ->withQueryString();

        return view('admin.warranties.index', compact('warranties', 'search', 'status'));
    }

    public function create()
    {
        $products = Product::orderBy('name')->get();
        $customers = User::where('role', 'customer')->orderBy('name')->get();
        $orderItems = Schema::hasTable('order_items')
            ? OrderItem::with(['order', 'product'])->latest()->limit(50)->get()
            : collect();

        return view('admin.warranties.create', compact('products', 'customers', 'orderItems'));
    }

    public function store(Request $request)
    {
        if ($request->filled('duration_months') && !$request->filled('warranty_months')) {
            $request->merge([
                'warranty_months' => $request->input('duration_months'),
            ]);
        }

        $rules = [
            'product_id' => ['required', 'exists:products,id'],
            'order_item_id' => ['nullable', 'exists:order_items,id'],
            'serial_number' => ['required', 'string', 'max:150'],
            'warranty_months' => ['required', 'integer', 'min:1', 'max:120'],
            'start_date' => ['required', 'date'],
            'status' => ['required', Rule::in(['active', 'expired', 'claimed', 'void'])],
            'notes' => ['nullable', 'string', 'max:1000'],
        ];

        if (Schema::hasColumn('warranties', 'user_id')) {
            $rules['user_id'] = ['required', 'exists:users,id'];
        } else {
            $rules['user_id'] = ['nullable', 'exists:users,id'];
        }

        $validated = $request->validate($rules);

        $startDate = Carbon::parse($validated['start_date'])->startOfDay();
        $months = (int) $validated['warranty_months'];
        $expiryDate = $startDate->copy()->addMonths($months);

        $status = $validated['status'];
        if ($status === 'active' && $expiryDate->isPast()) {
            $status = 'expired';
        }

        $customerName = null;
        if (!empty($validated['user_id'])) {
            $customer = User::find($validated['user_id']);
            $customerName = $customer?->name;
        }

        $notes = $validated['notes'] ?? '';
        if ($customerName && !str_contains($notes, 'Customer:')) {
            $notes = trim($notes . ' | Customer: ' . $customerName, ' |');
        }

        $payload = [
            'warranty_code' => 'WRN-' . now()->format('Ymd') . '-' . strtoupper(Str::random(6)),
            'product_id' => $validated['product_id'],
            'user_id' => $validated['user_id'] ?? null,
            'order_item_id' => $validated['order_item_id'] ?? null,
            'serial_number' => $validated['serial_number'],
            'warranty_months' => $months,
            'duration_months' => $months,
            'start_date' => $startDate->toDateString(),
            'expiry_date' => $expiryDate->toDateString(),
            'end_date' => $expiryDate->toDateString(),
            'status' => $status,
            'notes' => $notes !== '' ? $notes : null,
        ];

        $filteredPayload = [];
        foreach ($payload as $col => $val) {
            if (Schema::hasColumn('warranties', $col)) {
                $filteredPayload[$col] = $val;
            }
        }

        $warranty = Warranty::create($filteredPayload);

        return redirect()
            ->route('admin.warranties.show', $warranty)
            ->with('success', 'Warranty registered successfully.');
    }

    public function show(Warranty $warranty)
    {
        $relations = ['product'];
        if (Schema::hasColumn('warranties', 'user_id') && method_exists($warranty, 'user')) {
            $relations[] = 'user';
        }
        if (Schema::hasColumn('warranties', 'order_item_id') && method_exists($warranty, 'orderItem')) {
            $relations[] = 'orderItem.order';
        }

        $warranty->load($relations);

        return view('admin.warranties.show', compact('warranty'));
    }

    public function updateStatus(Request $request, Warranty $warranty)
    {
        $validated = $request->validate([
            'status' => ['required', Rule::in(['active', 'expired', 'claimed', 'void'])],
            'notes' => ['nullable', 'string', 'max:1000'],
        ]);

        $data = [
            'status' => $validated['status'],
        ];

        if ($request->filled('notes') && Schema::hasColumn('warranties', 'notes')) {
            $data['notes'] = $validated['notes'];
        }

        $warranty->update($data);

        return back()->with('success', 'Warranty status updated successfully.');
    }

    public function destroy(Warranty $warranty)
    {
        $warranty->delete();

        return redirect()
            ->route('admin.warranties.index')
            ->with('success', 'Warranty record deleted successfully.');
    }
}