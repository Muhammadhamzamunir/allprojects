<?php

namespace App\Models\BusinessPortal;

use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Notifications\Notifiable;
use Laravel\Sanctum\HasApiTokens;
use Spatie\Permission\Traits\HasRoles;

/**
 * @property $first_name
 * @property $last_name
 * @property $full_name
 * @property $email
 * @property $phone
 * @property $password
 */
class Admin extends Authenticatable
{
    use HasUuids, HasApiTokens, HasFactory, Notifiable, HasRoles;

    /**
     * The attributes that are mass assignable.
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'first_name',
        'last_name',
        'email',
        'phone',
        'password',
    ];

    /**
     * The attributes that should be hidden for serialization.
     *
     * @var array<int, string>
     */
    protected $hidden = [
        'password',
    ];


    /**
     * @var string[]
     */
    protected $appends = ['full_name', 'prefix_name'];

    /**
     * @return string
     */
    public function getFullNameAttribute(): string
    {
        return $this->first_name . ' ' . $this->last_name;
    }

    /**
     * @return string
     */
    public function getPrefixNameAttribute(): string
    {
        return  substr($this->first_name, 0, 1).''.substr($this->last_name, 0, 1);
    }
}
