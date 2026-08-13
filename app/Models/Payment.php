<?php

namespace App\Models;

use App\Enums\PaymentMethodTypeEnum;
use App\Enums\PaymentStatusEnum;
use App\Models\Traits\ScopedToAssignedProperties;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\SoftDeletes;

class Payment extends BaseModel
{
    use HasFactory, ScopedToAssignedProperties, SoftDeletes;

    protected $fillable = [
        'payment_no',
        'user_id',
        'charge_id',
        'amount',
        'payment_method_type',
        'reference_no',
        'paid_at',
        'status',
        'verified_by',
        'verified_at',
        'remark',
        'created_by',
        'updated_by',
    ];

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'payment_method_type' => PaymentMethodTypeEnum::class,
            'paid_at' => 'datetime',
            'status' => PaymentStatusEnum::class,
            'verified_at' => 'datetime',
        ];
    }

    public function evidences()
    {
        return $this->hasMany(PaymentEvidence::class);
    }

    public function charge()
    {
        return $this->belongsTo(Charge::class);
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function verifier()
    {
        return $this->belongsTo(User::class, 'verified_by');
    }

    public function invoice()
    {
        return $this->hasOne(Invoice::class);
    }
}
