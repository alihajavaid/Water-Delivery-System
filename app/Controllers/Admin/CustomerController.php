<?php

namespace App\Controllers\Admin;

use App\Models\Customer;
use App\Models\User;
use Illuminate\Http\Request;

class CustomerController
{
    public function index()
    {
        $customers = Customer::where('tenant_id', app('tenant_id'))
            ->latest()
            ->paginate(20);

        return view('admin.customers.index', ['customers' => $customers]);
    }

    public function show(Customer $customer)
    {
        if ($customer->tenant_id !== app('tenant_id')) {
            abort(403);
        }

        $customer->load('addresses', 'orders', 'wallet');

        return view('admin.customers.show', ['customer' => $customer]);
    }

    public function create()
    {
        return view('admin.customers.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:customers',
            'phone' => 'required|unique:customers',
            'avatar' => 'nullable|image|max:2048',
        ]);

        if ($request->hasFile('avatar')) {
            $validated['avatar'] = $request->file('avatar')->store('avatars', 'public');
        }

        $customer = Customer::create([
            'tenant_id' => app('tenant_id'),
            ...$validated,
        ]);

        return redirect()->route('admin.customers.show', $customer)
            ->with('success', 'Customer created successfully');
    }

    public function edit(Customer $customer)
    {
        if ($customer->tenant_id !== app('tenant_id')) {
            abort(403);
        }

        return view('admin.customers.edit', ['customer' => $customer]);
    }

    public function update(Request $request, Customer $customer)
    {
        if ($customer->tenant_id !== app('tenant_id')) {
            abort(403);
        }

        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email',
            'phone' => 'required',
            'is_active' => 'boolean',
        ]);

        $customer->update($validated);

        return back()->with('success', 'Customer updated successfully');
    }

    public function delete(Customer $customer)
    {
        if ($customer->tenant_id !== app('tenant_id')) {
            abort(403);
        }

        $customer->delete();

        return redirect()->route('admin.customers.index')
            ->with('success', 'Customer deleted successfully');
    }
}
