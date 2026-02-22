<?php

namespace App\Models\Admin;

use App\Models\Api\BaseSalary;
use App\Models\Api\Client;
use App\Models\Api\Commission;
use App\Models\Api\CommissionRule;
use App\Models\Api\EmployeeSchedule;
use App\Models\Api\Notification;
use App\Models\Api\Payroll;
use App\Models\RefreshToken;
use App\Models\Tenant;
use App\Traits\BalanceableTrait;
use App\Traits\CurrentBranchScopeTrait;
use Filament\Models\Contracts\FilamentUser;
use Filament\Panel;
use Illuminate\Auth\Passwords\CanResetPassword;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Notifications\Notifiable;
use Illuminate\Support\Facades\Hash;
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

class User extends Authenticatable implements FilamentUser
{
    use HasUuids, HasApiTokens, HasFactory, Notifiable, HasRoles, CanResetPassword, CurrentBranchScopeTrait;
    use BalanceableTrait;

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
        'timezone',
        'is_locked',
        'is_active',
        'selected_branch_id',
        'selected_register_id',
        'image',
        'remember_me'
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
        'image' => 'array'

    ];

    /**
     * @var string[]
     */
    protected $appends = ['full_name', 'name_prefix', 'workorders_count'];

    /**
     * @return string
     */
    public function getFullNameAttribute(): string
    {
        return $this->first_name . ' ' . $this->last_name;
    }

    /**
     * @return int
     */
    public function getWorkordersCountAttribute(): ?int
    {
        if (!request()->boolean('with_workorders_count')) {
            return null;
        }

        return $this->faultItems()
            ->whereHas('status', function ($query) {
                $query->whereNotIn('name', ['closed', 'archived', 'cancelled']);
            })
            ->count();
    }


    /**
     * @return string
     */
    public function getNamePrefixAttribute(): string
    {
        return  substr($this->first_name, 0, 1).''.substr($this->last_name, 0, 1);
    }

    /**
     * @param $value
     * @return void
     */
    public function setPasswordAttribute($value): void
    {
        $this->attributes['password'] = Hash::make($value);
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
     * @return mixed
     */
    public function client(): mixed
    {
        return $this->morphOne(Client::class, 'clientable');
    }

    /**
     * @return BelongsToMany
     */
    public function notifications(): BelongsToMany
    {
        return $this->belongsToMany(Notification::class, 'notification_user', 'user_id', 'notification_id')
            ->withPivot('is_read')
            ->withTimestamps();
    }

    /**
     * @return BelongsToMany
     */
    public function business_branch_users(): BelongsToMany
    {
        return $this->belongsToMany(BusinessBranch::class, 'business_branch_users');
    }

    public function selectedBranch(): BelongsTo
    {
        return $this->belongsTo(BusinessBranch::class, 'selected_branch_id');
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

    public function selectedRegister(): BelongsTo
    {
        return $this->belongsTo(TransactionRegister::class, 'selected_register_id');
    }

    /**
     * @return bool
     */
    public function isBusinessOwner(): bool
    {
        return $this->hasRole('business-owner');
    }

    /**
     * @return HasMany
     */
    public function feedbacks(): HasMany
    {
        return $this->hasMany(Feedback::class);
    }

    /**
     * @return HasMany
     */
    public function votes(): HasMany
    {
        return $this->hasMany(Vote::class);
    }

    /**
     * @return HasMany
     */
    public function tasksAssigned(): HasMany
    {
        return $this->hasMany(Task::class, 'assigned_by');
    }

    /**
     * @return HasMany
     */
    public function tasksAssignedTo(): HasMany
    {
        return $this->hasMany(Task::class, 'assigned_to');
    }

    /**
     * @param Panel $panel
     * @return bool
     */
    public function canAccessPanel(Panel $panel): bool
    {
        return true;
    }

    /**
     * @return string
     */
    public function getNameAttribute(): string
    {
        return $this->full_name ?? 'Default Name';
    }

    /**
     * @return HasMany
     */
    public function schedules(): HasMany
    {
        return $this->hasMany(EmployeeSchedule::class, 'employee_id');
    }

    /**
     * @return HasMany
     */
    public function purchase_orders(): HasMany
    {
        return $this->hasMany(PurchaseOrder::class);
    }

    /**
     * @return HasMany
     */
    public function commissions(): HasMany
    {
        return $this->hasMany(Commission::class, 'employee_id');
    }

    public function base_salary()
    {
        return $this->hasOne(BaseSalary::class, 'employee_id');
    }

    /**
     * @return BelongsToMany
     */
    public function commissions_rules(): BelongsToMany
    {
        return $this->belongsToMany(CommissionRule::class, 'employee_commission_rules', 'employee_id', 'commission_rule_id');
    }

    /**
     * @return HasMany
     */
    public function payrolls(): HasMany
    {
        return $this->hasMany(Payroll::class, 'employee_id');
    }

    /**
     * @return HasMany
     */
    public function workorders(): HasMany
    {
        return $this->hasMany(WorkOrder::class, 'employee_id');
    }

    /**
     *
     * @return \Illuminate\Database\Eloquent\Relations\HasMany
     */
    public function faultItems(): HasMany
    {
        return $this->hasMany(FaultItem::class, 'employee_id');
    }


}
