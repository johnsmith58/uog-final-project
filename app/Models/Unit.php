<?php

namespace App\Models;

use App\Enums\UnitStatusEnum;
use App\Enums\UnitTypeEnum;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\SoftDeletes;

class Unit extends BaseModel
{
    use HasFactory, SoftDeletes;

    protected $fillable = [
        'property_id',
        'building_id',
        'code',
        'floor',
        'unit_type',
        'area',
        'unit_status'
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
}
