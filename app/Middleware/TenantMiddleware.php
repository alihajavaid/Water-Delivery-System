<?php

namespace App\Middleware;

use Closure;
use Illuminate\Http\Request;
use App\Models\Tenant;

class TenantMiddleware
{
    public function handle(Request $request, Closure $next)
    {
        // Resolve tenant from domain or subdomain
        $host = $request->getHost();

        // Try to find tenant by domain
        $tenant = Tenant::where('domain', $host)->first();

        // If not found by domain, try to find by slug in subdomain
        if (!$tenant) {
            if (str_contains($host, '.')) {
                $subdomain = explode('.', $host)[0];
                $tenant = Tenant::where('slug', $subdomain)->first();
            }
        }

        // If still not found, reject the request
        if (!$tenant || !$tenant->is_active) {
            abort(404, 'Tenant not found or inactive');
        }

        // Store tenant in request
        $request->attributes->set('tenant', $tenant);
        $request->attributes->set('tenant_id', $tenant->id);

        // Store in app container
        app()->instance('tenant', $tenant);
        app()->instance('tenant_id', $tenant->id);

        return $next($request);
    }
}
