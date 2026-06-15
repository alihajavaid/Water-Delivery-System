<?php

namespace App\Controllers\Customer;

use App\Models\Customer;
use App\Models\Order;
use App\Models\Product;
use App\Models\Address;
use App\Services\OrderService;
use Illuminate\Http\Request;

class OrderController
{
    public function __construct(protected OrderService $orderService) {}

    public function create()
    {
        $products = Product::where('tenant_id', app('tenant_id'))
            ->where('is_active', true)
            ->get();

        $customer = auth()->user()->customer ?? Customer::where('user_id', auth()->id())->first();
        $addresses = Address::where('customer_id', $customer->id)->get();

        return view('customer.orders.create', [
            'products' => $products,
            'addresses' => $addresses,
        ]);
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'address_id' => 'required|exists:addresses,id',
            'items' => 'required|array|min:1',
            'items.*.product_id' => 'required|exists:products,id',
            'items.*.quantity' => 'required|integer|min:1',
            'delivery_date' => 'required|date|after_or_equal:today',
            'payment_method' => 'required|in:cash,wallet,bank_transfer,paytabs',
            'notes' => 'nullable|string',
        ]);

        $customer = auth()->user()->customer ?? Customer::where('user_id', auth()->id())->first();
        $address = Address::find($validated['address_id']);

        if ($address->customer_id !== $customer->id) {
            abort(403);
        }

        try {
            $order = $this->orderService->createOrder(
                $customer,
                $address,
                $validated['items'],
                [
                    'delivery_date' => $validated['delivery_date'],
                    'payment_method' => $validated['payment_method'],
                    'notes' => $validated['notes'] ?? null,
                ]
            );

            if ($validated['payment_method'] === 'wallet') {
                $this->orderService->processPayment($order, 'wallet');
            }

            return redirect()->route('customer.orders.show', $order)
                ->with('success', 'Order created successfully!');
        } catch (\Exception $e) {
            return back()->with('error', $e->getMessage());
        }
    }

    public function index()
    {
        $customer = auth()->user()->customer ?? Customer::where('user_id', auth()->id())->first();

        $orders = Order::where('customer_id', $customer->id)
            ->latest()
            ->paginate(10);

        return view('customer.orders.index', ['orders' => $orders]);
    }

    public function show(Order $order)
    {
        $customer = auth()->user()->customer ?? Customer::where('user_id', auth()->id())->first();

        if ($order->customer_id !== $customer->id) {
            abort(403);
        }

        $order->load('items', 'delivery', 'payment', 'address');

        return view('customer.orders.show', ['order' => $order]);
    }

    public function cancel(Order $order)
    {
        $customer = auth()->user()->customer ?? Customer::where('user_id', auth()->id())->first();

        if ($order->customer_id !== $customer->id) {
            abort(403);
        }

        if ($this->orderService->cancelOrder($order)) {
            return back()->with('success', 'Order cancelled successfully');
        }

        return back()->with('error', 'Order cannot be cancelled');
    }

    public function track(Order $order)
    {
        $customer = auth()->user()->customer ?? Customer::where('user_id', auth()->id())->first();

        if ($order->customer_id !== $customer->id) {
            abort(403);
        }

        $delivery = $order->delivery;

        return view('customer.orders.track', [
            'order' => $order,
            'delivery' => $delivery,
        ]);
    }
}
