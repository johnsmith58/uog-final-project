<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use App\Models\BaseModel;

class PaymentEvidence extends BaseModel
{
    use HasFactory, SoftDeletes;

    protected $fillable = [
        'payment_id',
        'file_path',
        'file_name',
        'file_type',
        'file_size',
        'remark',
        'created_by',
        'updated_by'
    ];
    public function payment()
    {
        return $this->belongsTo(Payment::class);
    }
}