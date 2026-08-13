<?php

namespace App\Models;

use App\Models\Traits\ScopedToAssignedProperties;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\SoftDeletes;

class Property extends BaseModel
{
    use HasFactory, ScopedToAssignedProperties, SoftDeletes;

    public function assignedStaff()
    {
        return $this->belongsToMany(User::class)->withTimestamps();
    }

    protected $fillable = [
        'code',
        'name',
        'address',
        'hotline',
        'email',
        'office',
        'hours',
        'is_active',
    ];

    public function unitOwners()
    {
        return $this->hasMany(UnitOwner::class);
    }

    public function buildings()
    {
        return $this->hasMany(Building::class);
    }

    public function units()
    {
        return $this->hasMany(Unit::class);
    }
}
