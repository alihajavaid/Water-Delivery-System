<?php

namespace App\Services;

use App\Models\Tenant;
use App\Models\User;
use Illuminate\Support\Str;

class TenantService
{
    public function createTenant(array $data): Tenant
    {
        $slug = Str::slug($data['name']);

        $tenant = Tenant::create([
            'name' => $data['name'],
            'slug' => $slug,
            'email' => $data['email'],
            'phone' => $data['phone'] ?? null,
            'primary_color' => $data['primary_color'] ?? '#0099ff',
            'secondary_color' => $data['secondary_color'] ?? '#00cfff',
            'domain' => $data['domain'] ?? null,
            'status' => 'trial',
            'plan' => 'starter',
            'is_active' => true,
            'trial_starts_at' => now(),
            'trial_ends_at' => now()->addDays(30),
        ]);

        // Create default admin user
        if (isset($data['admin_name']) && isset($data['admin_email'])) {
            User::create([
                'tenant_id' => $tenant->id,
                'name' => $data['admin_name'],
                'email' => $data['admin_email'],
                'password' => bcrypt($data['admin_password'] ?? 'password'),
                'role' => 'tenant_admin',
                'is_active' => true,
            ]);
        }

        return $tenant;
    }

    public function upgradeTenant(Tenant $tenant, string $plan): void
    {
        $pricing = [
            'starter' => 99,
            'professional' => 299,
            'enterprise' => 999,
        ];

        $tenant->update([
            'plan' => $plan,
            'status' => 'active',
            'monthly_price' => $pricing[$plan] ?? 0,
            'subscription_starts_at' => now(),
            'subscription_ends_at' => now()->addMonth(),
        ]);
    }

    public function suspendTenant(Tenant $tenant, string $reason = null): void
    {
        $tenant->update([
            'status' => 'suspended',
            'is_active' => false,
        ]);
    }

    public function activateTenant(Tenant $tenant): void
    {
        $tenant->update([
            'status' => 'active',
            'is_active' => true,
        ]);
    }

    public function getCurrentTenant(): ?Tenant
    {
        return app('tenant') ?? null;
    }

    public function setCurrentTenant(Tenant $tenant): void
    {
        app()->instance('tenant', $tenant);
        app()->instance('tenant_id', $tenant->id);
    }
}
