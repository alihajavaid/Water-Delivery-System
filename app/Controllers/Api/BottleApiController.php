<?php

namespace App\Controllers\Api;

use App\Models\Bottle;
use App\Services\BottleTrackingService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class BottleApiController
{
    public function __construct(protected BottleTrackingService $service) {}

    public function list(): JsonResponse
    {
        $customer = auth()->user()->customer;

        $bottles = Bottle::where('customer_id', $customer->id)
            ->latest()
            ->paginate(20);

        return response()->json($bottles);
    }

    public function returnBottle(Request $request, Bottle $bottle): JsonResponse
    {
        $customer = auth()->user()->customer;

        if ($bottle->customer_id !== $customer->id) {
            return response()->json(['error' => 'Unauthorized'], 403);
        }

        $validated = $request->validate([
            'condition' => 'required|in:good,damaged,lost',
        ]);

        $this->service->returnBottle($bottle, $validated['condition']);

        return response()->json(['message' => 'Bottle returned successfully']);
    }

    public function stats(): JsonResponse
    {
        $customer = auth()->user()->customer;

        $stats = $this->service->getCustomerBottleStats($customer);

        return response()->json($stats);
    }
}
