<?php

namespace App\Models\Api;

use App\Traits\CurrentBranchScopeTrait;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class PaymentMethod extends Model
{
    use HasFactory, CurrentBranchScopeTrait;

    protected $fillable = [
        'name',
        'active',
        'short_name',
        'code',
        'business_branch_id'
    ];
}
