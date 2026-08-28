<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Support\Facades\Storage;

class PaymentEvidence extends BaseModel
{
    use HasFactory, SoftDeletes;

    protected $fillable = [
        'payment_id',
        'file_path',
        'original_name',
        'file_size',
        'remark',
        'created_by',
        'updated_by',
    ];

    public function payment()
    {
        return $this->belongsTo(Payment::class);
    }

    public function getUrlAttribute(): string
    {
        if (! $this->file_path) {
            return '#';
        }

        if (str_starts_with($this->file_path, 'sample/') || str_starts_with($this->file_path, 'storage/')) {
            return asset($this->file_path);
        }

        return Storage::disk('public')->url($this->file_path);
    }
}
