<?php

namespace App\Models;

// use Illuminate\Contracts\Auth\MustVerifyEmail;

use App\Enums\GenderEnum;
use Illuminate\Support\Str;
use Laravel\Sanctum\HasApiTokens;
use Illuminate\Support\Facades\DB;
use Illuminate\Notifications\Notifiable;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use App\Http\Controllers\Traits\ModelLogsActivityTrait;
use Illuminate\Foundation\Auth\User as Authenticatable;

class User extends Authenticatable
{
    use HasFactory, Notifiable, HasApiTokens, SoftDeletes, ModelLogsActivityTrait;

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
    }

    /**
     * This attribute taken for default log options
     */
    public function getLogDescriptionAttribute(): string
    {
        return "name '{$this->name}'";
    }

    /**
     * The attributes that are mass assignable.
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'name',
        'email',
        'password',
        'phone_number',
        'phone_number_verified_at',
        'dob',
        'gender',
        'identification_number',
        'reset_code',
        'email_verified_at',
        'profile_img_src',
        'lang',
        'is_active',
        'del_options',
        'plato_id',
        'fcm_token',
        'device_type',
        'app_version',
        'is_reg',
        'created_at'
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
            'dob' => 'datetime',
            'is_active' => 'bool',
            'del_options' => 'json'
        ];
    }

    public function permissions()
    {
        return $this->belongsToMany(Permission::class);
    }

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
