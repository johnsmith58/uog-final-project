<?php

namespace App\Models;

use App\Enums\LeaseStatusEnum;
use App\Enums\UnitStatusEnum;
use App\Enums\UnitTypeEnum;
use App\Models\Traits\ScopedToAssignedProperties;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\SoftDeletes;

class Unit extends BaseModel
{
    use HasFactory, ScopedToAssignedProperties, SoftDeletes;

    protected $fillable = [
        'property_id',
        'building_id',
        'code',
        'floor',
        'unit_type',
        'area',
        'unit_status',
        'monthly_price',
    ];

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'unit_type' => UnitTypeEnum::class,
            'unit_status' => UnitStatusEnum::class,
        ];
    }

    public function property()
    {
        return $this->belongsTo(Property::class);
    }

    public function building()
    {
        return $this->belongsTo(Building::class);
    }

    public function unitOwners()
    {
        return $this->hasMany(UnitOwner::class);
    }

    public function leases()
    {
        return $this->hasMany(Lease::class);
    }

    public function activeLeases()
    {
        return $this->hasMany(Lease::class)
            ->where(
                'lease_status',
                LeaseStatusEnum::ACTIVE
            );
    }

    public function maintenanceFees()
    {
        return $this->hasMany(MaintenanceFee::class);
    }
}
