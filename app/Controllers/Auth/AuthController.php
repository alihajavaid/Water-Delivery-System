<?php

namespace App\Controllers\Auth;

use App\Models\User;
use App\Models\Customer;
use App\Models\Tenant;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;

class AuthController
{
    public function showLogin()
    {
        return view('auth.login');
    }

    public function login(Request $request)
    {
        $validated = $request->validate([
            'email' => 'required|email',
            'password' => 'required|min:6',
        ]);

        $tenant = app('tenant');
        $user = User::where('tenant_id', $tenant->id)
            ->where('email', $validated['email'])
            ->first();

        if (!$user || !Hash::check($validated['password'], $user->password)) {
            return back()->withErrors(['email' => 'Invalid credentials']);
        }

        if (!$user->is_active) {
            return back()->withErrors(['email' => 'Account is inactive']);
        }

        auth()->login($user);
        $user->update(['last_login_at' => now()]);

        if ($user->isAdmin()) {
            return redirect()->route('admin.dashboard');
        } elseif ($user->isDriver()) {
            return redirect()->route('driver.dashboard');
        }

        return redirect()->route('customer.dashboard');
    }

    public function showRegister()
    {
        return view('auth.register');
    }

    public function register(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:users',
            'phone' => 'required|unique:customers',
            'password' => 'required|min:8|confirmed',
        ]);

        $tenant = app('tenant');

        $user = User::create([
            'tenant_id' => $tenant->id,
            'name' => $validated['name'],
            'email' => $validated['email'],
            'password' => Hash::make($validated['password']),
            'role' => 'customer',
            'is_active' => true,
        ]);

        Customer::create([
            'tenant_id' => $tenant->id,
            'user_id' => $user->id,
            'name' => $validated['name'],
            'email' => $validated['email'],
            'phone' => $validated['phone'],
            'is_active' => true,
        ]);

        auth()->login($user);

        return redirect()->route('customer.dashboard');
    }

    public function logout()
    {
        auth()->logout();
        return redirect()->route('public.home');
    }

    public function showTenantRegister()
    {
        return view('auth.tenant-register');
    }

    public function registerTenant(Request $request)
    {
        $validated = $request->validate([
            'company_name' => 'required|string|max:255|unique:tenants,name',
            'email' => 'required|email',
            'admin_name' => 'required|string|max:255',
            'admin_email' => 'required|email|unique:users,email',
            'admin_password' => 'required|min:8|confirmed',
            'phone' => 'nullable|string',
        ]);

        $slug = Str::slug($validated['company_name']);

        $tenant = Tenant::create([
            'name' => $validated['company_name'],
            'slug' => $slug,
            'email' => $validated['email'],
            'phone' => $validated['phone'],
            'status' => 'trial',
            'plan' => 'starter',
            'is_active' => true,
            'trial_starts_at' => now(),
            'trial_ends_at' => now()->addDays(30),
        ]);

        $adminUser = User::create([
            'tenant_id' => $tenant->id,
            'name' => $validated['admin_name'],
            'email' => $validated['admin_email'],
            'password' => Hash::make($validated['admin_password']),
            'role' => 'tenant_admin',
            'is_active' => true,
        ]);

        auth()->login($adminUser);

        return redirect()->route('admin.dashboard')
            ->with('success', 'Your free 30-day trial has started!');
    }
}
