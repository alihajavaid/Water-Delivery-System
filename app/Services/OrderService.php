<?php

namespace App\Services;

use App\Models\Order;
use App\Models\Customer;
use App\Models\Address;
use App\Models\OrderItem;
use App\Models\Product;
use App\Models\Wallet;
use App\Models\Delivery;
use Illuminate\Support\Str;

class OrderService
{
    public function createOrder(Customer $customer, Address $address, array $items, array $options = []): Order
    {
        $subtotal = 0;
        $tax = 0;
        $discount = $options['discount'] ?? 0;
        $deliveryFee = $options['delivery_fee'] ?? 0;

        // Calculate subtotal
        foreach ($items as $item) {
            $product = Product::find($item['product_id']);
            $subtotal += $product->price * $item['quantity'];
        }

        // Calculate tax (assuming 15% VAT for Saudi Arabia)
        $tax = $subtotal * 0.15;

        $total = $subtotal + $tax + $deliveryFee - $discount;

        $order = Order::create([
            'tenant_id' => app('tenant_id'),
            'customer_id' => $customer->id,
            'address_id' => $address->id,
            'order_number' => $this->generateOrderNumber(),
            'status' => 'pending',
            'delivery_date' => $options['delivery_date'] ?? now()->addDay()->toDateString(),
            'delivery_time_from' => $options['delivery_time_from'] ?? '08:00',
            'delivery_time_to' => $options['delivery_time_to'] ?? '20:00',
            'subtotal' => $subtotal,
            'tax' => $tax,
            'discount' => $discount,
            'delivery_fee' => $deliveryFee,
            'total' => $total,
            'payment_method' => $options['payment_method'] ?? 'cash',
            'payment_status' => 'pending',
            'notes' => $options['notes'] ?? null,
        ]);

        // Create order items
        foreach ($items as $item) {
            $product = Product::find($item['product_id']);
            OrderItem::create([
                'tenant_id' => app('tenant_id'),
                'order_id' => $order->id,
                'product_id' => $product->id,
                'product_name' => $product->name,
                'quantity' => $item['quantity'],
                'unit_price' => $product->price,
                'total' => $product->price * $item['quantity'],
            ]);
        }

        // Create delivery record
        Delivery::create([
            'tenant_id' => app('tenant_id'),
            'order_id' => $order->id,
            'delivery_number' => $this->generateDeliveryNumber(),
            'status' => 'pending',
        ]);

        return $order;
    }

    public function confirmOrder(Order $order): void
    {
        $order->update(['status' => 'confirmed']);
    }

    public function processPayment(Order $order, string $method = 'cash'): bool
    {
        if ($method === 'wallet') {
            $wallet = $order->customer->wallet;
            if (!$wallet->hasSufficientBalance($order->total)) {
                return false;
            }
            $wallet->deductBalance($order->total, 'order', "Payment for order {$order->order_number}");
        }

        $order->update(['payment_status' => 'completed']);
        return true;
    }

    public function cancelOrder(Order $order): bool
    {
        if (!$order->canBeCancelled()) {
            return false;
        }

        if ($order->payment_status === 'completed' && $order->payment_method === 'wallet') {
            $wallet = $order->customer->wallet;
            $wallet->addBalance($order->total, 'refund', "Refund for cancelled order {$order->order_number}");
        }

        $order->update(['status' => 'cancelled']);
        return true;
    }

    private function generateOrderNumber(): string
    {
        return 'ORD-' . now()->format('Ymd') . '-' . Str::random(6);
    }

    private function generateDeliveryNumber(): string
    {
        return 'DEL-' . now()->format('Ymd') . '-' . Str::random(6);
    }
}
