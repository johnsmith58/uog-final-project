<?php

namespace App\Models;

use App\Enums\MaintenanceRequestPriorityEnum;
use App\Enums\MaintenanceRequestStatusEnum;
use App\Models\Traits\ScopedToAssignedProperties;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\SoftDeletes;

class MaintenanceRequest extends BaseModel
{
    use HasFactory, ScopedToAssignedProperties, SoftDeletes;

    protected $fillable = [
        'request_user_id',
        'assigned_user_id',
        'unit_id',
        'title',
        'maintenance_request_category_id',
        'description',
        'priority',
        'status',
        'request_date',
        'completed_date',
        'remark',
        'photo_path',
        'preferred_schedule',
        'created_by',
        'updated_by',
    ];

    protected function casts(): array
    {
        return [
            'request_date' => 'datetime',
            'completed_date' => 'datetime',
            'preferred_schedule' => 'date',
            'priority' => MaintenanceRequestPriorityEnum::class,
            'status' => MaintenanceRequestStatusEnum::class,
        ];
    }

    public function requestUser()
    {
        return $this->belongsTo(User::class, 'request_user_id');
    }

    public function assignedUser()
    {
        return $this->belongsTo(User::class, 'assigned_user_id');
    }

    public function unit()
    {
        return $this->belongsTo(Unit::class);
    }

    public function maintenanceRequestCategory()
    {
        return $this->belongsTo(MaintenanceRequestCategory::class, 'maintenance_request_category_id');
    }
}
