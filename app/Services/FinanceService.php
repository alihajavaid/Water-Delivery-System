<?php

namespace App\Services;

use App\Models\Tenant;
use App\Models\Order;
use App\Models\Expense;
use App\Models\Payroll;
use App\Models\Driver;
use Carbon\Carbon;

class FinanceService
{
    public function getTenantRevenue(Tenant $tenant, Carbon $from = null, Carbon $to = null): float
    {
        $from = $from ?? now()->startOfMonth();
        $to = $to ?? now()->endOfMonth();

        return Order::where('tenant_id', $tenant->id)
            ->where('status', 'delivered')
            ->whereBetween('created_at', [$from, $to])
            ->sum('total');
    }

    public function getTenantExpenses(Tenant $tenant, Carbon $from = null, Carbon $to = null): float
    {
        $from = $from ?? now()->startOfMonth();
        $to = $to ?? now()->endOfMonth();

        return Expense::where('tenant_id', $tenant->id)
            ->whereBetween('created_at', [$from, $to])
            ->sum('amount');
    }

    public function getTenantProfit(Tenant $tenant, Carbon $from = null, Carbon $to = null): float
    {
        return $this->getTenantRevenue($tenant, $from, $to) - $this->getTenantExpenses($tenant, $from, $to);
    }

    public function getDriverEarnings(Driver $driver, Carbon $from = null, Carbon $to = null): float
    {
        $from = $from ?? now()->startOfMonth();
        $to = $to ?? now()->endOfMonth();

        return Payroll::where('driver_id', $driver->id)
            ->whereBetween('created_at', [$from, $to])
            ->sum('net_amount');
    }

    public function generatePayroll(Driver $driver, Carbon $periodStart, Carbon $periodEnd): Payroll
    {
        $deliveriesCount = $driver->deliveries()
            ->whereBetween('completed_at', [$periodStart, $periodEnd])
            ->where('status', 'completed')
            ->count();

        $baseAmount = $driver->daily_rate ? $driver->daily_rate * $periodStart->diffInDays($periodEnd) : 0;
        $bonus = $deliveriesCount * 5; // 5 SAR per delivery
        $deductions = Expense::where('driver_id', $driver->id)
            ->whereBetween('created_at', [$periodStart, $periodEnd])
            ->sum('amount');

        $netAmount = $baseAmount + $bonus - $deductions;

        return Payroll::create([
            'tenant_id' => app('tenant_id'),
            'driver_id' => $driver->id,
            'period_start' => $periodStart,
            'period_end' => $periodEnd,
            'deliveries_count' => $deliveriesCount,
            'base_amount' => $baseAmount,
            'bonus' => $bonus,
            'deductions' => $deductions,
            'net_amount' => $netAmount,
            'status' => 'pending',
        ]);
    }

    public function approvePayroll(Payroll $payroll): void
    {
        $payroll->update(['status' => 'approved']);
    }

    public function payPayroll(Payroll $payroll, string $method = 'bank_transfer'): void
    {
        $payroll->update([
            'status' => 'paid',
            'payment_date' => now(),
        ]);

        $payroll->driver->increment('balance', $payroll->net_amount);
    }

    public function getDashboardStats(Tenant $tenant)
    {
        $from = now()->startOfMonth();
        $to = now()->endOfMonth();

        return [
            'total_revenue' => $this->getTenantRevenue($tenant, $from, $to),
            'total_expenses' => $this->getTenantExpenses($tenant, $from, $to),
            'total_profit' => $this->getTenantProfit($tenant, $from, $to),
            'total_orders' => Order::where('tenant_id', $tenant->id)
                ->whereBetween('created_at', [$from, $to])
                ->count(),
            'delivered_orders' => Order::where('tenant_id', $tenant->id)
                ->where('status', 'delivered')
                ->whereBetween('created_at', [$from, $to])
                ->count(),
        ];
    }
}
