<?php

namespace App\Controllers\Api;

use App\Models\Delivery;
use App\Services\DeliveryService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class DeliveryApiController
{
    public function __construct(protected DeliveryService $deliveryService) {}

    public function myDeliveries(): JsonResponse
    {
        $driver = auth()->user()->driver;

        if (!$driver) {
            return response()->json(['error' => 'Driver not found'], 404);
        }

        $deliveries = Delivery::where('driver_id', $driver->id)
            ->with('order')
            ->latest()
            ->paginate(10);

        return response()->json($deliveries);
    }

    public function getDelivery(Delivery $delivery): JsonResponse
    {
        $driver = auth()->user()->driver;

        if ($delivery->driver_id !== $driver->id) {
            return response()->json(['error' => 'Unauthorized'], 403);
        }

        return response()->json($delivery->load('order', 'order.customer', 'order.address'));
    }

    public function startDelivery(Request $request, Delivery $delivery): JsonResponse
    {
        $driver = auth()->user()->driver;

        if ($delivery->driver_id !== $driver->id) {
            return response()->json(['error' => 'Unauthorized'], 403);
        }

        $validated = $request->validate([
            'latitude' => 'required|numeric',
            'longitude' => 'required|numeric',
        ]);

        $this->deliveryService->startDelivery(
            $delivery,
            $validated['latitude'],
            $validated['longitude']
        );

        return response()->json(['message' => 'Delivery started']);
    }

    public function completeDelivery(Request $request, Delivery $delivery): JsonResponse
    {
        $driver = auth()->user()->driver;

        if ($delivery->driver_id !== $driver->id) {
            return response()->json(['error' => 'Unauthorized'], 403);
        }

        $validated = $request->validate([
            'latitude' => 'required|numeric',
            'longitude' => 'required|numeric',
            'bottles_delivered' => 'required|integer|min:0',
            'bottles_returned' => 'required|integer|min:0',
        ]);

        $this->deliveryService->completeDelivery(
            $delivery,
            $validated['latitude'],
            $validated['longitude'],
            null,
            null,
            $validated['bottles_delivered'],
            $validated['bottles_returned']
        );

        return response()->json(['message' => 'Delivery completed']);
    }

    public function earnings(): JsonResponse
    {
        $driver = auth()->user()->driver;

        $earnings = $driver->payrolls()
            ->where('status', '!=', 'pending')
            ->sum('net_amount');

        return response()->json([
            'total_earnings' => $earnings,
            'payrolls' => $driver->payrolls()->paginate(10),
        ]);
    }

    public function updateLocation(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'latitude' => 'required|numeric',
            'longitude' => 'required|numeric',
        ]);

        auth()->user()->driver->update([
            'last_active_at' => now(),
        ]);

        return response()->json(['message' => 'Location updated']);
    }
}
