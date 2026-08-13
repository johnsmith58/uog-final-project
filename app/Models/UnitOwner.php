<?php

namespace App\Models;

use App\Models\Traits\ScopedToAssignedProperties;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\SoftDeletes;

class UnitOwner extends BaseModel
{
    use HasFactory, ScopedToAssignedProperties, SoftDeletes;

    protected $fillable = [
        'property_id',
        'building_id',
        'unit_id',
        'user_id',
        'ownership_document',
        'ownership_date',
        'remark',
    ];

    protected function casts(): array
    {
        return [
            'ownership_date' => 'date',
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

    public function unit()
    {
        return $this->belongsTo(Unit::class);
    }

    public function propertyOwner()
    {
        return $this->belongsTo(User::class, 'user_id');
    }
}
