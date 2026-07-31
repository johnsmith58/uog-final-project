<?php

namespace App\Models;

use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class UnitOwner extends BaseModel
{
    use HasFactory, SoftDeletes;

    protected $fillable = [
        'property_id',
        'building_id',
        'unit_id',
        'user_id',
        'ownership_document',
        'ownership_date',
        'remark'
    ];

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
        return $this->belongsTo(User::class);
    }
}
