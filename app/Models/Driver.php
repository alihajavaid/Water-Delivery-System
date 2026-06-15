<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;

class Driver extends Model
{
    use SoftDeletes;

    protected $fillable = [
        'tenant_id', 'user_id', 'name', 'email', 'phone', 'avatar',
        'license_number', 'license_expiry', 'license_image',
        'national_id', 'national_id_image', 'status', 'daily_rate',
        'balance', 'deliveries_count', 'rating', 'vehicle_id', 'last_active_at'
    ];

    protected $casts = [
        'license_expiry' => 'date',
        'daily_rate' => 'decimal:2',
        'balance' => 'decimal:2',
        'rating' => 'float',
        'last_active_at' => 'datetime',
    ];

    public function tenant(): BelongsTo
    {
        return $this->belongsTo(Tenant::class);
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function deliveries(): HasMany
    {
        return $this->hasMany(Delivery::class);
    }

    public function routes(): HasMany
    {
        return $this->hasMany(Route::class);
    }

    public function expenses(): HasMany
    {
        return $this->hasMany(Expense::class);
    }

    public function payrolls(): HasMany
    {
        return $this->hasMany(Payroll::class);
    }

    public function isAvailable(): bool
    {
        return $this->status === 'active';
    }

    public function getNetBalance(): float
    {
        return (float) $this->balance;
    }
}
