<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Models\Repair;
use App\Models\User;
use App\Models\Warranty;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;

class RepairController extends Controller
{
    public function index(Request $request)
    {
        $search = $request->input('search');
        $status = $request->input('status');

        $repairs = Repair::with(['user', 'product', 'warranty'])
            ->when($search, function ($query, $search) {
                $query->where('repair_code', 'like', '%' . $search . '%')
                    ->orWhere('device_name', 'like', '%' . $search . '%')
                    ->orWhere('serial_number', 'like', '%' . $search . '%')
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

        return view('admin.repairs.index', compact('repairs', 'search', 'status'));
    }

    public function create()
    {
        $customers = User::where('role', 'customer')->orderBy('name')->get();
        $products = Product::orderBy('name')->get();
        $warranties = Warranty::with(['product', 'user'])->latest()->limit(50)->get();

        return view('admin.repairs.create', compact('customers', 'products', 'warranties'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'user_id' => ['required', 'exists:users,id'],
            'product_id' => ['nullable', 'exists:products,id'],
            'warranty_id' => ['nullable', 'exists:warranties,id'],
            'device_name' => ['required', 'string', 'max:255'],
            'serial_number' => ['nullable', 'string', 'max:150'],
            'issue_description' => ['required', 'string', 'max:2000'],
            'estimated_cost' => ['nullable', 'numeric', 'min:0'],
            'is_under_warranty' => ['nullable', 'boolean'],
            'status' => ['required', Rule::in(['pending', 'diagnosing', 'repairing', 'completed', 'delivered', 'cancelled'])],
        ]);

        $isUnderWarranty = $request->boolean('is_under_warranty') || !empty($validated['warranty_id']);
        $status = $validated['status'];

        $repair = Repair::create([
            'repair_code' => 'RPR-' . now()->format('Ymd') . '-' . strtoupper(Str::random(6)),
            'user_id' => $validated['user_id'],
            'product_id' => $validated['product_id'] ?? null,
            'warranty_id' => $validated['warranty_id'] ?? null,
            'device_name' => $validated['device_name'],
            'serial_number' => $validated['serial_number'] ?? null,
            'issue_description' => $validated['issue_description'],
            'diagnosis_notes' => null,
            'estimated_cost' => $validated['estimated_cost'] ?? 0,
            'final_cost' => $isUnderWarranty ? 0 : ($validated['estimated_cost'] ?? 0),
            'is_under_warranty' => $isUnderWarranty,
            'status' => $status,
            'received_at' => now(),
            'completed_at' => in_array($status, ['completed', 'delivered'], true) ? now() : null,
        ]);

        return redirect()
            ->route('admin.repairs.show', $repair)
            ->with('success', 'Repair ticket created successfully.');
    }

    public function show(Repair $repair)
    {
        $repair->load(['user', 'product', 'warranty']);

        return view('admin.repairs.show', compact('repair'));
    }

    public function updateStatus(Request $request, Repair $repair)
    {
        $validated = $request->validate([
            'status' => ['required', Rule::in(['pending', 'diagnosing', 'repairing', 'completed', 'delivered', 'cancelled'])],
            'diagnosis_notes' => ['nullable', 'string', 'max:2000'],
            'final_cost' => ['nullable', 'numeric', 'min:0'],
        ]);

        $status = $validated['status'];
        $completedAt = in_array($status, ['completed', 'delivered'], true)
            ? ($repair->completed_at ?? now())
            : null;

        $data = [
            'status' => $status,
            'completed_at' => $completedAt,
        ];

        if ($request->filled('diagnosis_notes')) {
            $data['diagnosis_notes'] = $validated['diagnosis_notes'];
        }

        if ($request->filled('final_cost')) {
            $data['final_cost'] = $repair->is_under_warranty ? 0 : $validated['final_cost'];
        } elseif ($repair->is_under_warranty) {
            $data['final_cost'] = 0;
        }

        $repair->update($data);

        return back()->with('success', 'Repair details and status updated successfully.');
    }

    public function destroy(Repair $repair)
    {
        $repair->delete();

        return redirect()
            ->route('admin.repairs.index')
            ->with('success', 'Repair record deleted successfully.');
    }
}