<?php

use Illuminate\Support\Facades\Route;
use App\Controllers\Auth\AuthController;
use App\Controllers\Customer\DashboardController as CustomerDashboardController;
use App\Controllers\Customer\OrderController as CustomerOrderController;
use App\Controllers\Customer\WalletController;
use App\Controllers\Customer\AddressController;
use App\Controllers\Driver\DashboardController as DriverDashboardController;
use App\Controllers\Driver\DeliveryController;
use App\Controllers\Admin\DashboardController as AdminDashboardController;
use App\Controllers\Admin\CustomerController;
use App\Controllers\Admin\DriverController;
use App\Controllers\Admin\OrderController as AdminOrderController;
use App\Controllers\Admin\ProductController;
use App\Controllers\Admin\FinanceController;

// Public Routes
Route::middleware(['web'])->group(function () {
    // Authentication
    Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AuthController::class, 'login']);
    Route::get('/register', [AuthController::class, 'showRegister'])->name('register');
    Route::post('/register', [AuthController::class, 'register']);
    Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

    // Tenant Registration
    Route::get('/register-tenant', [AuthController::class, 'showTenantRegister'])->name('register-tenant');
    Route::post('/register-tenant', [AuthController::class, 'registerTenant']);

    // Public Website (placeholder)
    Route::get('/', fn() => view('public.home'))->name('public.home');
    Route::get('/about', fn() => view('public.about'))->name('public.about');
    Route::get('/products', fn() => view('public.products'))->name('public.products');
    Route::get('/contact', fn() => view('public.contact'))->name('public.contact');
});

// Customer Routes
Route::middleware(['auth', 'customer'])->prefix('customer')->name('customer.')->group(function () {
    Route::get('/dashboard', [CustomerDashboardController::class, 'index'])->name('dashboard');
    Route::get('/profile', [CustomerDashboardController::class, 'profile'])->name('profile');
    Route::post('/profile', [CustomerDashboardController::class, 'updateProfile']);

    // Orders
    Route::prefix('orders')->name('orders.')->group(function () {
        Route::get('/', [CustomerOrderController::class, 'index'])->name('index');
        Route::get('/create', [CustomerOrderController::class, 'create'])->name('create');
        Route::post('/', [CustomerOrderController::class, 'store'])->name('store');
        Route::get('/{order}', [CustomerOrderController::class, 'show'])->name('show');
        Route::post('/{order}/cancel', [CustomerOrderController::class, 'cancel'])->name('cancel');
        Route::get('/{order}/track', [CustomerOrderController::class, 'track'])->name('track');
    });

    // Addresses
    Route::prefix('addresses')->name('addresses.')->group(function () {
        Route::get('/', [AddressController::class, 'index'])->name('index');
        Route::get('/create', [AddressController::class, 'create'])->name('create');
        Route::post('/', [AddressController::class, 'store'])->name('store');
        Route::get('/{address}/edit', [AddressController::class, 'edit'])->name('edit');
        Route::put('/{address}', [AddressController::class, 'update'])->name('update');
        Route::delete('/{address}', [AddressController::class, 'delete'])->name('delete');
    });

    // Wallet
    Route::prefix('wallet')->name('wallet.')->group(function () {
        Route::get('/', [WalletController::class, 'index'])->name('index');
        Route::get('/add-funds', [WalletController::class, 'addFunds'])->name('add-funds');
        Route::post('/add-funds', [WalletController::class, 'processAddFunds']);
    });
});

// Driver Routes
Route::middleware(['auth', 'driver'])->prefix('driver')->name('driver.')->group(function () {
    Route::get('/dashboard', [DriverDashboardController::class, 'index'])->name('dashboard');
    Route::get('/assignments', [DriverDashboardController::class, 'assignments'])->name('assignments');
    Route::post('/assignments/{delivery}/accept', [DriverDashboardController::class, 'acceptAssignment'])->name('accept-assignment');

    // Deliveries
    Route::prefix('deliveries')->name('deliveries.')->group(function () {
        Route::get('/{delivery}', [DeliveryController::class, 'show'])->name('show');
        Route::post('/{delivery}/start', [DeliveryController::class, 'start'])->name('start');
        Route::post('/{delivery}/complete', [DeliveryController::class, 'complete'])->name('complete');
    });

    Route::get('/earnings', [DeliveryController::class, 'earnings'])->name('earnings');
});

// Admin Routes
Route::middleware(['auth', 'admin'])->prefix('admin')->name('admin.')->group(function () {
    Route::get('/dashboard', [AdminDashboardController::class, 'index'])->name('dashboard');

    // Customers
    Route::resource('customers', CustomerController::class);
    Route::delete('/customers/{customer}', [CustomerController::class, 'delete'])->name('customers.delete');

    // Drivers
    Route::resource('drivers', DriverController::class);
    Route::post('/drivers/{driver}/suspend', [DriverController::class, 'suspend'])->name('drivers.suspend');
    Route::post('/drivers/{driver}/activate', [DriverController::class, 'activate'])->name('drivers.activate');
    Route::delete('/drivers/{driver}', [DriverController::class, 'delete'])->name('drivers.delete');

    // Orders
    Route::resource('orders', AdminOrderController::class);
    Route::post('/orders/{order}/confirm', [AdminOrderController::class, 'confirm'])->name('orders.confirm');
    Route::post('/orders/{order}/cancel', [AdminOrderController::class, 'cancel'])->name('orders.cancel');

    // Products
    Route::resource('products', ProductController::class);
    Route::delete('/products/{product}', [ProductController::class, 'delete'])->name('products.delete');

    // Finance
    Route::prefix('finance')->name('finance.')->group(function () {
        Route::get('/dashboard', [FinanceController::class, 'dashboard'])->name('dashboard');
        Route::get('/expenses', [FinanceController::class, 'expenses'])->name('expenses');
        Route::get('/expenses/create', [FinanceController::class, 'createExpense'])->name('create-expense');
        Route::post('/expenses', [FinanceController::class, 'storeExpense'])->name('store-expense');
        Route::get('/payroll', [FinanceController::class, 'payroll'])->name('payroll');
        Route::get('/payroll/generate', [FinanceController::class, 'generatePayroll'])->name('generate-payroll');
        Route::post('/payroll/process', [FinanceController::class, 'processPayroll'])->name('process-payroll');
        Route::post('/payroll/{payroll}/approve', [FinanceController::class, 'approvePayroll'])->name('approve-payroll');
        Route::post('/payroll/{payroll}/pay', [FinanceController::class, 'payPayroll'])->name('pay-payroll');
    });
});

// Fallback route
Route::fallback(function () {
    return view('errors.404');
});
