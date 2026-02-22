<?php

namespace App\Models\Admin;

use App\Http\Services\Database\CustomerService;
use App\Http\Services\Database\UserService;
use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

/**
 * @property $type
 * @property $metadata
 * @property $phone
 * @property $address
 * @property $state
 * @property $postcode
 */
class Note extends Model
{
    use HasFactory;
    protected $fillable = [
        'type',
        'metadata',
        'receipt_note',
        'created_by',
        'business_branch_id'
    ];

    /**
     * @var string[]
     */
    protected $appends = ['author'];

    /**
     * @return mixed
     */
    public function getAuthorAttribute(): mixed
    {
       return UserService::query()->find($this->created_by) ?? CustomerService::query()->find($this->created_by);
    }
}
