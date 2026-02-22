<?php

namespace App\Models\Admin;

use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

/**
 * @property $type
 * @property $metadata
 * @property $phone
 * @property $address
 * @property $state
 * @property $postcode
 */
class Notable extends Model
{
    use HasFactory, HasUuids;
    protected $fillable = [
        'type',
        'metadata',
        'created_by',
        'business_branch_id'
    ];

    protected $table = 'notable';
}
