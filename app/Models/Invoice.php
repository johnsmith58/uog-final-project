<?php

namespace App\Models;

use App\Enums\InvoiceTypeEnum;
use App\Models\Traits\ScopedToAssignedProperties;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Support\Facades\DB;

class Invoice extends BaseModel
{
    use HasFactory, ScopedToAssignedProperties, SoftDeletes;

    protected $fillable = [
        'invoice_no',
        'payment_id',
        'user_id',
        'unit_id',
        'type',
        'amount',
        'issued_at',
        'invoice_file_path',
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
            'issued_at' => 'datetime',
            'type' => InvoiceTypeEnum::class,
        ];
    }

    public function payment()
    {
        return $this->belongsTo(Payment::class);
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function unit()
    {
        return $this->belongsTo(Unit::class);
    }

    public static function generateNextInvoiceNo(): string
    {
        return DB::transaction(function () {

            $prefix = 'INV-'.now()->format('Ym').'-';

            $lastInvoice = self::where('invoice_no', 'like', $prefix.'%')
                ->lockForUpdate()
                ->orderByDesc('invoice_no')
                ->first();

            if (! $lastInvoice) {
                return $prefix.'000001';
            }

            $lastNumber = (int) substr($lastInvoice->invoice_no, -6);

            return $prefix.str_pad($lastNumber + 1, 6, '0', STR_PAD_LEFT);
        });
    }
}
