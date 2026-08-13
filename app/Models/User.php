<?php

namespace App\Models;

// use Illuminate\Contracts\Auth\MustVerifyEmail;

use App\Enums\EmploymentStatusEnum;
use App\Enums\EmploymentTypeEnum;
use App\Enums\GenderEnum;
use App\Enums\LeaseStatusEnum;
use App\Http\Controllers\Traits\ModelLogsActivityTrait;
use App\Models\Traits\AuditableByUser;
use Exception;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Illuminate\Support\Str;
use Spatie\Permission\Traits\HasRoles;

class User extends Authenticatable
{
    use AuditableByUser, HasFactory, HasRoles, ModelLogsActivityTrait, Notifiable, SoftDeletes;

    protected $keyType = 'string';

    public $incrementing = false;

    protected static function boot()
    {
        parent::boot();

        static::creating(function ($model) {
            if (empty($model->{$model->getKeyName()})) {
                $model->{$model->getKeyName()} = (string) Str::uuid();
                $model->staff_id = $model->generateNextId();
            }
        });
    }

    /**
     * This attribute taken for default log options
     */
    public function getLogDescriptionAttribute(): string
    {
        return "username '{$this->username}'";
    }

    /**
     * The attributes that are mass assignable.
     *
     * @var array<int, string>
     */
    protected $fillable = [
        // basic info,
        'staff_id',
        'name',
        'dob',
        'gender',
        'nationality',
        'identification_number',
        'lang',
        'profile_img_src',
        'assigned_property_id',

        // contact info
        'phone_number',
        'phone_number_verified_at',
        'email',
        'email_verified_at',
        'emergency_contact_name',
        'emergency_contact_phone',
        'residential_address',

        // employment info
        'position_id',
        'department_id',
        'employment_type',
        'employment_status',
        'joined_date',
        'end_date',

        'username',
        'password',
        'is_active',

        'reset_code',
        'del_options',
        'fcm_token',
        'device_type',
        'app_version',
        'is_reg',
        'created_at',
    ];

    /**
     * The attributes that should be hidden for serialization.
     *
     * @var array<int, string>
     */
    protected $hidden = [
        'password',
        'remember_token',
    ];

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
            'gender' => GenderEnum::class,
            'employment_type' => EmploymentTypeEnum::class,
            'employment_status' => EmploymentStatusEnum::class,
            'dob' => 'datetime',
            'joined_date' => 'datetime',
            'end_date' => 'datetime',
            'is_active' => 'bool',
            'del_options' => 'json',
        ];
    }

    public function position()
    {
        return $this->belongsTo(Position::class);
    }

    public function department()
    {
        return $this->belongsTo(Department::class);
    }

    public static function nextPrefix($prefix)
    {
        // Convert letters to array
        $chars = str_split($prefix);

        $i = count($chars) - 1;

        while ($i >= 0) {
            if ($chars[$i] != 'Z') {
                $chars[$i] = chr(ord($chars[$i]) + 1);

                return implode('', $chars);
            }

            $chars[$i] = 'A';
            $i--;
        }

        // All Z's -> prepend Z
        return 'Z'.implode('', $chars);
    }

    public static function generateNextId()
    {
        $lastId = self::orderBy('staff_id', 'desc')->value('staff_id') ?? 'USERA0000000';

        if (! preg_match('/^USER([A-Z]+)(\d{7})$/', $lastId, $matches)) {
            throw new Exception('Invalid ID format.');
        }

        $prefix = $matches[1];
        $number = (int) $matches[2];

        if ($number < 9999999) {
            $number++;
        } else {
            $number = 0;
            $prefix = self::nextPrefix($prefix);
        }

        return 'USER'.$prefix.str_pad($number, 7, '0', STR_PAD_LEFT);
    }

    public function unitOwners()
    {
        return $this->hasMany(UnitOwner::class);
    }

    public function ownedUnits()
    {
        return $this->belongsToMany(
            Unit::class,
            'unit_owners',
            'user_id',
            'unit_id'
        )->withPivot([
            'property_id',
            'building_id',
            'ownership_document',
            'ownership_date',
            'remark',
        ]);
    }

    public function leases()
    {
        return $this->hasMany(Lease::class, 'user_id');
    }

    public function rentedUnits()
    {
        return $this->belongsToMany(
            Unit::class,
            'leases',
            'user_id',
            'unit_id'
        )->withPivot([
            'lease_status',
            'start_date',
            'end_date',
            'montly_rent_fee',
            'security_deposit_fee',
            'remark',
        ]);
    }

    public function activeRentedUnits()
    {
        return $this->belongsToMany(
            Unit::class,
            'leases',
            'user_id',
            'unit_id'
        )->wherePivot('lease_status', LeaseStatusEnum::ACTIVE)->withPivot([
            'lease_status',
            'start_date',
            'end_date',
            'montly_rent_fee',
            'security_deposit_fee',
            'remark',
        ]);
    }

    public function assignedProperty()
    {
        return $this->belongsTo(Property::class, 'assigned_property_id');
    }

    public function assignedProperties()
    {
        return $this->belongsToMany(Property::class)->withoutGlobalScopes()->withTimestamps();
    }

    public function scopeForProperties($query, $propertyIds)
    {
        return $query->where(function ($userQuery) use ($propertyIds) {
            $userQuery->whereHas('unitOwners', fn ($ownerQuery) => $ownerQuery->whereIn('property_id', $propertyIds))
                ->orWhereHas('leases.unit', fn ($leaseQuery) => $leaseQuery->whereIn('property_id', $propertyIds));
        });
    }

    public function maintenanceRequests()
    {
        return $this->hasMany(MaintenanceRequest::class, 'request_user_id');
    }

    public function assignedMaintenanceRequests()
    {
        return $this->hasMany(MaintenanceRequest::class, 'assigned_user_id');
    }

    public function charges()
    {
        return $this->hasManyThrough(
            Charge::class,
            UnitOwner::class,
            'user_id',   // Foreign key on unit_owners
            'unit_id',   // Foreign key on charges
            'id',        // Local key on users
            'unit_id'    // Local key on unit_owners
        );
    }

    public function invoices()
    {
        return $this->hasMany(Invoice::class);
    }

    // public function permissions()
    // {
    //     return $this->belongsToMany(Permission::class);
    // }

    // public function bookings()
    // {
    //     return $this->hasMany(Booking::class);
    // }

    // public function invoices()
    // {
    //     return $this->hasMany(Invoice::class);
    // }

    // public function members()
    // {
    //     return $this->hasMany(PatientMember::class, 'user_id');
    // }

    // public function userFolderAttachments()
    // {
    //     return $this->hasMany(UserFolderAttachment::class, 'user_id');
    // }
}
