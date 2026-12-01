<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rule;

class UserManagementController extends Controller
{
    // --- STAFF MANAGEMENT ---

    public function staffIndex(Request $request)
    {
        $search = $request->input('search');

        $staffMembers = User::query()
            ->where('role', 'staff')
            ->when($search, function ($query, $search) {
                $query->where(function ($q) use ($search) {
                    $q->where('name', 'like', '%' . $search . '%')
                      ->orWhere('email', 'like', '%' . $search . '%');
                });
            })
            ->latest()
            ->paginate(10)
            ->withQueryString();

        return view('admin.users.staff.index', compact('staffMembers', 'search'));
    }

    public function staffCreate()
    {
        return view('admin.users.staff.create');
    }

    public function staffStore(Request $request)
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'email', 'max:255', 'unique:users,email'],
            'password' => ['required', 'string', 'min:8', 'confirmed'],
            'is_active' => ['nullable', 'boolean'],
        ]);

        User::create([
            'name' => $validated['name'],
            'email' => $validated['email'],
            'password' => Hash::make($validated['password']),
            'role' => 'staff',
            'is_active' => $request->boolean('is_active', true),
        ]);

        return redirect()
            ->route('admin.staff.index')
            ->with('success', 'Staff account created successfully.');
    }

    public function staffEdit(User $staff)
    {
        abort_if($staff->role !== 'staff', 404);

        return view('admin.users.staff.edit', compact('staff'));
    }

    public function staffUpdate(Request $request, User $staff)
    {
        abort_if($staff->role !== 'staff', 404);

        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'email', 'max:255', Rule::unique('users', 'email')->ignore($staff->id)],
            'role' => ['required', Rule::in(['staff', 'customer'])],
            'password' => ['nullable', 'string', 'min:8', 'confirmed'],
            'is_active' => ['nullable', 'boolean'],
        ]);

        $updateData = [
            'name' => $validated['name'],
            'email' => $validated['email'],
            'role' => $validated['role'],
            'is_active' => $request->boolean('is_active'),
        ];

        if (!empty($validated['password'])) {
            $updateData['password'] = Hash::make($validated['password']);
        }

        $staff->update($updateData);

        return redirect()
            ->route('admin.staff.index')
            ->with('success', 'Staff account updated successfully.');
    }

    public function staffDestroy(User $staff)
    {
        abort_if($staff->role !== 'staff', 404);

        $staff->delete();

        return redirect()
            ->route('admin.staff.index')
            ->with('success', 'Staff account deleted successfully.');
    }

    // --- CUSTOMER MANAGEMENT ---

    public function customersIndex(Request $request)
    {
        $search = $request->input('search');

        $customers = User::query()
            ->where('role', 'customer')
            ->when($search, function ($query, $search) {
                $query->where(function ($q) use ($search) {
                    $q->where('name', 'like', '%' . $search . '%')
                      ->orWhere('email', 'like', '%' . $search . '%');
                });
            })
            ->latest()
            ->paginate(10)
            ->withQueryString();

        return view('admin.users.customers.index', compact('customers', 'search'));
    }

    public function customerShow(User $customer)
    {
        abort_if($customer->role !== 'customer', 404);

        return view('admin.users.customers.show', compact('customer'));
    }

    // --- ACTIVATE / DEACTIVATE USER ACCOUNT ---

    public function toggleStatus(User $user)
    {
        if ($user->id === auth()->id()) {
            return back()->with('error', 'You cannot deactivate your own account.');
        }

        $user->update([
            'is_active' => !((bool) $user->is_active),
        ]);

        $statusText = $user->is_active ? 'activated' : 'deactivated';

        return back()->with('success', "Account {$statusText} successfully.");
    }
}