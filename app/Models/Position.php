<?php

namespace App\Models;

use App\Http\Controllers\Traits\ModelLogsActivityTrait;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;


class Position extends BaseModel
{
    use HasFactory, SoftDeletes;

    protected $fillable = [
        'name'
    ];
}
