<?php

namespace App\Models;

use App\Enums\NotificationChannelEnum;
use App\Enums\NotificationPriorityEnum;
use App\Enums\NotificationStatusEnum;
use App\Http\Controllers\Traits\ModelLogsActivityTrait;
use App\Models\Traits\ScopedToAssignedProperties;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\MorphTo;
use Illuminate\Database\Eloquent\SoftDeletes;

class Notification extends BaseModel
{
    use HasFactory, ModelLogsActivityTrait, ScopedToAssignedProperties, SoftDeletes;

    /**
     * The attributes that are mass assignable.
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'title',
        'batch_id',
        'property_id',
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
        'topic',
        'priority',
        'channel',
        'status',
        'recipient_label',
    ];

    protected function casts(): array
    {
        return [
            'send_at' => 'datetime',
            'read_at' => 'datetime',
            'meta_data' => 'json',
            'priority' => NotificationPriorityEnum::class,
            'channel' => NotificationChannelEnum::class,
            'status' => NotificationStatusEnum::class,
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

    public function property()
    {
        return $this->belongsTo(Property::class);
    }
}
