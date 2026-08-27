<?php

namespace App\Models;

use App\Http\Controllers\Traits\ModelLogsActivityTrait;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Support\Str;
use Spatie\Permission\Models\Role as SpatieRole;

class Role extends SpatieRole
{
    use HasFactory, ModelLogsActivityTrait;

    protected $keyType = 'string';

    public $incrementing = false;

    protected static function boot()
    {
        parent::boot();

        static::creating(function ($model) {
            if (empty($model->{$model->getKeyName()})) {
                $model->{$model->getKeyName()} = (string) Str::uuid();
            }
        });

        static::deleting(function ($role) {
            if ($role->users()->count() > 0) {
                // Optionally, throw an exception or return an error message
                throw new \Exception('Cannot delete role with user.');
            }
        });
    }

    /**
     * This attribute taken for default log options
     */
    public function getLogDescriptionAttribute(): string
    {
        return "name '{$this->name}'";
    }

    public static $propertyOwner = 'Landlord';

    public static $tenant = 'Tenant';

    public static $systemAdmin = 'System Admin';

    public static $propertyManager = 'Property Manager';

    public static $assistantPropertyManager = 'Assistant Property Manager';

    public static function loginRoles(): array
    {
        return [
            self::$systemAdmin,
            self::$propertyManager,
            self::$assistantPropertyManager,
            self::$propertyOwner,
            self::$tenant,
        ];
    }


    public static function defaultRoles()
    {
        return [
            'System Admin',
            'Property Manager',
            'Assistant Property Manager',
            // 'Receptionist',
            // 'Accountant',
            // 'Maintenance Staff',
            // 'Security Officer',
            // 'Cleaner',
            // 'Customer Service Officer',
            // 'Technician',

            // customer
            'Landlord',
            'Tenant',
        ];
    }
}
