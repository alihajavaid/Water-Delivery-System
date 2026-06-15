<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Wallet extends Model
{
    protected $fillable = [
        'tenant_id', 'customer_id', 'balance', 'total_credited', 'total_debited'
    ];

    protected $casts = [
        'balance' => 'decimal:2',
        'total_credited' => 'decimal:2',
        'total_debited' => 'decimal:2',
    ];

    public function tenant(): BelongsTo
    {
        return $this->belongsTo(Tenant::class);
    }

    public function customer(): BelongsTo
    {
        return $this->belongsTo(Customer::class);
    }

    public function transactions(): HasMany
    {
        return $this->hasMany(WalletTransaction::class);
    }

    public function addBalance(float $amount, string $method, string $description): void
    {
        $this->increment('balance', $amount);
        $this->increment('total_credited', $amount);

        WalletTransaction::create([
            'tenant_id' => $this->tenant_id,
            'customer_id' => $this->customer_id,
            'type' => 'credit',
            'method' => $method,
            'amount' => $amount,
            'balance_before' => $this->balance - $amount,
            'balance_after' => $this->balance,
            'description' => $description,
        ]);
    }

    public function deductBalance(float $amount, string $method, string $description): bool
    {
        if ($this->balance < $amount) {
            return false;
        }

        $this->decrement('balance', $amount);
        $this->increment('total_debited', $amount);

        WalletTransaction::create([
            'tenant_id' => $this->tenant_id,
            'customer_id' => $this->customer_id,
            'type' => 'debit',
            'method' => $method,
            'amount' => $amount,
            'balance_before' => $this->balance + $amount,
            'balance_after' => $this->balance,
            'description' => $description,
        ]);

        return true;
    }

    public function hasSufficientBalance(float $amount): bool
    {
        return $this->balance >= $amount;
    }
}
