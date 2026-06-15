<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\SoftDeletes;

class Vehicle extends Model
{
    use SoftDeletes;

    protected $fillable = [
        'tenant_id', 'registration_number', 'make', 'model', 'year',
        'status', 'license_plate', 'inspection_expiry', 'insurance_expiry',
        'capacity_units', 'current_mileage', 'notes'
    ];

    protected $casts = [
        'year' => 'integer',
        'inspection_expiry' => 'date',
        'insurance_expiry' => 'date',
        'current_mileage' => 'float',
    ];

    public function tenant(): BelongsTo
    {
        return $this->belongsTo(Tenant::class);
    }

    public function isOperational(): bool
    {
        return $this->status === 'active';
    }

    public function isInspectionValid(): bool
    {
        return $this->inspection_expiry && now()->lessThanOrEqualTo($this->inspection_expiry);
    }

    public function isInsuranceValid(): bool
    {
        return $this->insurance_expiry && now()->lessThanOrEqualTo($this->insurance_expiry);
    }
}
