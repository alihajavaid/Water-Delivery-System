<?php

namespace App\Services;

use App\Models\Delivery;
use App\Models\Driver;
use App\Models\Route;

class DeliveryService
{
    public function assignDriver(Delivery $delivery, Driver $driver): void
    {
        $delivery->update([
            'driver_id' => $driver->id,
            'status' => 'assigned',
            'assigned_at' => now(),
        ]);
    }

    public function startDelivery(Delivery $delivery, float $latitude, float $longitude): void
    {
        $delivery->update([
            'status' => 'in_transit',
            'departed_at' => now(),
            'latitude_picked' => $latitude,
            'longitude_picked' => $longitude,
        ]);
    }

    public function completeDelivery(
        Delivery $delivery,
        float $latitude,
        float $longitude,
        string $signatureImage = null,
        string $proofImage = null,
        int $bottlesDelivered = 0,
        int $bottlesReturned = 0
    ): void {
        $delivery->update([
            'status' => 'completed',
            'completed_at' => now(),
            'latitude_delivered' => $latitude,
            'longitude_delivered' => $longitude,
            'signature_image' => $signatureImage,
            'proof_image' => $proofImage,
            'bottles_delivered' => $bottlesDelivered,
            'bottles_returned' => $bottlesReturned,
        ]);

        // Update order status
        $delivery->order->update(['status' => 'delivered', 'delivered_at' => now()]);
    }

    public function rescheduleDelivery(Delivery $delivery, string $newDate): void
    {
        $delivery->update(['status' => 'rescheduled']);
        $delivery->order->update(['delivery_date' => $newDate, 'status' => 'pending']);
    }

    public function getActiveDeliveries(Driver $driver)
    {
        return Delivery::where('driver_id', $driver->id)
            ->whereIn('status', ['assigned', 'in_transit', 'arrived'])
            ->with('order')
            ->get();
    }

    public function getDeliveryStats(Driver $driver)
    {
        return [
            'total_deliveries' => Delivery::where('driver_id', $driver->id)->count(),
            'completed_today' => Delivery::where('driver_id', $driver->id)
                ->where('status', 'completed')
                ->whereDate('completed_at', now())
                ->count(),
            'pending_deliveries' => Delivery::where('driver_id', $driver->id)
                ->whereIn('status', ['assigned', 'in_transit'])
                ->count(),
        ];
    }
}
