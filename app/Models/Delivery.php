<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\SoftDeletes;

class Delivery extends Model
{
    use SoftDeletes;

    protected $fillable = [
        'tenant_id', 'order_id', 'driver_id', 'route_id', 'delivery_number',
        'status', 'assigned_at', 'departed_at', 'arrived_at', 'completed_at',
        'latitude_picked', 'longitude_picked', 'latitude_delivered', 'longitude_delivered',
        'signature_image', 'proof_image', 'notes', 'bottles_delivered', 'bottles_returned'
    ];

    protected $casts = [
        'assigned_at' => 'datetime',
        'departed_at' => 'datetime',
        'arrived_at' => 'datetime',
        'completed_at' => 'datetime',
        'latitude_picked' => 'float',
        'longitude_picked' => 'float',
        'latitude_delivered' => 'float',
        'longitude_delivered' => 'float',
    ];

    public function tenant(): BelongsTo
    {
        return $this->belongsTo(Tenant::class);
    }

    public function order(): BelongsTo
    {
        return $this->belongsTo(Order::class);
    }

    public function driver(): BelongsTo
    {
        return $this->belongsTo(Driver::class);
    }

    public function route(): BelongsTo
    {
        return $this->belongsTo(Route::class);
    }

    public function isCompleted(): bool
    {
        return $this->status === 'completed';
    }

    public function isInTransit(): bool
    {
        return $this->status === 'in_transit';
    }
}
