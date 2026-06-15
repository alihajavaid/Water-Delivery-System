<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Payroll extends Model
{
    protected $fillable = [
        'tenant_id', 'driver_id', 'period_start', 'period_end',
        'deliveries_count', 'base_amount', 'bonus', 'deductions',
        'net_amount', 'status', 'payment_date', 'notes'
    ];

    protected $casts = [
        'period_start' => 'date',
        'period_end' => 'date',
        'base_amount' => 'decimal:2',
        'bonus' => 'decimal:2',
        'deductions' => 'decimal:2',
        'net_amount' => 'decimal:2',
        'payment_date' => 'date',
    ];

    public function tenant(): BelongsTo
    {
        return $this->belongsTo(Tenant::class);
    }

    public function driver(): BelongsTo
    {
        return $this->belongsTo(Driver::class);
    }

    public function isPaid(): bool
    {
        return $this->status === 'paid';
    }

    public function isApproved(): bool
    {
        return $this->status === 'approved';
    }
}
