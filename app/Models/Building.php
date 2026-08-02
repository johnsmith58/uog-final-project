<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Building extends BaseModel
{
    use HasFactory, SoftDeletes;

    protected $fillable = [
        'property_id',
        'code',
        'name',
        'total_floor',
        'units_per_floor'
    ];

    public function property()
    {
        return $this->belongsTo(Property::class);
    }

    public function units()
    {
        return $this->hasMany(Unit::class);
    }
}
