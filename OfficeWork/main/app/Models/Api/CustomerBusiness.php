<?php

namespace App\Models\Api;

use App\Models\Admin\Customer;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class CustomerBusiness extends Model
{
    use HasFactory;

    /**
     * @var string[]
     */
    protected $fillable = ['name', 'balance'];
    public function customers()
    {
        return $this->hasMany(Customer::class);
    }
}
