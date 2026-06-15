<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Address extends Model
{
    protected $fillable = [
        'tenant_id', 'customer_id', 'label', 'address', 'city',
        'state', 'postal_code', 'country', 'latitude', 'longitude',
        'instructions', 'is_default'
    ];

    protected $casts = [
        'latitude' => 'float',
        'longitude' => 'float',
        'is_default' => 'boolean',
    ];

    public function tenant(): BelongsTo
    {
        return $this->belongsTo(Tenant::class);
    }

    public function customer(): BelongsTo
    {
        return $this->belongsTo(Customer::class);
    }

    public function getFullAddress(): string
    {
        return "{$this->address}, {$this->city}, {$this->state} {$this->postal_code}";
    }
}
