<?php

namespace App\Controllers\Customer;

use App\Models\Customer;
use App\Models\Address;
use Illuminate\Http\Request;

class AddressController
{
    public function index()
    {
        $customer = auth()->user()->customer ?? Customer::where('user_id', auth()->id())->first();

        $addresses = Address::where('customer_id', $customer->id)->get();

        return view('customer.addresses.index', ['addresses' => $addresses]);
    }

    public function create()
    {
        return view('customer.addresses.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'label' => 'required|string|max:50',
            'address' => 'required|string|max:500',
            'city' => 'required|string|max:50',
            'state' => 'required|string|max:50',
            'postal_code' => 'required|string|max:20',
            'latitude' => 'nullable|numeric|between:-90,90',
            'longitude' => 'nullable|numeric|between:-180,180',
            'instructions' => 'nullable|string|max:500',
            'is_default' => 'nullable|boolean',
        ]);

        $customer = auth()->user()->customer ?? Customer::where('user_id', auth()->id())->first();

        if ($validated['is_default'] ?? false) {
            Address::where('customer_id', $customer->id)->update(['is_default' => false]);
        }

        Address::create([
            'tenant_id' => app('tenant_id'),
            'customer_id' => $customer->id,
            ...$validated,
        ]);

        return redirect()->route('customer.addresses.index')
            ->with('success', 'Address added successfully');
    }

    public function edit(Address $address)
    {
        $customer = auth()->user()->customer ?? Customer::where('user_id', auth()->id())->first();

        if ($address->customer_id !== $customer->id) {
            abort(403);
        }

        return view('customer.addresses.edit', ['address' => $address]);
    }

    public function update(Request $request, Address $address)
    {
        $customer = auth()->user()->customer ?? Customer::where('user_id', auth()->id())->first();

        if ($address->customer_id !== $customer->id) {
            abort(403);
        }

        $validated = $request->validate([
            'label' => 'required|string|max:50',
            'address' => 'required|string|max:500',
            'city' => 'required|string|max:50',
            'state' => 'required|string|max:50',
            'postal_code' => 'required|string|max:20',
            'latitude' => 'nullable|numeric|between:-90,90',
            'longitude' => 'nullable|numeric|between:-180,180',
            'instructions' => 'nullable|string|max:500',
            'is_default' => 'nullable|boolean',
        ]);

        if ($validated['is_default'] ?? false) {
            Address::where('customer_id', $customer->id)->update(['is_default' => false]);
        }

        $address->update($validated);

        return redirect()->route('customer.addresses.index')
            ->with('success', 'Address updated successfully');
    }

    public function delete(Address $address)
    {
        $customer = auth()->user()->customer ?? Customer::where('user_id', auth()->id())->first();

        if ($address->customer_id !== $customer->id) {
            abort(403);
        }

        $address->delete();

        return redirect()->route('customer.addresses.index')
            ->with('success', 'Address deleted successfully');
    }
}
