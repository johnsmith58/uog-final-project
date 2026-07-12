<?php

namespace App\Models;

use App\Models\BaseModel;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Database\Eloquent\Relations\MorphTo;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use App\Http\Controllers\Traits\ModelLogsActivityTrait;

class Notification extends BaseModel
{
    use HasFactory, SoftDeletes, ModelLogsActivityTrait;

    /**
     * The attributes that are mass assignable.
     *
     * @var array<int, string>
     */

    protected $fillable = [
        'title',
        'zh_title',
        'content',
        'zh_content',
        'modelable_type',
        'modelable_id',
        'receiverable_type',
        'receiverable_id',
        'senderable_type',
        'senderable_id',
        'send_at',
        'read_at',
        'is_system',
        'meta_data',
        'body',
        'zh_body',
        'topic'
    ];

    protected function casts(): array
    {
        return [
            'send_at' => 'datetime',
            'read_at' => 'datetime',
            'meta_data' => 'json'
        ];
    }

    public function getLogDescriptionAttribute(): string
    {
        return "title '{$this->title}'";
    }

    public function modelable(): MorphTo
    {
        return $this->morphTo();
    }
    public function receiverable(): MorphTo
    {
        return $this->morphTo();
    }
    public function senderable(): MorphTo
    {
        return $this->morphTo();
    }
}
