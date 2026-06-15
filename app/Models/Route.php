<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;

class Route extends Model
{
    use SoftDeletes;

    protected $fillable = [
        'tenant_id', 'driver_id', 'route_name', 'status',
        'stops_count', 'estimated_distance_km', 'estimated_duration_minutes',
        'assigned_date', 'waypoints'
    ];

    protected $casts = [
        'estimated_distance_km' => 'float',
        'assigned_date' => 'date',
        'waypoints' => 'json',
    ];

    public function tenant(): BelongsTo
    {
        return $this->belongsTo(Tenant::class);
    }

    public function driver(): BelongsTo
    {
        return $this->belongsTo(Driver::class);
    }

    public function deliveries(): HasMany
    {
        return $this->hasMany(Delivery::class);
    }

    public function isActive(): bool
    {
        return $this->status === 'active';
    }
}
