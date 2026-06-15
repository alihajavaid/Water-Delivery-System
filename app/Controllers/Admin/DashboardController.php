<?php

namespace App\Controllers\Admin;

use App\Models\Order;
use App\Models\Customer;
use App\Models\Driver;
use App\Models\Delivery;
use App\Services\FinanceService;

class DashboardController
{
    public function __construct(protected FinanceService $financeService) {}

    public function index()
    {
        $tenant = app('tenant');

        $stats = $this->financeService->getDashboardStats($tenant);

        $stats['total_customers'] = Customer::where('tenant_id', $tenant->id)->count();
        $stats['total_drivers'] = Driver::where('tenant_id', $tenant->id)->count();
        $stats['active_drivers'] = Driver::where('tenant_id', $tenant->id)
            ->where('status', 'active')
            ->count();

        $recentOrders = Order::where('tenant_id', $tenant->id)
            ->latest()
            ->take(10)
            ->get();

        $todayDeliveries = Delivery::where('tenant_id', $tenant->id)
            ->whereDate('created_at', now())
            ->count();

        $pendingDeliveries = Delivery::where('tenant_id', $tenant->id)
            ->whereIn('status', ['pending', 'assigned', 'in_transit'])
            ->count();

        return view('admin.dashboard', [
            'tenant' => $tenant,
            'stats' => $stats,
            'recentOrders' => $recentOrders,
            'todayDeliveries' => $todayDeliveries,
            'pendingDeliveries' => $pendingDeliveries,
        ]);
    }
}
