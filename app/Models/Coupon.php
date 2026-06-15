<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\SoftDeletes;

class Coupon extends Model
{
    use SoftDeletes;

    protected $fillable = [
        'tenant_id', 'code', 'description', 'discount_type', 'discount_value',
        'min_order_amount', 'max_uses', 'max_uses_per_customer', 'used_count',
        'valid_from', 'valid_until', 'is_active'
    ];

    protected $casts = [
        'discount_value' => 'decimal:2',
        'min_order_amount' => 'decimal:2',
        'is_active' => 'boolean',
        'valid_from' => 'date',
        'valid_until' => 'date',
    ];

    public function tenant(): BelongsTo
    {
        return $this->belongsTo(Tenant::class);
    }

    public function isValid(): bool
    {
        if (!$this->is_active) {
            return false;
        }

        if ($this->max_uses && $this->used_count >= $this->max_uses) {
            return false;
        }

        if (!now()->isBetween($this->valid_from, $this->valid_until)) {
            return false;
        }

        return true;
    }

    public function getDiscountAmount(float $orderTotal): float
    {
        if ($this->discount_type === 'percentage') {
            return $orderTotal * ($this->discount_value / 100);
        }

        return min($this->discount_value, $orderTotal);
    }
}
