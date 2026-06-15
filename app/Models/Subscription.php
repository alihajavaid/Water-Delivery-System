<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\SoftDeletes;

class Subscription extends Model
{
    use SoftDeletes;

    protected $fillable = [
        'tenant_id', 'customer_id', 'subscription_name', 'description',
        'frequency_days', 'status', 'started_at', 'paused_at', 'cancelled_at',
        'next_delivery_date', 'items', 'monthly_cost', 'delivery_count'
    ];

    protected $casts = [
        'frequency_days' => 'integer',
        'started_at' => 'date',
        'paused_at' => 'date',
        'cancelled_at' => 'date',
        'next_delivery_date' => 'date',
        'items' => 'json',
        'monthly_cost' => 'decimal:2',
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
        return $this->status === 'active';
    }

    public function isDue(): bool
    {
        return $this->isActive() && now()->toDateString() === $this->next_delivery_date->toDateString();
    }

    public function pause(): void
    {
        $this->update([
            'status' => 'paused',
            'paused_at' => now()->toDateString(),
        ]);
    }

    public function resume(): void
    {
        $this->update([
            'status' => 'active',
            'paused_at' => null,
        ]);
    }
}
