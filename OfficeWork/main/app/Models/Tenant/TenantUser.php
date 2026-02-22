<?php

namespace App\Models\Tenant;

use App\Models\Admin\BusinessBranch;
use App\Models\Admin\EmployeeShift;
use App\Models\Admin\TransactionRegister;
use App\Models\RefreshToken;
use App\Models\Tenant;
use App\Traits\CurrentBranchScopeTrait;
use Illuminate\Auth\Passwords\CanResetPassword;
use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Laravel\Sanctum\HasApiTokens;
use Spatie\Permission\Traits\HasRoles;

/**
 *  @property $first_name
 *  @property $last_name
 *  @property $email
 *  @property $phone
 *  @property $joining_date
 *  @property $role
 *  @property $password
 *  @property $pin
 */

class TenantUser extends Authenticatable
{
    use HasUuids, HasFactory, Notifiable, CanResetPassword;

    /**
     * @var string
     */
    protected $connection = 'mysql';

    /**
     * @var string
     */
    protected $table = 'users';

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
        'joining_date',
        'role',
        'password',
        'pin',
        'time_zone',
        'is_locked',
        'is_inActive',
        'image'
    ];

    /**
     * The attributes that should be hidden for serialization.
     *
     * @var array<int, string>
     */
    protected $hidden = [
        'pin',
        'password',
        'remember_token',
    ];

    /**
     * The attributes that should be cast.
     *
     * @var array<string, string>
     */
    protected $casts = [
        'email_verified_at' => 'datetime',

    ];

    /**
     * @var string[]
     */
    protected $appends = ['full_name', 'name_prefix'];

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
    public function getNamePrefixAttribute(): string
    {
        return  substr($this->first_name, 0, 1).''.substr($this->last_name, 0, 1);
    }

    /**
     * @return BelongsToMany
     */
    public function tenants(): BelongsToMany
    {
        return $this->belongsToMany(Tenant::class);
    }

    /**
     * @return HasMany
     */
    public function refreshTokens(): HasMany
    {
        return $this->hasMany(RefreshToken::class);
    }

    /**
     * @return BelongsToMany
     */
    public function business_branch_users(): BelongsToMany
    {
        return $this->belongsToMany(BusinessBranch::class, 'business_branch_users');
    }

    /**
     * @return HasMany
     */
    public function employment_shifts(): HasMany
    {
        return $this->hasMany(EmployeeShift::class, 'user_id');
    }

    /**
     * @return BelongsToMany
     */
    public function transactionRegisters(): BelongsToMany
    {
        return $this->belongsToMany(TransactionRegister::class, 'user_transaction_registers');
    }

    /**
     * @return bool
     */
    public function isBusinessOwner(): bool
    {
        return $this->hasRole('business-owner');
    }
}
