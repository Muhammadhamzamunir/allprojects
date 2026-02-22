<?php

namespace App\Models\Admin;

use App\Facades\Helper;

use App\Models\Api\Client;
use App\Traits\BalanceableTrait;
use App\Traits\ExpensableableTrait;
use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Vendor extends Model
{
    use HasFactory, HasUuids;
    use ExpensableableTrait, BalanceableTrait;

    protected $fillable = [
        'type',
        'business_email',
        'business_phone',
        'secondary_phone',
        'website',
        'first_name',
        'last_name',
        'account_no',
        'type',
        'phone',
        'email',
        'address',
        'city',
        'state',
        'country',
        'post_code',
        'note',
    ];

    /**
     * @var string[]
     */
    protected $appends = ['full_name', 'balance', 'name_prefix'];

    /**
     * @return BelongsTo
     */
    public function business(): \Illuminate\Database\Eloquent\Relations\BelongsTo
    {
        return $this->belongsTo(Business::class);
    }

    /**
     * @return mixed
     */
    public function client(): mixed
    {
        return $this->morphOne(Client::class, 'clientable');
    }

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
     * @return mixed
     */
    public function getBalanceAttribute(): mixed
    {
        return $this->balances->sum('amount');
    }

}
