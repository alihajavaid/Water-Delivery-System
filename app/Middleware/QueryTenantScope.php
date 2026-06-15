<?php

namespace App\Middleware;

use Closure;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Http\Request;

class QueryTenantScope
{
    protected $scopeable = [
        'App\\Models\\User',
        'App\\Models\\Customer',
        'App\\Models\\Driver',
        'App\\Models\\Order',
        'App\\Models\\Product',
        'App\\Models\\Delivery',
        'App\\Models\\Route',
        'App\\Models\\Vehicle',
        'App\\Models\\Wallet',
        'App\\Models\\Payment',
        'App\\Models\\Coupon',
        'App\\Models\\Bottle',
        'App\\Models\\Expense',
        'App\\Models\\Payroll',
        'App\\Models\\Notification',
        'App\\Models\\AuditLog',
        'App\\Models\\Subscription',
    ];

    public function handle(Request $request, Closure $next)
    {
        if (app()->has('tenant_id')) {
            $tenantId = app('tenant_id');

            // This would ideally be done with a trait on models
            // For now, we rely on manual scoping in queries
        }

        return $next($request);
    }
}
