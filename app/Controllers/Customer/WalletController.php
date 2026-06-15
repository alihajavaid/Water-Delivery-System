<?php

namespace App\Controllers\Customer;

use App\Models\Customer;
use App\Models\Wallet;
use App\Models\WalletTransaction;
use Illuminate\Http\Request;

class WalletController
{
    public function index()
    {
        $customer = auth()->user()->customer ?? Customer::where('user_id', auth()->id())->first();

        $wallet = Wallet::firstOrCreate(
            ['customer_id' => $customer->id],
            ['tenant_id' => app('tenant_id'), 'balance' => 0]
        );

        $transactions = WalletTransaction::where('customer_id', $customer->id)
            ->latest()
            ->paginate(20);

        return view('customer.wallet.index', [
            'wallet' => $wallet,
            'transactions' => $transactions,
        ]);
    }

    public function addFunds()
    {
        return view('customer.wallet.add-funds');
    }

    public function processAddFunds(Request $request)
    {
        $validated = $request->validate([
            'amount' => 'required|numeric|min:10|max:10000',
            'payment_method' => 'required|in:bank_transfer,paytabs,telr',
        ]);

        $customer = auth()->user()->customer ?? Customer::where('user_id', auth()->id())->first();
        $wallet = Wallet::firstOrCreate(
            ['customer_id' => $customer->id],
            ['tenant_id' => app('tenant_id'), 'balance' => 0]
        );

        // Process payment based on method
        // This would integrate with payment gateway

        $wallet->addBalance(
            $validated['amount'],
            'cash_reload',
            "Wallet reload via {$validated['payment_method']}"
        );

        return redirect()->route('customer.wallet.index')
            ->with('success', 'Funds added successfully!');
    }
}
