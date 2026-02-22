<?php

namespace App\Models;

use App\Models\Admin\Business;
use App\Models\Api\Subscription;
use App\Models\Tenant\TenantUser;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Laravel\Cashier\Billable;
use Stancl\Tenancy\Contracts\TenantWithDatabase;
use Stancl\Tenancy\Database\Concerns\HasDatabase;
use Stancl\Tenancy\Database\Concerns\HasDomains;
use Stancl\Tenancy\Database\Models\Domain;
use Stancl\Tenancy\Database\Models\Tenant as BaseTenant;

class Tenant extends BaseTenant implements TenantWithDatabase
{
    use HasDatabase, HasDomains, Billable;

    protected $connection = 'mysql';

    /**
     * @return string[]
     */
    public static function getCustomColumns(): array
    {
        return [
            'id',
            'business_name',
            'first_name',
            'last_name',
            'email',
            'phone',
            'is_active',
            'business_id',
            'application_key',
            'stripe_id',
            'pm_type',
            'pm_last_four',
            'trial_ends_at',
        ];
    }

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
     * @return BelongsTo
     */
    public function business(): BelongsTo
    {
        return $this->belongsTo(Business::class);
    }

    /**
     * @return BelongsToMany
     */
    public function users(): BelongsToMany
    {
        return $this->belongsToMany(TenantUser::class);
    }


    public function domain()
    {
        return $this->hasOne(Domain::class);
    }

    public function subscriptions()
    {
        return $this->hasMany(Subscription::class);
    }
}


