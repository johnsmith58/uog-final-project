<?php

namespace App\Models;

use App\Models\BaseModel;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use App\Http\Controllers\Traits\ModelLogsActivityTrait;

class Setting extends BaseModel
{
    use HasFactory, SoftDeletes, ModelLogsActivityTrait;

    protected $fillable = [
        'key',
        'value'
    ];

    public function getLogDescriptionAttribute(): string
    {
        return "key '{$this->key}'";
    }

    protected $casts = [
        'value' => 'json',
    ];
}
