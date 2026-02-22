<?php

namespace App\Models\Admin;

use App\Facades\Helper;
use App\Models\Api\Balance;
use App\Models\Api\Client;
use App\Models\Api\CustomerBusiness;
use App\Models\Api\Lead;
use App\Models\Api\Status;
use App\Models\EndUser;
use App\Traits\BalanceableTrait;
use App\Traits\CurrentBranchScopeTrait;

use App\Traits\PaymentableTrait;
use App\Traits\ReferenceableTrait;
use App\Traits\TicketableTrait;
use Illuminate\Database\Eloquent\Relations\HasOne;
use Illuminate\Database\Eloquent\Relations\MorphMany;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\MorphOne;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Support\Facades\Hash;

class Customer extends Authenticatable
{
    use HasFactory, HasUuids, SoftDeletes;

    use TicketableTrait, BalanceableTrait;

    protected $fillable = [
        'type',
        'first_name',
        'last_name',
        'store_credits',
        'business_name',
        'email',
        'phone',
        'secondary_phone',
        'receive_texts',
        'address',
        'city',
        'state',
        'country',
        'post_code',
        'password',
        'note',
        'customer_business_id'
    ];

    /**
     * @return void
     */
    protected static function boot(): void
    {
        parent::boot();

        static::creating(function ($model) {
            $model->password = 'Pa$$w0rd!';
        });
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
     * @return BelongsTo
     */
    public function business(): BelongsTo
    {
        return $this->belongsTo(CustomerBusiness::class, 'customer_business_id');
    }

    /**
     * @return mixed
     */
    public function client(): mixed
    {
        return $this->morphOne(Client::class, 'clientable');
    }

    /**
     * @var string[]
     */
    protected $appends = ['full_name', 'name_prefix', 'balance'];

    public function payments(): MorphMany
    {
        return $this->morphMany(Payment::class, 'paymentable', 'paymentable_type', 'paymentable_id', 'id');
    }

    /**
     * @return HasMany
     */
    public function leads(): HasMany
    {
        return $this->hasMany(Lead::class);
    }


    /**
     * @return HasOne
     */
    public function credit_account(): HasOne
    {
        return $this->hasOne(CreditAccount::class);
    }

    /**
     * @return MorphOne
     */
    public function quote(): \Illuminate\Database\Eloquent\Relations\MorphOne
    {
        return $this->morphOne(Quote::class, 'quotable');
    }

    /**
     * @return MorphOne
     */
    public function invoice(): \Illuminate\Database\Eloquent\Relations\MorphOne
    {
        return $this->morphOne(\App\Models\Admin\Invoice::class, 'invoicable');
    }

    /**
     * @return string
     */
    public function getFullNameAttribute(): string
    {
        return $this->first_name . ' ' . $this->last_name;
    }

    /**
     * @return mixed
     */
    public function getBalanceAttribute(): mixed
    {
        return $this->balances->where('paid', false)->sum('amount');
    }

    /**
     * @return string
     */
    public function getNamePrefixAttribute(): string
    {
        $initials = '';

        if ($this->first_name) {
            $initials .= $this->first_name[0];
        }

        if ($this->last_name) {
            $initials .= $this->last_name[0];
        }

        return strtoupper($initials);
    }

    public function getShowHistoryAttribute(){
        $tickets = $this->ticket()->where('status','=', 'closed')->first();
        return isset($tickets);
    }


    public function end_user()
    {
        return $this->hasOne(EndUser::class);
    }
}
