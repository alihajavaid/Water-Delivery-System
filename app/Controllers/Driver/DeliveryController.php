<?php

namespace App\Controllers\Driver;

use App\Models\Delivery;
use App\Services\DeliveryService;
use Illuminate\Http\Request;

class DeliveryController
{
    public function __construct(protected DeliveryService $deliveryService) {}

    public function show(Delivery $delivery)
    {
        $driver = auth()->user()->driver;

        if ($delivery->driver_id !== $driver->id) {
            abort(403);
        }

        $delivery->load('order', 'order.customer', 'order.address');

        return view('driver.deliveries.show', ['delivery' => $delivery]);
    }

    public function start(Delivery $delivery)
    {
        $driver = auth()->user()->driver;

        if ($delivery->driver_id !== $driver->id) {
            abort(403);
        }

        // Get current location from request
        $this->deliveryService->startDelivery($delivery, 24.7136, 46.6753);

        return back()->with('success', 'Delivery started');
    }

    public function complete(Request $request, Delivery $delivery)
    {
        $driver = auth()->user()->driver;

        if ($delivery->driver_id !== $driver->id) {
            abort(403);
        }

        $validated = $request->validate([
            'latitude' => 'required|numeric',
            'longitude' => 'required|numeric',
            'signature' => 'nullable|image|max:5120',
            'proof_image' => 'nullable|image|max:5120',
            'bottles_delivered' => 'required|integer|min:0',
            'bottles_returned' => 'required|integer|min:0',
        ]);

        $signatureImage = null;
        $proofImage = null;

        if ($request->hasFile('signature')) {
            $signatureImage = $request->file('signature')->store('signatures', 'public');
        }

        if ($request->hasFile('proof_image')) {
            $proofImage = $request->file('proof_image')->store('proofs', 'public');
        }

        $this->deliveryService->completeDelivery(
            $delivery,
            $validated['latitude'],
            $validated['longitude'],
            $signatureImage,
            $proofImage,
            $validated['bottles_delivered'],
            $validated['bottles_returned']
        );

        return back()->with('success', 'Delivery completed successfully');
    }

    public function earnings()
    {
        $driver = auth()->user()->driver;

        $earnings = $driver->payrolls()
            ->where('status', '!=', 'pending')
            ->latest()
            ->paginate(10);

        $totalEarnings = $driver->payrolls()
            ->where('status', 'paid')
            ->sum('net_amount');

        return view('driver.earnings', [
            'earnings' => $earnings,
            'totalEarnings' => $totalEarnings,
        ]);
    }
}
