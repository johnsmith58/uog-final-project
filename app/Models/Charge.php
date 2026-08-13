<?php

namespace App\Models;

use App\Enums\ChargeStatusEnum;
use App\Models\Traits\ScopedToAssignedProperties;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\SoftDeletes;

class Charge extends BaseModel
{
    use HasFactory, ScopedToAssignedProperties, SoftDeletes;

    protected $fillable = [
        'user_id',
        'unit_id',
        'charge_no',
        'charge_type_id',
        'title',
        'description',
        'billing_month',
        'due_date',
        'amount',
        'paid_amount',
        'balance_amount',
        'status',
    ];

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'billing_month' => 'datetime',
            'due_date' => 'datetime',
            'status' => ChargeStatusEnum::class,
        ];
    }

    public function unit()
    {
        return $this->belongsTo(Unit::class);
    }

    public function chargeType()
    {
        return $this->belongsTo(ChargeType::class);
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function payments()
    {
        return $this->hasMany(Payment::class);
    }
}
