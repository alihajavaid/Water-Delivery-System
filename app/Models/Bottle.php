<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\SoftDeletes;

class Bottle extends Model
{
    use SoftDeletes;

    protected $fillable = [
        'tenant_id', 'bottle_code', 'customer_id', 'status', 'condition',
        'issue_date', 'return_date', 'deposit_amount', 'deposit_returned'
    ];

    protected $casts = [
        'issue_date' => 'date',
        'return_date' => 'date',
        'deposit_amount' => 'decimal:2',
        'deposit_returned' => 'boolean',
    ];

    public function tenant(): BelongsTo
    {
        return $this->belongsTo(Tenant::class);
    }

    public function customer(): BelongsTo
    {
        return $this->belongsTo(Customer::class);
    }

    public function isActive(): bool
    {
        return $this->status === 'with_customer';
    }

    public function isReturned(): bool
    {
        return $this->status === 'returned';
    }

    public function markAsReturned(): void
    {
        $this->update([
            'status' => 'returned',
            'return_date' => now()->toDateString(),
            'condition' => 'good',
        ]);
    }

    public function markAsLost(): void
    {
        $this->update([
            'status' => 'lost',
            'condition' => 'lost',
        ]);
    }

    public function markAsDamaged(): void
    {
        $this->update([
            'status' => 'damaged',
            'condition' => 'damaged',
        ]);
    }
}
