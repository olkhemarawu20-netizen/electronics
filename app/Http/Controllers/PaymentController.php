<?php

namespace App\Http\Controllers;

use App\Models\Order;
use App\Models\Payment;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;

class PaymentController extends Controller
{
    public function index(Request $request)
    {
        $search = $request->input('search');
        $method = $request->input('payment_method');
        $status = $request->input('status');

        $payments = Payment::with(['order.user'])
            ->when($search, function ($query, $search) {
                $query->where('payment_reference', 'like', '%' . $search . '%')
                    ->orWhere('transaction_id', 'like', '%' . $search . '%')
                    ->orWhereHas('order', function ($q) use ($search) {
                        $q->where('order_number', 'like', '%' . $search . '%');
                    });
            })
            ->when($method, function ($query, $method) {
                $query->where('payment_method', $method);
            })
            ->when($status, function ($query, $status) {
                $query->where('status', $status);
            })
            ->latest()
            ->paginate(10)
            ->withQueryString();

        $totalPaid = Payment::where('status', 'paid')->sum('amount');

        return view('admin.payments.index', compact('payments', 'search', 'method', 'status', 'totalPaid'));
    }

    public function create(Request $request)
    {
        $orders = Order::with('user')
            ->where('status', '!=', 'cancelled')
            ->latest()
            ->get();

        $selectedOrderId = $request->input('order_id');
        $selectedOrder = $selectedOrderId
            ? $orders->firstWhere('id', (int) $selectedOrderId)
            : null;

        return view('admin.payments.create', compact('orders', 'selectedOrderId', 'selectedOrder'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'order_id' => ['required', 'exists:orders,id'],
            'payment_method' => ['required', Rule::in(['cash', 'bank_transfer', 'khqr'])],
            'amount' => ['required', 'numeric', 'min:0.01'],
            'status' => ['required', Rule::in(['pending', 'paid', 'failed', 'refunded'])],
            'transaction_id' => ['nullable', 'string', 'max:150'],
            'proof_image' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
            'notes' => ['nullable', 'string', 'max:1000'],
        ]);

        $proofPath = null;
        if ($request->hasFile('proof_image')) {
            $proofPath = $request->file('proof_image')->store('payments', 'public');
        }

        $payment = Payment::create([
            'order_id' => $validated['order_id'],
            'payment_reference' => 'PAY-' . now()->format('Ymd') . '-' . strtoupper(Str::random(6)),
            'payment_method' => $validated['payment_method'],
            'amount' => $validated['amount'],
            'status' => $validated['status'],
            'transaction_id' => $validated['transaction_id'] ?? null,
            'proof_image' => $proofPath,
            'notes' => $validated['notes'] ?? null,
            'paid_at' => $validated['status'] === 'paid' ? now() : null,
        ]);

        return redirect()
            ->route('admin.payments.show', $payment)
            ->with('success', 'Payment recorded successfully.');
    }

    public function show(Payment $payment)
    {
        $payment->load(['order.user', 'order.items.product']);

        $qrPayload = sprintf(
            'ELECTRONICS-SHOP|REF:%s|ORDER:%s|METHOD:%s|AMOUNT:%.2f',
            $payment->payment_reference,
            $payment->order->order_number ?? $payment->order_id,
            strtoupper($payment->payment_method),
            (float) $payment->amount
        );

        return view('admin.payments.show', compact('payment', 'qrPayload'));
    }

    public function updateStatus(Request $request, Payment $payment)
    {
        $validated = $request->validate([
            'status' => ['required', Rule::in(['pending', 'paid', 'failed', 'refunded'])],
            'transaction_id' => ['nullable', 'string', 'max:150'],
        ]);

        $data = [
            'status' => $validated['status'],
            'paid_at' => $validated['status'] === 'paid'
                ? ($payment->paid_at ?? now())
                : null,
        ];

        if ($request->filled('transaction_id')) {
            $data['transaction_id'] = $validated['transaction_id'];
        }

        $payment->update($data);

        return back()->with('success', 'Payment status updated successfully.');
    }

    public function destroy(Payment $payment)
    {
        if ($payment->proof_image && Storage::disk('public')->exists($payment->proof_image)) {
            Storage::disk('public')->delete($payment->proof_image);
        }

        $payment->delete();

        return redirect()
            ->route('admin.payments.index')
            ->with('success', 'Payment record deleted successfully.');
    }
}