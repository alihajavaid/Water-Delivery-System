<?php

namespace App\Controllers\Customer;

use App\Models\Customer;
use App\Models\Order;
use App\Models\Wallet;

class DashboardController
{
    public function index()
    {
        $customer = auth()->user()->customer ?? Customer::where('user_id', auth()->id())->first();

        if (!$customer) {
            abort(404);
        }

        $recentOrders = Order::where('customer_id', $customer->id)
            ->latest()
            ->take(5)
            ->get();

        $wallet = Wallet::firstOrCreate(
            ['customer_id' => $customer->id],
            ['tenant_id' => app('tenant_id'), 'balance' => 0]
        );

        $stats = [
            'total_orders' => Order::where('customer_id', $customer->id)->count(),
            'pending_orders' => Order::where('customer_id', $customer->id)
                ->where('status', 'pending')
                ->count(),
            'delivered_orders' => Order::where('customer_id', $customer->id)
                ->where('status', 'delivered')
                ->count(),
            'wallet_balance' => $wallet->balance,
            'bottle_count' => $customer->bottle_count,
        ];

        return view('customer.dashboard', [
            'customer' => $customer,
            'recentOrders' => $recentOrders,
            'wallet' => $wallet,
            'stats' => $stats,
        ]);
    }

    public function profile()
    {
        $customer = auth()->user()->customer ?? Customer::where('user_id', auth()->id())->first();
        return view('customer.profile', ['customer' => $customer]);
    }

    public function updateProfile($request)
    {
        $customer = auth()->user()->customer ?? Customer::where('user_id', auth()->id())->first();

        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'phone' => 'required|string',
            'avatar' => 'nullable|image|max:2048',
        ]);

        if ($request->hasFile('avatar')) {
            $path = $request->file('avatar')->store('avatars', 'public');
            $validated['avatar'] = $path;
        }

        $customer->update($validated);
        auth()->user()->update(['name' => $validated['name']]);

        return back()->with('success', 'Profile updated successfully');
    }
}
