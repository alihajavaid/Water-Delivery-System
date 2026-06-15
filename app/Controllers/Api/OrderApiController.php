<?php

namespace App\Controllers\Api;

use App\Models\Order;
use App\Models\Product;
use App\Models\Tenant;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class OrderApiController
{
    public function myOrders(): JsonResponse
    {
        $customer = auth()->user()->customer;

        if (!$customer) {
            return response()->json(['error' => 'Customer not found'], 404);
        }

        $orders = Order::where('customer_id', $customer->id)
            ->with('items')
            ->latest()
            ->paginate(10);

        return response()->json($orders);
    }

    public function getOrder(Order $order): JsonResponse
    {
        if ($order->customer_id !== auth()->user()->customer->id) {
            return response()->json(['error' => 'Unauthorized'], 403);
        }

        return response()->json($order->load('items', 'delivery', 'payment'));
    }

    public function createOrder(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'address_id' => 'required|exists:addresses,id',
            'items' => 'required|array|min:1',
            'items.*.product_id' => 'required|exists:products,id',
            'items.*.quantity' => 'required|integer|min:1',
            'delivery_date' => 'required|date',
            'payment_method' => 'required|in:cash,wallet,bank_transfer,paytabs',
        ]);

        // Create order logic
        return response()->json(['message' => 'Order created successfully'], 201);
    }

    public function getWallet(): JsonResponse
    {
        $customer = auth()->user()->customer;
        $wallet = $customer->wallet;

        return response()->json($wallet);
    }

    public function getAddresses(): JsonResponse
    {
        $customer = auth()->user()->customer;
        $addresses = $customer->addresses;

        return response()->json($addresses);
    }

    public function products(): JsonResponse
    {
        $tenant = app('tenant');

        $products = Product::where('tenant_id', $tenant->id)
            ->where('is_active', true)
            ->get();

        return response()->json($products);
    }

    public function tenantInfo(): JsonResponse
    {
        $tenant = app('tenant');

        return response()->json([
            'id' => $tenant->id,
            'name' => $tenant->name,
            'logo' => $tenant->logo,
            'primary_color' => $tenant->primary_color,
            'secondary_color' => $tenant->secondary_color,
        ]);
    }
}
