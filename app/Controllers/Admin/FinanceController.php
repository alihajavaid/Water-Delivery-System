<?php

namespace App\Controllers\Admin;

use App\Models\Order;
use App\Models\Expense;
use App\Models\Payroll;
use App\Models\Driver;
use App\Services\FinanceService;
use Illuminate\Http\Request;
use Carbon\Carbon;

class FinanceController
{
    public function __construct(protected FinanceService $financeService) {}

    public function dashboard()
    {
        $tenant = app('tenant');
        $from = request('from') ? Carbon::parse(request('from')) : now()->startOfMonth();
        $to = request('to') ? Carbon::parse(request('to')) : now()->endOfMonth();

        $stats = [
            'revenue' => $this->financeService->getTenantRevenue($tenant, $from, $to),
            'expenses' => $this->financeService->getTenantExpenses($tenant, $from, $to),
            'profit' => $this->financeService->getTenantProfit($tenant, $from, $to),
            'total_orders' => Order::where('tenant_id', $tenant->id)
                ->where('status', 'delivered')
                ->whereBetween('created_at', [$from, $to])
                ->count(),
        ];

        $topProducts = Order::where('tenant_id', $tenant->id)
            ->whereBetween('created_at', [$from, $to])
            ->join('order_items', 'orders.id', '=', 'order_items.order_id')
            ->selectRaw('order_items.product_name, SUM(order_items.quantity) as total_qty')
            ->groupBy('order_items.product_name')
            ->orderByDesc('total_qty')
            ->take(10)
            ->get();

        return view('admin.finance.dashboard', [
            'stats' => $stats,
            'topProducts' => $topProducts,
            'from' => $from,
            'to' => $to,
        ]);
    }

    public function expenses()
    {
        $expenses = Expense::where('tenant_id', app('tenant_id'))
            ->latest()
            ->paginate(20);

        return view('admin.finance.expenses', ['expenses' => $expenses]);
    }

    public function createExpense()
    {
        $drivers = Driver::where('tenant_id', app('tenant_id'))->get();

        return view('admin.finance.create-expense', ['drivers' => $drivers]);
    }

    public function storeExpense(Request $request)
    {
        $validated = $request->validate([
            'category' => 'required|in:fuel,maintenance,salary,rent,utilities,supplies,other',
            'description' => 'required|string|max:255',
            'amount' => 'required|numeric|min:0',
            'expense_date' => 'required|date',
            'driver_id' => 'nullable|exists:drivers,id',
        ]);

        Expense::create([
            'tenant_id' => app('tenant_id'),
            ...$validated,
        ]);

        return redirect()->route('admin.finance.expenses')
            ->with('success', 'Expense recorded successfully');
    }

    public function payroll()
    {
        $payroll = Payroll::where('tenant_id', app('tenant_id'))
            ->with('driver')
            ->latest()
            ->paginate(20);

        return view('admin.finance.payroll', ['payroll' => $payroll]);
    }

    public function generatePayroll()
    {
        $drivers = Driver::where('tenant_id', app('tenant_id'))
            ->where('status', 'active')
            ->get();

        return view('admin.finance.generate-payroll', ['drivers' => $drivers]);
    }

    public function processPayroll(Request $request)
    {
        $validated = $request->validate([
            'driver_id' => 'required|exists:drivers,id',
            'period_start' => 'required|date',
            'period_end' => 'required|date|after:period_start',
        ]);

        $driver = Driver::find($validated['driver_id']);

        if ($driver->tenant_id !== app('tenant_id')) {
            abort(403);
        }

        $payroll = $this->financeService->generatePayroll(
            $driver,
            Carbon::parse($validated['period_start']),
            Carbon::parse($validated['period_end'])
        );

        return redirect()->route('admin.finance.payroll')
            ->with('success', 'Payroll generated successfully');
    }

    public function approvePayroll(Payroll $payroll)
    {
        if ($payroll->tenant_id !== app('tenant_id')) {
            abort(403);
        }

        $this->financeService->approvePayroll($payroll);

        return back()->with('success', 'Payroll approved');
    }

    public function payPayroll(Payroll $payroll)
    {
        if ($payroll->tenant_id !== app('tenant_id')) {
            abort(403);
        }

        $this->financeService->payPayroll($payroll);

        return back()->with('success', 'Payroll processed');
    }
}
