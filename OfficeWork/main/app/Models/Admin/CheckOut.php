<?php

namespace App\Models\Admin;

use App\Traits\CurrentBranchScopeTrait;
use App\Traits\TicketableTrait;
use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class CheckOut extends Model
{
    use HasFactory, HasUuids;

    use TicketableTrait, CurrentBranchScopeTrait;

    protected $table = 'checkouts';

    protected $fillable = ['status', 'delivery', 'courier_type', 'secondary_address', 'business_branch_id'];
}


