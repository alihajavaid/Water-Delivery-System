<?php

namespace App\Controllers\Admin;

use App\Models\Order;
use App\Models\Customer;
use App\Models\Address;
use App\Models\Product;
use App\Services\OrderService;
use Illuminate\Http\Request;

class OrderController
{
    public function __construct(protected OrderService $orderService) {}

    public function index()
    {
        $orders = Order::where('tenant_id', app('tenant_id'))
            ->with('customer', 'address')
            ->latest()
            ->paginate(20);

        return view('admin.orders.index', ['orders' => $orders]);
    }

    public function show(Order $order)
    {
        if ($order->tenant_id !== app('tenant_id')) {
            abort(403);
        }

        $order->load('customer', 'address', 'items', 'delivery', 'payment');

        return view('admin.orders.show', ['order' => $order]);
    }

    public function create()
    {
        $customers = Customer::where('tenant_id', app('tenant_id'))->get();
        $products = Product::where('tenant_id', app('tenant_id'))
            ->where('is_active', true)
            ->get();

        return view('admin.orders.create', [
            'customers' => $customers,
            'products' => $products,
        ]);
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'customer_id' => 'required|exists:customers,id',
            'address_id' => 'required|exists:addresses,id',
            'items' => 'required|array|min:1',
            'items.*.product_id' => 'required|exists:products,id',
            'items.*.quantity' => 'required|integer|min:1',
            'delivery_date' => 'required|date',
            'payment_method' => 'required|in:cash,wallet,bank_transfer,paytabs',
            'notes' => 'nullable|string',
        ]);

        $customer = Customer::find($validated['customer_id']);

        if ($customer->tenant_id !== app('tenant_id')) {
            abort(403);
        }

        $order = $this->orderService->createOrder(
            $customer,
            Address::find($validated['address_id']),
            $validated['items'],
            [
                'delivery_date' => $validated['delivery_date'],
                'payment_method' => $validated['payment_method'],
                'notes' => $validated['notes'] ?? null,
            ]
        );

        return redirect()->route('admin.orders.show', $order)
            ->with('success', 'Order created successfully');
    }

    public function confirm(Order $order)
    {
        if ($order->tenant_id !== app('tenant_id')) {
            abort(403);
        }

        $this->orderService->confirmOrder($order);

        return back()->with('success', 'Order confirmed');
    }

    public function cancel(Order $order)
    {
        if ($order->tenant_id !== app('tenant_id')) {
            abort(403);
        }

        $this->orderService->cancelOrder($order);

        return back()->with('success', 'Order cancelled');
    }
}
