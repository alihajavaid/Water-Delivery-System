<?php

namespace App\Controllers\Driver;

use App\Models\Driver;
use App\Models\Delivery;
use App\Services\DeliveryService;

class DashboardController
{
    public function __construct(protected DeliveryService $deliveryService) {}

    public function index()
    {
        $driver = auth()->user()->driver;

        if (!$driver) {
            abort(404);
        }

        $todayDeliveries = Delivery::where('driver_id', $driver->id)
            ->whereDate('created_at', now())
            ->get();

        $stats = $this->deliveryService->getDeliveryStats($driver);

        $activeDeliveries = $this->deliveryService->getActiveDeliveries($driver);

        return view('driver.dashboard', [
            'driver' => $driver,
            'todayDeliveries' => $todayDeliveries,
            'activeDeliveries' => $activeDeliveries,
            'stats' => $stats,
        ]);
    }

    public function assignments()
    {
        $driver = auth()->user()->driver;

        $deliveries = Delivery::where('driver_id', $driver->id)
            ->with('order')
            ->latest()
            ->paginate(15);

        return view('driver.assignments', ['deliveries' => $deliveries]);
    }

    public function acceptAssignment(Delivery $delivery)
    {
        $driver = auth()->user()->driver;

        if ($delivery->driver_id !== $driver->id) {
            abort(403);
        }

        $delivery->update(['status' => 'accepted']);

        return back()->with('success', 'Assignment accepted');
    }
}
