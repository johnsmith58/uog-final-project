<?php

namespace App\Models;

use App\Enums\ChargeAppliesToEnum;
use App\Enums\ChargeBasisEnum;
use App\Enums\ChargeFrequencyEnum;
use App\Models\Traits\ScopedToAssignedProperties;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\SoftDeletes;

class ChargeType extends BaseModel
{
    use HasFactory, ScopedToAssignedProperties, SoftDeletes;

    protected $fillable = [
        'property_id',
        'name',
        'category',
        'frequency',
        'amount',
        'basis',
        'applies_to',
        'description',
        'is_active',
    ];

    protected function casts(): array
    {
        return [
            'frequency' => ChargeFrequencyEnum::class,
            'basis' => ChargeBasisEnum::class,
            'applies_to' => ChargeAppliesToEnum::class,
            'amount' => 'decimal:2',
            'is_active' => 'boolean',
        ];
    }

    public function charges()
    {
        return $this->hasMany(Charge::class);
    }

    public function property()
    {
        return $this->belongsTo(Property::class);
    }
}
