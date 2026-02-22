<?php

namespace App\Models\Admin;

use App\Traits\CurrentBranchScopeTrait;
use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Delivery extends Model
{
    use HasFactory, HasUuids, CurrentBranchScopeTrait;

    protected $fillable = [
        'status',
        'type',
        'delivery_status',
        'courier_type',
        'is_same_as_secondary_address',
        'secondary_address',
        'business_branch_id'
    ];
}
