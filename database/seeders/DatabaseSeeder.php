<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Tenant;
use App\Models\User;
use App\Models\Customer;
use App\Models\Driver;
use App\Models\Product;
use App\Models\Wallet;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // Create a sample tenant
        $tenant = Tenant::create([
            'name' => 'OasisFlow Demo',
            'slug' => 'oasisflow-demo',
            'email' => 'demo@oasisflow.local',
            'phone' => '+966501234567',
            'primary_color' => '#0099ff',
            'secondary_color' => '#00cfff',
            'status' => 'active',
            'plan' => 'professional',
            'is_active' => true,
            'trial_starts_at' => now(),
            'trial_ends_at' => now()->addDays(30),
            'subscription_starts_at' => now(),
            'subscription_ends_at' => now()->addMonth(),
        ]);

        // Create admin user
        $admin = User::create([
            'tenant_id' => $tenant->id,
            'name' => 'Admin User',
            'email' => 'admin@oasisflow.local',
            'phone' => '+966501111111',
            'password' => bcrypt('admin123'),
            'role' => 'tenant_admin',
            'is_active' => true,
        ]);

        // Create sample customers
        for ($i = 1; $i <= 5; $i++) {
            $customer = Customer::create([
                'tenant_id' => $tenant->id,
                'name' => "Customer $i",
                'email' => "customer$i@example.com",
                'phone' => "+96650{$i}000000",
                'is_active' => true,
            ]);

            // Create wallet for each customer
            Wallet::create([
                'tenant_id' => $tenant->id,
                'customer_id' => $customer->id,
                'balance' => rand(100, 500),
            ]);
        }

        // Create sample drivers
        for ($i = 1; $i <= 3; $i++) {
            $driverUser = User::create([
                'tenant_id' => $tenant->id,
                'name' => "Driver $i",
                'email' => "driver$i@oasisflow.local",
                'phone' => "+966502{$i}00000",
                'password' => bcrypt('driver123'),
                'role' => 'driver',
                'is_active' => true,
            ]);

            Driver::create([
                'tenant_id' => $tenant->id,
                'user_id' => $driverUser->id,
                'name' => "Driver $i",
                'email' => "driver$i@oasisflow.local",
                'phone' => "+966502{$i}00000",
                'license_number' => "DL-{$i}-2024",
                'license_expiry' => now()->addYears(5),
                'national_id' => "ID-{$i}-2024",
                'status' => 'active',
                'daily_rate' => 100,
                'rating' => 4.8,
            ]);
        }

        // Create sample products
        $products = [
            [
                'name' => '5L Premium Water',
                'description' => 'Premium 5-liter bottled water',
                'type' => 'water_bottle',
                'size_liters' => 5,
                'sku' => 'WB-5L-001',
                'price' => 12,
                'deposit_amount' => 5,
                'stock_quantity' => 100,
                'reorder_level' => 20,
            ],
            [
                'name' => '10L Family Pack',
                'description' => 'Family-size 10-liter water bottle',
                'type' => 'water_bottle',
                'size_liters' => 10,
                'sku' => 'WB-10L-001',
                'price' => 20,
                'deposit_amount' => 10,
                'stock_quantity' => 80,
                'reorder_level' => 15,
            ],
            [
                'name' => '20L Bulk Water',
                'description' => 'Large 20-liter water jug',
                'type' => 'water_jar',
                'size_liters' => 20,
                'sku' => 'WJ-20L-001',
                'price' => 35,
                'deposit_amount' => 15,
                'stock_quantity' => 50,
                'reorder_level' => 10,
            ],
            [
                'name' => 'Water Cooler',
                'description' => 'Electric water cooler',
                'type' => 'cooler',
                'size_liters' => 0,
                'sku' => 'WC-EC-001',
                'price' => 299,
                'deposit_amount' => 0,
                'stock_quantity' => 5,
                'reorder_level' => 2,
            ],
        ];

        foreach ($products as $product) {
            Product::create([
                'tenant_id' => $tenant->id,
                ...$product,
            ]);
        }
    }
}
