<?php

namespace App\Services;

use App\Models\Bottle;
use App\Models\Customer;

class BottleTrackingService
{
    public function issueBottle(Customer $customer, string $bottleCode, float $depositAmount = 0): Bottle
    {
        $bottle = Bottle::create([
            'tenant_id' => app('tenant_id'),
            'bottle_code' => $bottleCode,
            'customer_id' => $customer->id,
            'status' => 'with_customer',
            'condition' => 'good',
            'issue_date' => now()->toDateString(),
            'deposit_amount' => $depositAmount,
            'deposit_returned' => false,
        ]);

        // Update customer bottle count
        $customer->increment('bottle_count');

        return $bottle;
    }

    public function returnBottle(Bottle $bottle, string $condition = 'good'): void
    {
        $bottle->update([
            'status' => 'returned',
            'condition' => $condition,
            'return_date' => now()->toDateString(),
        ]);

        $bottle->customer->decrement('bottle_count');

        // Process deposit refund if applicable
        if ($bottle->deposit_amount > 0 && !$bottle->deposit_returned) {
            $wallet = $bottle->customer->wallet;
            $wallet->addBalance(
                $bottle->deposit_amount,
                'deposit_refund',
                "Deposit refund for bottle {$bottle->bottle_code}"
            );

            $bottle->update(['deposit_returned' => true]);
        }
    }

    public function markAsLost(Bottle $bottle): void
    {
        $bottle->markAsLost();
        $bottle->customer->decrement('bottle_count');
    }

    public function markAsDamaged(Bottle $bottle): void
    {
        $bottle->markAsDamaged();
        $bottle->customer->decrement('bottle_count');

        // Charge customer for damaged bottle
        if ($bottle->deposit_amount > 0) {
            $wallet = $bottle->customer->wallet;
            $wallet->deductBalance(
                $bottle->deposit_amount,
                'damaged_bottle_charge',
                "Charge for damaged bottle {$bottle->bottle_code}"
            );
        }
    }

    public function getCustomerBottleStats(Customer $customer)
    {
        return [
            'total_bottles' => Bottle::where('customer_id', $customer->id)->count(),
            'active_bottles' => Bottle::where('customer_id', $customer->id)
                ->where('status', 'with_customer')
                ->count(),
            'returned_bottles' => Bottle::where('customer_id', $customer->id)
                ->where('status', 'returned')
                ->count(),
            'lost_bottles' => Bottle::where('customer_id', $customer->id)
                ->where('status', 'lost')
                ->count(),
            'damaged_bottles' => Bottle::where('customer_id', $customer->id)
                ->where('status', 'damaged')
                ->count(),
        ];
    }
}
