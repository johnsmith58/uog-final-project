<?php

namespace App\Models;

use App\Enums\ChargeTypeEnum;
use App\Enums\ChargeStatusEnum;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use App\Enums\MaintenanceFeeStatusEnum;
use App\Models\BaseModel;

class Charge extends BaseModel
{
    use HasFactory, SoftDeletes;

    protected $fillable = [
        'user_id',
        'unit_id',
        'charge_no',
        'charge_type',
        'title',
        'description',
        'billing_month',
        'due_date',
        'amount',
        'paid_amount',
        'balance_amount',
        'status'
    ];
    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'charge_type' => ChargeTypeEnum::class,
            'billing_month' => 'datetime',
            'due_date' => 'datetime',
            'status' => ChargeStatusEnum::class,
        ];
    }

    public function unit()
    {
        return $this->belongsTo(Unit::class);
    }
    
    public function payments()
    {
        return $this->hasMany(Payment::class);
    }
}
