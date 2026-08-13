<?php

namespace App\Models;

use App\Enums\LeaseStatusEnum;
use App\Models\Traits\ScopedToAssignedProperties;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\SoftDeletes;

class Lease extends BaseModel
{
    use HasFactory, ScopedToAssignedProperties, SoftDeletes;

    protected $fillable = [
        'user_id',
        'unit_id',
        'lease_status',
        'start_date',
        'end_date',
        'montly_rent_fee',
        'security_deposit_fee',
        'remark',
    ];

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'lease_status' => LeaseStatusEnum::class,
            'start_date' => 'datetime',
            'end_date' => 'datetime',
        ];
    }

    public function unit()
    {
        return $this->belongsTo(Unit::class);
    }

    public function tenant()
    {
        return $this->belongsTo(User::class, 'user_id');
    }
}
