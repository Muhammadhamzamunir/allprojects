<?php

namespace App\Models;

use App\Models\Admin\Customer;
use App\Traits\TicketableTrait;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class EndUser extends Model
{
    use HasFactory;
    use TicketableTrait;
    protected $fillable = [
        'first_name',
        'last_name',
        'phone',
        'email',
        'address',
        'state',
        'country',
        'post_code'
    ];

    /**
     * @var string[]
     */
    protected $appends = ['full_name'];

    /**
     * @return string
     */
    public function getFullNameAttribute(): string
    {
        return $this->first_name . ' ' . $this->last_name;
    }

    public function business(): \Illuminate\Database\Eloquent\Relations\BelongsTo
    {
        return $this->belongsTo(Customer::class);
    }
}
