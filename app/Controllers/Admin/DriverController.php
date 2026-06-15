<?php

namespace App\Controllers\Admin;

use App\Models\Driver;
use App\Models\User;
use Illuminate\Http\Request;

class DriverController
{
    public function index()
    {
        $drivers = Driver::where('tenant_id', app('tenant_id'))
            ->with('user')
            ->latest()
            ->paginate(20);

        return view('admin.drivers.index', ['drivers' => $drivers]);
    }

    public function show(Driver $driver)
    {
        if ($driver->tenant_id !== app('tenant_id')) {
            abort(403);
        }

        $driver->load('user', 'deliveries', 'routes', 'payrolls');

        return view('admin.drivers.show', ['driver' => $driver]);
    }

    public function create()
    {
        return view('admin.drivers.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:users',
            'phone' => 'required|unique:drivers',
            'license_number' => 'required|unique:drivers',
            'license_expiry' => 'required|date|after:today',
            'national_id' => 'required|unique:drivers',
            'password' => 'required|min:8|confirmed',
            'daily_rate' => 'nullable|numeric|min:0',
        ]);

        $user = User::create([
            'tenant_id' => app('tenant_id'),
            'name' => $validated['name'],
            'email' => $validated['email'],
            'phone' => $validated['phone'],
            'password' => bcrypt($validated['password']),
            'role' => 'driver',
            'is_active' => true,
        ]);

        $driver = Driver::create([
            'tenant_id' => app('tenant_id'),
            'user_id' => $user->id,
            'name' => $validated['name'],
            'email' => $validated['email'],
            'phone' => $validated['phone'],
            'license_number' => $validated['license_number'],
            'license_expiry' => $validated['license_expiry'],
            'national_id' => $validated['national_id'],
            'daily_rate' => $validated['daily_rate'],
            'status' => 'active',
        ]);

        return redirect()->route('admin.drivers.show', $driver)
            ->with('success', 'Driver created successfully');
    }

    public function edit(Driver $driver)
    {
        if ($driver->tenant_id !== app('tenant_id')) {
            abort(403);
        }

        return view('admin.drivers.edit', ['driver' => $driver]);
    }

    public function update(Request $request, Driver $driver)
    {
        if ($driver->tenant_id !== app('tenant_id')) {
            abort(403);
        }

        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'phone' => 'required',
            'license_expiry' => 'required|date',
            'daily_rate' => 'nullable|numeric|min:0',
            'status' => 'required|in:active,inactive,suspended,on_leave',
        ]);

        $driver->update($validated);

        return back()->with('success', 'Driver updated successfully');
    }

    public function suspend(Driver $driver)
    {
        if ($driver->tenant_id !== app('tenant_id')) {
            abort(403);
        }

        $driver->update(['status' => 'suspended']);

        return back()->with('success', 'Driver suspended');
    }

    public function activate(Driver $driver)
    {
        if ($driver->tenant_id !== app('tenant_id')) {
            abort(403);
        }

        $driver->update(['status' => 'active']);

        return back()->with('success', 'Driver activated');
    }
}
