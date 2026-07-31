<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use App\Models\Building;
use App\Models\Property;
use App\Enums\UnitStatusEnum;
use App\Enums\UnitTypeEnum;
use App\Models\BaseModel;

class Lease extends BaseModel
{
    use HasFactory, SoftDeletes;

    protected $fillable = [
        'user_id',
        'unit_id',
        'rental_contract_status',
        'start_date',
        'end_date',
        'montly_rent_fee',
        'security_deposit_fee',
        'remark'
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
